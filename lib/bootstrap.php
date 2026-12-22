<?php
/**
 * Shared helpers for the Light High School Seguku website.
 * Works on any standard cPanel / PHP 7.4+ hosting account.
 */

declare(strict_types=1);

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as MailException;

function lhs_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config.php';
    }
    return $config;
}

function lhs_data_dir(): string
{
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    return $dir;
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

function client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
}

/** Basic per-IP rate limit stored in the protected data directory. */
function rate_limit_exceeded(int $limit): bool
{
    if ($limit <= 0) {
        return false;
    }
    $file = lhs_data_dir() . '/.rate_' . sha1(client_ip()) . '.json';
    $now = time();
    $stamps = [];
    if (is_file($file)) {
        $decoded = json_decode((string) @file_get_contents($file), true);
        if (is_array($decoded)) {
            $stamps = array_values(array_filter($decoded, static function ($t) use ($now) {
                return is_int($t) && $t > $now - 600;
            }));
        }
    }
    if (count($stamps) >= $limit) {
        return true;
    }
    $stamps[] = $now;
    @file_put_contents($file, json_encode($stamps), LOCK_EX);
    return false;
}

function append_record(string $filename, array $record): bool
{
    $path = lhs_data_dir() . '/' . $filename;
    $line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
    return file_put_contents($path, $line, FILE_APPEND | LOCK_EX) !== false;
}

function make_reference(string $prefix): string
{
    return $prefix . '-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

function smtp_is_configured(): bool
{
    $smtp = lhs_config()['smtp'] ?? [];
    return !empty($smtp['host']) && !empty($smtp['username']) && !empty($smtp['password']);
}

/**
 * Send an HTML email through the configured SMTP server.
 * Returns ['sent' => bool, 'error' => string].
 */
function send_school_mail(string $to, string $toName, string $subject, string $html, string $text, string $replyTo = '', string $replyToName = ''): array
{
    $config = lhs_config();

    if (!smtp_is_configured()) {
        error_log('[LHS website] SMTP is not configured in config.php — email not sent: ' . $subject);
        return ['sent' => false, 'error' => 'SMTP is not configured'];
    }

    $smtp = $config['smtp'];
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = (string) $smtp['host'];
        $mail->Port       = (int) ($smtp['port'] ?? 587);
        $mail->SMTPAuth   = true;
        $mail->Username   = (string) $smtp['username'];
        $mail->Password   = (string) $smtp['password'];
        $secure           = strtolower((string) ($smtp['secure'] ?? ''));
        if ($secure === 'ssl' || $secure === 'smtps') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } elseif ($secure === 'tls' || $secure === 'starttls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } else {
            $mail->SMTPSecure = '';
            $mail->SMTPAutoTLS = false;
        }
        $mail->SMTPDebug  = SMTP::DEBUG_OFF;
        $mail->CharSet    = 'UTF-8';
        $mail->Timeout    = 20;

        $fromEmail = (string) ($smtp['from_email'] ?: $smtp['username']);
        $fromName  = (string) ($smtp['from_name'] ?? $config['school_name']);
        $mail->setFrom($fromEmail, $fromName);

        $mail->addAddress($to, $toName);
        if ($replyTo !== '' && valid_email($replyTo)) {
            $mail->addReplyTo($replyTo, $replyToName !== '' ? $replyToName : $replyTo);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html;
        $mail->AltBody = $text;

        $mail->send();
        return ['sent' => true, 'error' => ''];
    } catch (MailException $e) {
        error_log('[LHS website] Mail error: ' . $mail->ErrorInfo);
        return ['sent' => false, 'error' => $mail->ErrorInfo ?: $e->getMessage()];
    } catch (\Throwable $e) {
        error_log('[LHS website] Mail error: ' . $e->getMessage());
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
