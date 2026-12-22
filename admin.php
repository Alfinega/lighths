<?php
/**
 * Light High School Seguku — simple admissions dashboard.
 * Log in with the admin_password set in config.php.
 */

declare(strict_types=1);

require_once __DIR__ . '/lib/bootstrap.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
session_start();

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

$config = lhs_config();

function read_records(string $filename): array
{
    $path = lhs_data_dir() . '/' . $filename;
    if (!is_file($path)) {
        return [];
    }
    $records = [];
    $handle = fopen($path, 'r');
    if ($handle) {
        while (($line = fgets($handle)) !== false) {
            $decoded = json_decode(trim($line), true);
            if (is_array($decoded)) {
                $records[] = $decoded;
            }
        }
        fclose($handle);
    }
    return array_reverse($records);
}

$action = $_GET['action'] ?? '';
$error  = '';

// Logout
if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Login
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['password'])) {
    $expected = (string) ($config['admin_password'] ?? '');
    $given    = (string) $_POST['password'];
    if ($expected !== '' && hash_equals($expected, $given)) {
        session_regenerate_id(true);
        $_SESSION['lhs_admin'] = true;
        header('Location: admin.php');
        exit;
    }
    $error = 'Incorrect password.';
}

$loggedIn = !empty($_SESSION['lhs_admin']);

