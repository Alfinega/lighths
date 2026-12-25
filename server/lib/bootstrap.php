<?php
/**
 * Shared helpers for the Light High School Seguku forms and dashboard (PHP 8+, PostgreSQL).
 */

declare(strict_types=1);

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

function lhs_config(): array
{
    static $config = null;
    if ($config === null) {
        $defaults = require __DIR__ . '/../config.example.php';
        $file = getenv('LHS_CONFIG') ?: dirname(__DIR__, 3) . '/lighths-private/config.php';
        $own = is_file($file) ? require $file : [];
        $config = array_replace_recursive($defaults, is_array($own) ? $own : []);
        $config['installed'] = is_file($file);
    }
    return $config;
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function request_body(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw ?: '', true);
        return is_array($data) ? $data : [];
    }
    return $_POST;
}

/** Trim and limit a scalar input to a safe string. */
function field(array $data, string $key, int $max = 500): string
{
    $value = $data[$key] ?? '';
    if (!is_scalar($value)) {
        return '';
    }
    $value = trim((string) $value);
    // Remove control characters except newlines and tabs.
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
    if (function_exists('mb_substr')) {
        $value = mb_substr($value, 0, $max);
    } else {
        $value = substr($value, 0, $max);
    }
    return $value;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function valid_email(string $email): bool
{
    return $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) !== false && strlen($email) <= 190;
}

function valid_phone(string $phone): bool
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    return strlen($digits) >= 7 && strlen($digits) <= 15;
}

/**
 * The website on Vercel passes requests on to this server, so the visitor's address
 * arrives in X-Forwarded-For. It is only used for rate limits, never for access.
 */
function client_ip(): string
{
    $forwarded = trim(explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''))[0]);
    return filter_var($forwarded, FILTER_VALIDATE_IP) ? $forwarded : (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = lhs_config()['db'];
        $pdo = new PDO($c['dsn'], $c['user'], $c['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec("SET TIME ZONE 'Africa/Kampala'");
    }
    return $pdo;
}

/** Run a prepared statement. */
function q(string $sql, array $params = []): PDOStatement
{
    $s = db()->prepare($sql);
    $s->execute($params);
    return $s;
}

/** Count one event in a bucket; true when the bucket is over its limit. Buckets are hashed. */
function rate_limited(string $bucket, int $limit, int $seconds): bool
{
    $key = hash('sha256', $bucket);
    q("DELETE FROM rate_events WHERE created_at < now() - interval '1 day'");
    $n = (int) q("SELECT count(*) FROM rate_events WHERE bucket = ? AND created_at > now() - make_interval(secs => ?)", [$key, $seconds])->fetchColumn();
    if ($n >= $limit) {
        return true;
    }
    q('INSERT INTO rate_events (bucket) VALUES (?)', [$key]);
    return false;
}

function make_reference(string $prefix): string
{
    return $prefix . '-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

/** Send an HTML email. Returns ['sent' => bool, 'error' => string]. */
function send_school_mail(string $to, string $toName, string $subject, string $html, string $text, string $replyTo = '', string $replyToName = ''): array
{
    $c = lhs_config()['mail'];
    $mail = new PHPMailer(true);
    try {
        if ($c['transport'] === 'smtp') {
            $mail->isSMTP();
            $mail->Host = (string) $c['smtp_host'];
            $mail->Port = (int) $c['smtp_port'];
            $mail->SMTPAuth = $c['smtp_user'] !== '';
            $mail->Username = (string) $c['smtp_user'];
            $mail->Password = (string) $c['smtp_password'];
            $mail->SMTPSecure = ['ssl' => PHPMailer::ENCRYPTION_SMTPS, 'tls' => PHPMailer::ENCRYPTION_STARTTLS][$c['smtp_secure']] ?? '';
            $mail->SMTPAutoTLS = $mail->SMTPSecure !== '';
            $mail->SMTPDebug = SMTP::DEBUG_OFF;
            $mail->Timeout = 15;
        } else {
            $mail->isSendmail();
        }
        $mail->CharSet = 'UTF-8';
        $mail->setFrom((string) $c['from_email'], (string) $c['from_name']);
        $mail->Sender = (string) $c['from_email'];
        $mail->addAddress($to, $toName);
        if (valid_email($replyTo)) {
            $mail->addReplyTo($replyTo, $replyToName);
        }
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $html;
        $mail->AltBody = $text;
        $mail->send();
        return ['sent' => true, 'error' => ''];
    } catch (\Throwable $e) {
        error_log('[LHS] Mail error: ' . $e->getMessage());
        return ['sent' => false, 'error' => $e->getMessage()];
    }
}

/** Simple, clean HTML email wrapper. */
function email_layout(string $title, string $intro, string $rowsHtml, string $footerNote = ''): string
{
    $school = e(lhs_config()['school_name']);
    return '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>'
        . '<body style="margin:0;padding:0;background:#f2f3f6;font-family:Arial,Helvetica,sans-serif;color:#121520;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f2f3f6;padding:24px 12px;"><tr><td align="center">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2e3e8;">'
        . '<tr><td style="background:#15275e;padding:26px 28px;color:#ffffff;">'
        . '<div style="font-size:13px;letter-spacing:.12em;text-transform:uppercase;color:#feb916;font-weight:bold;">' . $school . '</div>'
        . '<div style="font-size:22px;font-weight:bold;margin-top:6px;">' . e($title) . '</div>'
        . '</td></tr>'
        . '<tr><td style="padding:26px 28px;">'
        . '<p style="margin:0 0 18px;font-size:15px;line-height:1.65;">' . $intro . '</p>'
        . $rowsHtml
        . ($footerNote !== '' ? '<p style="margin:20px 0 0;font-size:13px;line-height:1.6;color:#5c606b;">' . $footerNote . '</p>' : '')
        . '</td></tr>'
        . '<tr><td style="background:#f0f0ee;padding:16px 28px;font-size:12px;line-height:1.6;color:#5c606b;">'
        . 'Light High School Seguku · Seguku Hill, off Entebbe Road, Wakiso · P.O. Box 24903 Kampala<br>'
        . '+256 705 199 900 / +256 783 304 150 · lighthighschoolseguku@gmail.com'
        . '</td></tr></table></td></tr></table></body></html>';
}

function email_rows(array $rows): string
{
    $html = '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;">';
    foreach ($rows as $label => $value) {
        if ($value === '' || $value === null) {
            continue;
        }
        $html .= '<tr>'
            . '<td style="padding:8px 10px 8px 0;border-bottom:1px solid #eeeff2;color:#5c606b;width:38%;vertical-align:top;">' . e((string) $label) . '</td>'
            . '<td style="padding:8px 0;border-bottom:1px solid #eeeff2; font-weight:bold;vertical-align:top;">' . nl2br(e((string) $value)) . '</td>'
            . '</tr>';
    }
    return $html . '</table>';
}

require_once __DIR__ . '/notify.php';
date_default_timezone_set('Africa/Kampala');
