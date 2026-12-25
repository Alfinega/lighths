<?php
/** Admissions dashboard. Accounts are created with server/bin/setup.sh. */
declare(strict_types=1);
require_once dirname(__DIR__) . '/lib/bootstrap.php';

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store, private');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; img-src https: http://127.0.0.1:*; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");

$config = lhs_config();
$sessions = dirname(getenv('LHS_CONFIG') ?: dirname(__DIR__, 3) . '/lighths-private/config.php') . '/sessions';
if (is_dir($sessions)) {
    session_save_path($sessions);
}
ini_set('session.gc_maxlifetime', '28800');
ini_set('session.use_strict_mode', '1');
session_name('lhs_admin');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/', 'secure' => ($_SERVER['HTTPS'] ?? '') === 'on']);
session_start();

const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'visit' => 'Visit booked', 'accepted' => 'Accepted', 'declined' => 'Declined'];
const PER_PAGE = 25;

/** Relative link that works at /admin on the website and at admin.php on the hosting. */
function url(array $query = []): string
{
    return '?' . http_build_query($query);
}
function go(array $query, string $flash = ''): never
{
    if ($flash !== '') {
        $_SESSION['flash'] = $flash;
    }
    header('Location: ' . url($query));
    exit;
}
function when(?string $ts, string $format = 'j M Y, H:i'): string
{
    return $ts ? (new DateTimeImmutable($ts))->setTimezone(new DateTimeZone('Africa/Kampala'))->format($format) : '';
}
function csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf'] ??= bin2hex(random_bytes(32))) . '">';
}
function str(string $key, int $max = 200): string
{
    return field($_GET, $key, $max);
}

$post = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
if ($post && !hash_equals((string) ($_SESSION['csrf'] ?? ''), field($_POST, 'csrf', 100) ?: '-')) {
    go([], 'Your session expired. Please try again.');
}
$do = $post ? field($_POST, 'do', 20) : '';