if ($loggedIn) {
    $tab = ($_GET['tab'] ?? 'applications') === 'messages' ? 'messages' : 'applications';

    // CSV export
    if ($action === 'csv') {
        $records = read_records('applications.jsonl');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="lhs-applications-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Reference', 'Submitted', 'Student name', 'Gender', 'Date of birth', 'Class', 'Residency', 'Current/Last school', 'Parent/Guardian', 'Relationship', 'Phone', 'Alternate phone', 'Email', 'Combination', 'Notes'], ',', '"', '');
        foreach ($records as $r) {
            fputcsv($out, [
                $r['reference'] ?? '',
                $r['submitted_at'] ?? '',
                $r['student_name'] ?? '',
                $r['gender'] ?? '',
                $r['dob'] ?? '',
                $r['class'] ?? '',
                $r['residency'] ?? '',
                $r['current_school'] ?? '',
                $r['parent_name'] ?? '',
                $r['relationship'] ?? '',
                $r['parent_phone'] ?? '',
                $r['alternate_phone'] ?? '',
                $r['parent_email'] ?? '',
                $r['combination'] ?? '',
                $r['message'] ?? '',
            ], ',', '"', '');
        }
        fclose($out);
        exit;
    }

    $applications = $tab === 'applications' ? read_records('applications.jsonl') : [];
    $messages     = $tab === 'messages' ? read_records('messages.jsonl') : [];

    $search = trim((string) ($_GET['q'] ?? ''));
    $filter = static function (array $rows) use ($search): array {
        if ($search === '') {
            return $rows;
        }
        $needle = mb_strtolower($search);
        return array_values(array_filter($rows, static function (array $row) use ($needle): bool {
            return mb_stripos(json_encode($row, JSON_UNESCAPED_UNICODE) ?: '', $needle) !== false;
        }));
    };
    $applications = $filter($applications);
    $messages     = $filter($messages);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Admissions Dashboard | Light High School Seguku</title>
<style>
  :root { --green:#15275e; --green-2:#203e9a; --gold:#feb916; --cream:#f6f4ee; --ink:#121520; --muted:#5c606b; --line:#dfe1e6; }
  * { box-sizing:border-box; }
  body { margin:0; font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif; background:var(--cream); color:var(--ink); line-height:1.5; }
  a { color:var(--green-2); }
  header.bar { background:var(--green); color:#fff; padding:16px 22px; display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; }
  header.bar .brand { display:flex; align-items:center; gap:12px; font-weight:700; font-size:1.05rem; }
  header.bar .brand img { width:42px; height:42px; border-radius:50%; background:#fff; padding:3px; object-fit:contain; }
  header.bar .brand small { display:block; font-weight:500; color:var(--gold); font-size:.75rem; letter-spacing:.06em; text-transform:uppercase; }
  header.bar nav a { color:#fff; text-decoration:none; margin-left:16px; font-size:.9rem; opacity:.9; }
  header.bar nav a:hover { color:var(--gold); }
  main { max-width:1180px; margin:0 auto; padding:28px 18px 60px; }
  .login-card { max-width:420px; margin:70px auto; background:#fff; border:1px solid var(--line); border-radius:14px; padding:30px; box-shadow:0 12px 32px rgba(21, 39, 94,.08); }
  .login-card h1 { margin:0 0 6px; font-size:1.35rem; color:var(--green); }
  .login-card p { margin:0 0 20px; color:var(--muted); font-size:.92rem; }
  label { display:block; font-weight:600; font-size:.88rem; margin-bottom:6px; }
  input[type=password], input[type=search] { width:100%; padding:11px 12px; border:1px solid var(--line); border-radius:8px; font-size:1rem; }
  button, .btn { display:inline-flex; align-items:center; gap:7px; background:var(--green); color:#fff; border:0; border-radius:8px; padding:10px 16px; font-weight:600; font-size:.9rem; cursor:pointer; text-decoration:none; }
  button:hover, .btn:hover { background:var(--green-2); }
  .btn.gold { background:var(--gold); color:#121520; }
  .btn.gold:hover { background:#e9a400; color:#fff; }
  .btn.ghost { background:#fff; color:var(--green); border:1px solid var(--line); }
  .alert { background:#fdecea; border:1px solid #f5c2bd; color:#8a1c14; padding:10px 14px; border-radius:8px; margin-bottom:16px; font-size:.9rem; }
  .warn { background:#fff7e0; border:1px solid #f0dca0; color:#6b4e00; padding:10px 14px; border-radius:8px; margin-bottom:16px; font-size:.88rem; }
  .toolbar { display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; margin-bottom:18px; }
  .tabs { display:flex; gap:8px; }
  .tabs a { padding:9px 14px; border-radius:8px; background:#fff; border:1px solid var(--line); text-decoration:none; color:var(--ink); font-weight:600; font-size:.88rem; }
  .tabs a.active { background:var(--green); color:#fff; border-color:var(--green); }
  .search { display:flex; gap:8px; flex:1; min-width:240px; max-width:440px; }
  .stats { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:18px; }
  .stat { background:#fff; border:1px solid var(--line); border-radius:10px; padding:10px 16px; font-size:.84rem; color:var(--muted); }
  .stat strong { display:block; font-size:1.35rem; color:var(--green); line-height:1.2; }
  .card { background:#fff; border:1px solid var(--line); border-radius:12px; padding:18px 20px; margin-bottom:14px; box-shadow:0 2px 10px rgba(21, 39, 94,.04); }
  .card-head { display:flex; flex-wrap:wrap; gap:8px; align-items:center; justify-content:space-between; margin-bottom:10px; }
  .ref { font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-weight:700; color:var(--green); }
  .date { color:var(--muted); font-size:.82rem; }
  .tag { display:inline-block; background:#e8ebf5; color:var(--green); font-size:.75rem; font-weight:700; padding:2px 9px; border-radius:99px; margin-left:6px; }
  .tag.board { background:#fdf4dc; color:#7a5b00; }
  dl { display:grid; grid-template-columns:150px 1fr; gap:4px 14px; margin:0; font-size:.89rem; }
  dt { color:var(--muted); }
  dd { margin:0; overflow-wrap:anywhere; }
  .msg { white-space:pre-wrap; background:#f6f6f8; border:1px solid var(--line); border-radius:8px; padding:12px 14px; margin-top:10px; font-size:.9rem; }
  .empty { background:#fff; border:1px dashed var(--line); border-radius:12px; padding:40px 20px; text-align:center; color:var(--muted); }
  @media (max-width:600px) { dl { grid-template-columns:1fr; } dt { margin-top:6px; } }
</style>
</head>
<body>
<header class="bar">
  <div class="brand">
    <img src="images/logo.jpeg" alt="">
    <div>Light High School Seguku<small>Admissions Dashboard</small></div>
  </div>
  <nav>
    <a href="index.html">View website</a>
    <?php if ($loggedIn): ?><a href="admin.php?action=logout">Log out</a><?php endif; ?>
  </nav>
</header>

<main>
<?php if (!$loggedIn): ?>
  <div class="login-card">
    <h1>Staff login</h1>
    <p>Enter the admin password from <code>config.php</code> to view online applications and enquiries.</p>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if (($config['admin_password'] ?? '') === 'change-this-password'): ?>
      <div class="warn">Security reminder: change <code>admin_password</code> in <code>config.php</code> from the default value.</div>
    <?php endif; ?>
    <form method="post" action="admin.php">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required autofocus>
      <button type="submit" style="margin-top:14px;width:100%;justify-content:center;">Log in</button>
    </form>
  </div>
<?php else: ?>
  <?php if (($config['admin_password'] ?? '') === 'change-this-password'): ?>
    <div class="warn">You are still using the default admin password. Change <code>admin_password</code> in <code>config.php</code>.</div>
  <?php endif; ?>
  <?php if (!smtp_is_configured()): ?>
    <div class="warn">SMTP is not configured yet in <code>config.php</code>. New applications and messages are being saved here, but email notifications are not being sent.</div>
  <?php endif; ?>

  <div class="toolbar">
    <div class="tabs">
      <a href="admin.php?tab=applications" class="<?= $tab === 'applications' ? 'active' : '' ?>">Applications</a>
      <a href="admin.php?tab=messages" class="<?= $tab === 'messages' ? 'active' : '' ?>">Enquiries</a>
    </div>
    <form class="search" method="get" action="admin.php">
      <input type="hidden" name="tab" value="<?= e($tab) ?>">
      <input type="search" name="q" value="<?= e($search ?? '') ?>" placeholder="Search name, reference, class…" aria-label="Search">
      <button type="submit">Search</button>
    </form>
  </div>

  <?php if ($tab === 'applications'): ?>
    <div class="stats">
      <div class="stat"><strong><?= count($applications) ?></strong><?= $search !== '' ? 'Matching applications' : 'Total applications' ?></div>
      <div style="display:flex;align-items:center;margin-left:auto;gap:8px;">
        <?php if ($search !== ''): ?><a class="btn ghost" href="admin.php?tab=applications">Clear search</a><?php endif; ?>
        <a class="btn gold" href="admin.php?action=csv">Download CSV</a>
      </div>
    </div>
    <?php if (!$applications): ?>
      <div class="empty">No applications found yet. New applications submitted through the website will appear here.</div>
    <?php else: foreach ($applications as $r): ?>
      <article class="card">
        <div class="card-head">
          <div>
            <span class="ref"><?= e((string) ($r['reference'] ?? '')) ?></span>
            <span class="tag <?= ($r['residency'] ?? '') === 'Boarding' ? 'board' : '' ?>"><?= e((string) ($r['class'] ?? '')) ?> · <?= e((string) ($r['residency'] ?? '')) ?></span>
          </div>
          <span class="date"><?= e(date('D, d M Y H:i', strtotime((string) ($r['submitted_at'] ?? 'now')))) ?></span>
        </div>
        <dl>
          <dt>Student</dt><dd><strong><?= e((string) ($r['student_name'] ?? '')) ?></strong> · <?= e((string) ($r['gender'] ?? '')) ?><?= !empty($r['dob']) ? ' · DOB ' . e((string) $r['dob']) : '' ?></dd>
          <dt>Parent / guardian</dt><dd><?= e((string) ($r['parent_name'] ?? '')) ?> (<?= e((string) ($r['relationship'] ?? '')) ?>)</dd>
          <dt>Phone</dt><dd><a href="tel:<?= e(preg_replace('/\s+/', '', (string) ($r['parent_phone'] ?? ''))) ?>"><?= e((string) ($r['parent_phone'] ?? '')) ?></a><?= !empty($r['alternate_phone']) ? ' · ' . e((string) $r['alternate_phone']) : '' ?></dd>
          <dt>Email</dt><dd><?php if (!empty($r['parent_email'])): ?><a href="mailto:<?= e((string) $r['parent_email']) ?>"><?= e((string) $r['parent_email']) ?></a><?php else: ?>—<?php endif; ?></dd>
          <dt>Current / last school</dt><dd><?= e((string) ($r['current_school'] ?? '')) ?></dd>
          <?php if (!empty($r['combination'])): ?><dt>Combination</dt><dd><?= e((string) $r['combination']) ?></dd><?php endif; ?>
          <?php if (!empty($r['message'])): ?><dt>Notes</dt><dd><?= nl2br(e((string) $r['message'])) ?></dd><?php endif; ?>
        </dl>
      </article>
    <?php endforeach; endif; ?>
  <?php else: ?>
    <div class="stats">
      <div class="stat"><strong><?= count($messages) ?></strong><?= $search !== '' ? 'Matching enquiries' : 'Total enquiries' ?></div>
    </div>
    <?php if (!$messages): ?>
      <div class="empty">No enquiries found yet.</div>
    <?php else: foreach ($messages as $r): ?>
      <article class="card">
        <div class="card-head">
          <div>
            <span class="ref"><?= e((string) ($r['reference'] ?? '')) ?></span>
            <span class="tag"><?= e((string) ($r['subject'] ?? '')) ?></span>
          </div>
          <span class="date"><?= e(date('D, d M Y H:i', strtotime((string) ($r['submitted_at'] ?? 'now')))) ?></span>
        </div>
        <dl>
          <dt>From</dt><dd><strong><?= e((string) ($r['name'] ?? '')) ?></strong></dd>
          <dt>Email</dt><dd><a href="mailto:<?= e((string) ($r['email'] ?? '')) ?>"><?= e((string) ($r['email'] ?? '')) ?></a></dd>
          <dt>Phone</dt><dd><?= !empty($r['phone']) ? e((string) $r['phone']) : '—' ?></dd>
        </dl>
        <div class="msg"><?= e((string) ($r['message'] ?? '')) ?></div>
      </article>
    <?php endforeach; endif; ?>
  <?php endif; ?>
<?php endif; ?>
</main>
</body>
</html>