try {
    $admin = null;
    if (!empty($_SESSION['admin_id'])) {
        $row = q('SELECT id, email, password_hash FROM admins WHERE id = ?', [$_SESSION['admin_id']])->fetch();
        if ($row && hash_equals((string) $_SESSION['admin_key'], hash('sha256', $row['password_hash'])) && $_SESSION['admin_until'] > time()) {
            $admin = $row;
        }
    }

    if ($do === 'login' && !$admin) {
        $email = mb_strtolower(field($_POST, 'email', 190));
        $blocked = rate_limited('login-ip:' . client_ip(), 20, 900) || rate_limited('login:' . $email, 8, 900);
        $row = $blocked ? false : q('SELECT * FROM admins WHERE email = ?', [$email])->fetch();
        // Always do one hash check, so a wrong email takes as long as a wrong password.
        $ok = password_verify((string) ($_POST['password'] ?? ''), $row['password_hash'] ?? '$2y$10$jaixr5YOt/Y3wDEInLLZHOaSqqQCNhT1d2TI3Zkq7douej..iVoTK') && $row;
        if (!$ok) {
            go([], $blocked ? 'Too many attempts. Wait 15 minutes and try again.' : 'That email and password do not match.');
        }
        session_regenerate_id(true);
        $_SESSION = ['admin_id' => $row['id'], 'admin_key' => hash('sha256', $row['password_hash']), 'admin_until' => time() + 28800];
        q('UPDATE admins SET last_login_at = now() WHERE id = ?', [$row['id']]);
        $next = field($_GET, 'view', 20) === 'application' ? ['view' => 'application', 'id' => (int) str('id')] : [];
        go($next);
    }
    if ($do === 'logout') {
        $_SESSION = [];
        session_regenerate_id(true);
        go([], 'You are signed out.');
    }
    if ($post && !$admin) {
        go([], 'Please sign in.');
    }

    if ($post) {
        $id = (int) ($_POST['id'] ?? 0);
        $back = ['view' => 'application', 'id' => $id];
        if ($do === 'handled') {
            q('UPDATE messages SET handled_at = CASE WHEN handled_at IS NULL THEN now() END WHERE id = ?', [$id]);
            go(['view' => 'messages']);
        }
        $app = q('SELECT * FROM applications WHERE id = ?', [$id])->fetch() ?: go([], 'That application no longer exists.');
        if ($do === 'status') {
            $new = field($_POST, 'status', 20);
            if (isset(STATUSES[$new]) && $new !== $app['status']) {
                q('UPDATE applications SET status = ?, updated_at = now() WHERE id = ?', [$new, $id]);
                q("INSERT INTO application_log (application_id, author, kind, body) VALUES (?,?,'status',?)", [$id, $admin['email'], STATUSES[$app['status']] . ' to ' . STATUSES[$new]]);
            }
            go($back, 'Status saved.');
        }
        if ($do === 'note') {
            $note = field($_POST, 'note', 2000);
            if ($note !== '') {
                q("INSERT INTO application_log (application_id, author, kind, body) VALUES (?,?,'note',?)", [$id, $admin['email'], $note]);
            }
            go($back, $note === '' ? 'Write something first.' : 'Note added.');
        }
        if ($do === 'resend') {
            $pair = explode(':', field($_POST, 'which', 40));
            if (in_array($pair, APPLICANT_AND_ADMIN, true)) {
                $status = current(notify_application($app, [$pair]));
                go($back, ['sent' => 'Message sent.', 'failed' => 'The message failed. The reason is listed under Messages sent.', 'skipped' => 'Not sent. The reason is listed under Messages sent.'][$status]);
            }
        }
        go($back);
    }

    $view = $admin ? (str('view', 20) ?: 'applications') : 'login';

    if ($view === 'applications' || $view === 'csv') {
        [$where, $args] = [['true'], []];
        $search = str('q', 100);
        if ($search !== '') {
            $where[] = "concat_ws(' ', reference, student_first_name, student_last_name, parent_name, parent_phone, parent_email, current_school) ILIKE ?";
            $args[] = '%' . addcslashes($search, '%_\\') . '%';
        }
        if (isset(STATUSES[str('status')])) {
            $where[] = 'status = ?';
            $args[] = str('status');
        }
        if (preg_match('/^S\.[1-6]$/', str('class'))) {
            $where[] = 'class_applying = ?';
            $args[] = str('class');
        }
        if (in_array(str('residency'), ['Day', 'Boarding'], true)) {
            $where[] = 'residency = ?';
            $args[] = str('residency');
        }
        $sql = ' FROM applications WHERE ' . implode(' AND ', $where);
        if ($view === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="lhs-applications-' . date('Y-m-d') . '.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            $columns = ['reference', 'created_at', 'status', 'student_first_name', 'student_last_name', 'gender', 'dob', 'class_applying', 'residency', 'current_school', 'parent_name', 'relationship', 'parent_phone', 'alternate_phone', 'parent_email', 'combination', 'message'];
            fputcsv($out, array_map(static fn ($c) => ucfirst(str_replace('_', ' ', $c)), $columns), ',', '"', '');
            foreach (q('SELECT *' . $sql . ' ORDER BY id DESC', $args) as $r) {
                // A leading quote stops spreadsheets running text typed into the form as a formula.
                fputcsv($out, array_map(static fn ($c) => preg_match('/^[=+\-@\t\r]/', (string) $r[$c]) ? "'" . $r[$c] : $r[$c], $columns), ',', '"', '');
            }
            exit;
        }
        $total = (int) q('SELECT count(*)' . $sql, $args)->fetchColumn();
        $page = max(1, min((int) (str('page') ?: 1), (int) ceil($total / PER_PAGE) ?: 1));
        $rows = q('SELECT *' . $sql . ' ORDER BY id DESC LIMIT ' . PER_PAGE . ' OFFSET ' . ($page - 1) * PER_PAGE, $args)->fetchAll();
        $counts = q('SELECT status, count(*) FROM applications GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
    } elseif ($view === 'application') {
        $app = q('SELECT * FROM applications WHERE id = ?', [(int) str('id')])->fetch() ?: go([], 'That application no longer exists.');
        $log = q('SELECT * FROM application_log WHERE application_id = ? ORDER BY id DESC', [$app['id']])->fetchAll();
        $sent = q('SELECT DISTINCT ON (channel, audience) * FROM notifications WHERE application_id = ? ORDER BY channel, audience, id DESC', [$app['id']])->fetchAll();
        $sent = array_combine(array_map(static fn ($n) => $n['channel'] . ':' . $n['audience'], $sent), $sent);
    } elseif ($view === 'messages') {
        $rows = q('SELECT * FROM messages ORDER BY handled_at IS NOT NULL, id DESC LIMIT 200')->fetchAll();
    }
    $openMessages = $admin ? (int) q('SELECT count(*) FROM messages WHERE handled_at IS NULL')->fetchColumn() : 0;
} catch (PDOException $ex) {
    error_log('[LHS] Dashboard: ' . $ex->getMessage());
    http_response_code(503);
    [$view, $admin] = ['down', null];
}
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$here = array_filter(['q' => str('q', 100), 'status' => str('status'), 'class' => str('class'), 'residency' => str('residency')]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admissions | Light High School Seguku</title>
<style>
:root{--navy:#142863;--deep:#0b132b;--gold:#feb916;--red:#a3173a;--ink:#131b38;--muted:#515a75;--line:#d9dce6;--bg:#f3f4f8}
*{box-sizing:border-box}
body{margin:0;font:16px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--ink)}
a{color:#1f3d94}
h1{font-size:1.6rem;line-height:1.2;margin:0;color:var(--navy)}
h2{font-size:1.05rem;margin:0 0 .8rem;color:var(--navy)}
header{background:var(--navy);color:#fff;border-bottom:5px solid var(--gold)}
.in{max-width:1160px;margin:0 auto;padding:0 18px}
header .in{display:flex;flex-wrap:wrap;align-items:center;gap:6px 22px;padding-top:10px;padding-bottom:10px}
header img{width:40px;height:40px;border-radius:50%;background:#fff;object-fit:contain}
header strong{margin-right:auto}
header a{color:#fff;text-decoration:none;padding:8px 2px;border-bottom:3px solid transparent}
header a.on{border-color:var(--gold)}
header form{margin:0}
main.in{padding-top:26px;padding-bottom:60px}
button,.btn{font:inherit;font-weight:600;border:1px solid var(--navy);background:var(--navy);color:#fff;border-radius:6px;padding:9px 15px;cursor:pointer;text-decoration:none;display:inline-block}
button:hover,.btn:hover{background:#1f3d94}
.plain{background:#fff;color:var(--navy);border-color:var(--line)}
.plain:hover{background:#eef1fa}
header button{background:none;border-color:rgba(255,255,255,.4);padding:6px 12px}
:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
input,select,textarea{font:inherit;color:inherit;width:100%;padding:9px 11px;border:1px solid #b9bfd0;border-radius:6px;background:#fff}
label{font-weight:600;font-size:.92rem;display:block;margin-bottom:4px}
.box{background:#fff;border:1px solid var(--line);border-radius:8px;padding:20px}
.flash{background:#fff1cc;border-left:5px solid var(--gold);padding:11px 15px;margin-bottom:18px}
.login{max-width:400px;margin:8vh auto}
.login form{display:grid;gap:14px;margin-top:18px}
.top{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:18px}
.tabs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}
.tabs a{background:#fff;border:1px solid var(--line);border-radius:6px;padding:7px 13px;text-decoration:none;color:var(--ink)}
.tabs a.on{background:var(--navy);color:#fff;border-color:var(--navy)}
.tabs b{margin-left:6px}
.filter{display:grid;grid-template-columns:1fr 130px 175px auto;gap:10px;margin-bottom:16px}
.scroll{overflow-x:auto;padding:0}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:12px 14px;border-bottom:1px solid var(--line);vertical-align:top}
th{font-size:.86rem;color:var(--muted);font-weight:600;white-space:nowrap}
tr:last-child td{border-bottom:0}
tbody tr:hover{background:#fafbfe}
small{color:var(--muted);display:block}
.tag{display:inline-block;border-radius:4px;padding:2px 9px;font-size:.86rem;font-weight:600;background:#e4e8f4;color:var(--navy);white-space:nowrap}
.new{background:var(--gold);color:var(--deep)}.accepted{background:#d8f0df;color:#14532d}.declined,.failed{background:#f9dfe5;color:var(--red)}.sent{background:#d8f0df;color:#14532d}
.cols{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:18px;align-items:start}
.stack{display:grid;gap:18px}
dl{display:grid;grid-template-columns:170px 1fr;margin:0;gap:9px 14px}
dt{color:var(--muted)}dd{margin:0;overflow-wrap:anywhere;white-space:pre-line}
.acts{display:flex;flex-wrap:wrap;gap:8px;margin-top:18px}
.row{display:flex;gap:10px;align-items:start;justify-content:space-between;padding:11px 0;border-top:1px solid var(--line)}
.row:first-of-type{border-top:0;padding-top:0}
.row button{padding:5px 11px;white-space:nowrap}
.empty{padding:34px 20px;text-align:center;color:var(--muted)}
.done{opacity:.6}
.pre{white-space:pre-line;margin:.4rem 0 .8rem;overflow-wrap:anywhere}
@media(max-width:780px){.cols,.filter{grid-template-columns:1fr}dl{grid-template-columns:1fr;gap:0}dd{margin-bottom:10px}header strong{width:calc(100% - 70px)}
.list thead{display:none}.list tr{display:block;padding:12px 14px;border-bottom:1px solid var(--line)}.list td{display:block;padding:2px 0;border:0}}
</style>
</head>
<body>
<?php if ($admin): ?>
<header><div class="in">
  <img src="<?= e($config['site_url']) ?>/images/logo.jpeg" alt=""><strong>Light High School admissions</strong>
  <a href="<?= url() ?>" class="<?= $view !== 'messages' ? 'on' : '' ?>">Applications</a>
  <a href="<?= url(['view' => 'messages']) ?>" class="<?= $view === 'messages' ? 'on' : '' ?>">Enquiries<?= $openMessages ? ' (' . $openMessages . ')' : '' ?></a>
  <form method="post"><?= csrf() ?><button name="do" value="logout">Sign out</button></form>
</div></header>
<?php endif ?>
<main class="in">
<?php if ($flash !== '' && $view !== 'login'): ?><p class="flash" role="status"><?= e($flash) ?></p><?php endif ?>

<?php if ($view === 'down'): ?>
<div class="box login"><h1>The dashboard is not available</h1><p>The database could not be reached. If this is a new installation, run the setup command first. Otherwise try again in a few minutes.</p></div>

<?php elseif ($view === 'login'): ?>
<div class="box login"><h1>Admissions dashboard</h1>
<form method="post"><?= csrf() ?>
  <?php if ($flash !== ''): ?><p class="flash" role="alert" style="margin:0"><?= e($flash) ?></p><?php endif ?>
  <div><label for="email">Email</label><input id="email" name="email" type="email" required autocomplete="username"></div>
  <div><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
  <button name="do" value="login">Sign in</button>
</form></div>

<?php elseif ($view === 'application'):
    $wa = whatsapp_number($app['parent_phone']); ?>
<p style="margin:0 0 10px"><a href="<?= url() ?>">All applications</a></p>
<div class="top"><div><h1><?= e($app['student_first_name'] . ' ' . $app['student_last_name']) ?></h1>
<small><?= e($app['reference']) ?>, received <?= when($app['created_at']) ?></small></div>
<span class="tag <?= e($app['status']) ?>"><?= STATUSES[$app['status']] ?></span></div>
<div class="cols">
  <div class="stack">
    <section class="box"><h2>Application</h2><dl>
    <?php foreach (['Class' => $app['class_applying'] . ', ' . $app['residency'], 'Gender' => $app['gender'], 'Date of birth' => $app['dob'] ? when($app['dob'], 'j M Y') : '', 'Current or last school' => $app['current_school'], 'Parent or guardian' => $app['parent_name'] . ' (' . $app['relationship'] . ')', 'Phone' => $app['parent_phone'], 'Alternate phone' => $app['alternate_phone'], 'Email' => $app['parent_email'], 'Subjects or interests' => $app['combination'], 'Notes from parent' => $app['message']] as $k => $v): if ($v !== ''): ?>
      <dt><?= $k ?></dt><dd><?= e($v) ?></dd>
    <?php endif; endforeach ?></dl>
    <div class="acts">
      <a class="btn" href="tel:<?= e(preg_replace('/[^\d+]/', '', $app['parent_phone'])) ?>">Call parent</a>
      <?php if ($wa !== ''): ?><a class="btn plain" href="https://wa.me/<?= $wa ?>" target="_blank" rel="noopener noreferrer">Open WhatsApp chat</a><?php endif ?>
      <?php if ($app['parent_email'] !== ''): ?><a class="btn plain" href="mailto:<?= e($app['parent_email']) ?>?subject=<?= rawurlencode('Your application ' . $app['reference']) ?>">Email parent</a><?php endif ?>
    </div></section>
    <section class="box"><h2>Notes and history</h2>
      <form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $app['id'] ?>">
        <label for="note">Add a note (only staff see it)</label><textarea id="note" name="note" rows="3" maxlength="2000"></textarea>
        <p style="margin:10px 0 18px"><button name="do" value="note">Add note</button></p></form>
      <?php foreach ($log as $l): ?><div class="row"><div><?= $l['kind'] === 'status' ? 'Status changed: ' . e($l['body']) : '<span class="pre">' . e($l['body']) . '</span>' ?><small><?= e($l['author']) ?>, <?= when($l['created_at']) ?></small></div></div><?php endforeach ?>
    </section>
  </div>
  <div class="stack">
    <section class="box"><h2>Status</h2><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $app['id'] ?>">
      <select name="status" aria-label="Status"><?php foreach (STATUSES as $k => $v): ?><option value="<?= $k ?>"<?= $k === $app['status'] ? ' selected' : '' ?>><?= $v ?></option><?php endforeach ?></select>
      <p style="margin:10px 0 0"><button name="do" value="status">Save status</button></p></form></section>
    <section class="box"><h2>Messages sent</h2>
      <?php foreach (['email:applicant' => 'Email to parent', 'whatsapp:applicant' => 'WhatsApp to parent', 'email:admin' => 'Email to school', 'whatsapp:admin' => 'WhatsApp to school'] as $k => $name): $n = $sent[$k] ?? null; ?>
      <div class="row"><div><?= $name ?> <span class="tag <?= e($n['status'] ?? '') ?>"><?= ['sent' => 'Sent', 'failed' => 'Failed', 'skipped' => 'Not sent'][$n['status'] ?? 'skipped'] ?></span>
        <small><?= e($n['detail'] ?? '') ?><?= $n ? ', ' . when($n['created_at']) : '' ?></small></div>
        <form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $app['id'] ?>"><input type="hidden" name="which" value="<?= $k ?>"><button class="plain" name="do" value="resend" aria-label="Send again: <?= $name ?>">Send again</button></form></div>
      <?php endforeach ?></section>
  </div>
</div>

<?php elseif ($view === 'messages'): ?>
<div class="top"><h1>Enquiries</h1></div>
<?php if (!$rows): ?><div class="box empty">No enquiries yet. Messages from the contact page appear here.</div><?php endif ?>
<div class="stack"><?php foreach ($rows as $m): ?>
<section class="box<?= $m['handled_at'] ? ' done' : '' ?>"><h2><?= e($m['subject']) ?> from <?= e($m['name']) ?></h2>
  <small><?= e($m['reference']) ?>, <?= when($m['created_at']) ?></small><p class="pre"><?= e($m['message']) ?></p>
  <div class="acts"><a class="btn plain" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: ' . $m['subject'] . ' [' . $m['reference'] . ']') ?>">Reply to <?= e($m['email']) ?></a>
  <?php if ($m['phone'] !== ''): ?><a class="btn plain" href="tel:<?= e(preg_replace('/[^\d+]/', '', $m['phone'])) ?>">Call <?= e($m['phone']) ?></a><?php endif ?>
  <form method="post" style="margin:0"><?= csrf() ?><input type="hidden" name="id" value="<?= $m['id'] ?>"><button name="do" value="handled"><?= $m['handled_at'] ? 'Reopen' : 'Mark as handled' ?></button></form></div></section>
<?php endforeach ?></div>

<?php else: ?>
<div class="top"><h1>Applications</h1><a class="btn plain" href="<?= url(['view' => 'csv'] + $here) ?>">Download CSV</a></div>
<nav class="tabs" aria-label="Status"><?php $rest = array_diff_key($here, ['status' => 1]); foreach (['' => 'All'] + STATUSES as $k => $v): ?>
  <a href="<?= url($rest + ($k ? ['status' => $k] : [])) ?>" class="<?= $k === ($here['status'] ?? '') ? 'on' : '' ?>"><?= $v ?><b><?= $k ? ($counts[$k] ?? 0) : array_sum($counts) ?></b></a><?php endforeach ?></nav>
<form class="filter"><?php if (isset($here['status'])): ?><input type="hidden" name="status" value="<?= e($here['status']) ?>"><?php endif ?>
  <input type="search" name="q" value="<?= e($here['q'] ?? '') ?>" placeholder="Name, phone, email, school or reference" aria-label="Search">
  <select name="class" aria-label="Class"><option value="">Any class</option><?php foreach (range(1, 6) as $n): ?><option<?= ($here['class'] ?? '') === "S.$n" ? ' selected' : '' ?>>S.<?= $n ?></option><?php endforeach ?></select>
  <select name="residency" aria-label="Residency"><option value="">Day or boarding</option><?php foreach (['Day', 'Boarding'] as $r): ?><option<?= ($here['residency'] ?? '') === $r ? ' selected' : '' ?>><?= $r ?></option><?php endforeach ?></select>
  <button>Search</button></form>
<div class="box scroll"><?php if (!$rows): ?><div class="empty"><?= $here ? 'No applications match. Clear the search or choose another status.' : 'No applications yet. They appear here as soon as a parent submits the form.' ?></div><?php else: ?>
<table class="list"><thead><tr><th>Student</th><th>Class</th><th>Parent</th><th>Received</th><th>Status</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
  <td><a href="<?= url(['view' => 'application', 'id' => $r['id']]) ?>"><strong><?= e($r['student_first_name'] . ' ' . $r['student_last_name']) ?></strong></a><small><?= e($r['reference']) ?></small></td>
  <td><?= e($r['class_applying'] . ', ' . $r['residency']) ?></td>
  <td><?= e($r['parent_name']) ?><small><?= e($r['parent_phone']) ?></small></td>
  <td><?= when($r['created_at']) ?></td>
  <td><span class="tag <?= e($r['status']) ?>"><?= STATUSES[$r['status']] ?></span></td></tr><?php endforeach ?>
</tbody></table><?php endif ?></div>
<?php if ($total > PER_PAGE): ?><div class="acts"><?php if ($page > 1): ?><a class="btn plain" href="<?= url($here + ['page' => $page - 1]) ?>">Newer</a><?php endif ?>
<?php if ($page * PER_PAGE < $total): ?><a class="btn plain" href="<?= url($here + ['page' => $page + 1]) ?>">Older</a><?php endif ?></div><?php endif ?>
<?php endif ?>
</main></body></html>
