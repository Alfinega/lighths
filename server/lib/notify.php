<?php
/** Email and WhatsApp notifications. Every attempt is written to the notifications table. */
declare(strict_types=1);

const APPLICANT_AND_ADMIN = [['email', 'applicant'], ['whatsapp', 'applicant'], ['email', 'admin'], ['whatsapp', 'admin']];

/** Uganda-first phone number in the digits-only form WhatsApp needs, or '' when unusable. */
function whatsapp_number(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    if (str_starts_with($digits, '00')) {
        $digits = substr($digits, 2);
    } elseif (preg_match('/^0\d{9}$/', $digits)) {
        $digits = '256' . substr($digits, 1);
    } elseif (preg_match('/^7\d{8}$/', $digits)) {
        $digits = '256' . $digits;
    } elseif (preg_match('/^2560(\d{9})$/', $digits, $m)) {
        $digits = '256' . $m[1];
    }
    return preg_match('/^[1-9]\d{9,14}$/', $digits) ? $digits : '';
}

function whatsapp_ready(): bool
{
    $c = lhs_config()['whatsapp'];
    return $c['token'] !== '' && $c['phone_number_id'] !== '';
}

/** Send an approved WhatsApp template. Returns [status, detail]. */
function send_whatsapp(string $to, string $template, array $values): array
{
    $c = lhs_config()['whatsapp'];
    if (!whatsapp_ready()) {
        return ['skipped', 'WhatsApp is not connected yet'];
    }
    if ($to === '') {
        return ['skipped', 'No usable WhatsApp number'];
    }
    // Template values may not contain line breaks, tabs or long runs of spaces.
    $params = array_map(static fn ($v) => ['type' => 'text', 'text' => mb_substr(trim(preg_replace('/\s+/u', ' ', (string) $v)), 0, 200) ?: '-'], $values);
    $ch = curl_init($c['api_base'] . '/' . rawurlencode($c['phone_number_id']) . '/messages');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $c['token']],
        CURLOPT_POSTFIELDS => json_encode([
            'messaging_product' => 'whatsapp', 'to' => $to, 'type' => 'template',
            'template' => ['name' => $template, 'language' => ['code' => $c['language']],
                'components' => [['type' => 'body', 'parameters' => $params]]],
        ], JSON_UNESCAPED_UNICODE),
    ]);
    $body = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $reply = json_decode((string) $body, true);
    if ($code >= 200 && $code < 300 && !empty($reply['messages'][0]['id'])) {
        return ['sent', 'Accepted by WhatsApp'];
    }
    return ['failed', mb_substr((string) ($reply['error']['message'] ?? (curl_error($ch) ?: 'WhatsApp answered HTTP ' . $code)), 0, 300)];
}

function log_notification(?int $applicationId, ?int $messageId, string $channel, string $audience, string $to, string $status, string $detail): void
{
    try {
        q('INSERT INTO notifications (application_id, message_id, channel, audience, recipient, status, detail) VALUES (?,?,?,?,?,?,?)',
            [$applicationId, $messageId, $channel, $audience, $to, $status, mb_substr($detail, 0, 500)]);
    } catch (Throwable $e) {
        error_log('[LHS] Notification not logged: ' . $e->getMessage());
    }
}

/** Send some or all notifications for an application. Returns ['email:applicant' => 'sent', ...]. */
function notify_application(array $a, array $which = APPLICANT_AND_ADMIN): array
{
    $config = lhs_config();
    $student = $a['student_first_name'] . ' ' . $a['student_last_name'];
    $place = $a['class_applying'] . ', ' . $a['residency'];
    $result = [];
    foreach ($which as [$channel, $audience]) {
        $to = $audience === 'admin'
            ? ($channel === 'email' ? $config['mail']['admin_email'] : whatsapp_number($config['whatsapp']['admin_number']))
            : ($channel === 'email' ? $a['parent_email'] : whatsapp_number($a['parent_phone']));
        if ($channel === 'whatsapp') {
            [$status, $detail] = $audience === 'admin'
                ? send_whatsapp($to, $config['whatsapp']['template_admin'], [$student, $place, $a['parent_name'], $a['parent_phone'], $a['reference']])
                : send_whatsapp($to, $config['whatsapp']['template_applicant'], [$a['parent_name'], $student, $place, $a['reference']]);
        } elseif (!valid_email($to)) {
            [$status, $detail] = ['skipped', 'No email address given'];
        } else {
            $r = $audience === 'admin' ? mail_admin_application($a, $student, $place) : mail_applicant($a, $student, $place);
            [$status, $detail] = $r['sent'] ? ['sent', 'Handed to the mail server'] : ['failed', $r['error']];
        }
        log_notification((int) $a['id'], null, $channel, $audience, $to, $status, $detail);
        $result[$channel . ':' . $audience] = $status;
    }
    return $result;
}

function mail_admin_application(array $a, string $student, string $place): array
{
    $config = lhs_config();
    $link = $config['site_url'] . '/admin?view=application&id=' . (int) $a['id'];
    $rows = email_rows([
        'Reference' => $a['reference'], 'Student' => $student, 'Gender' => $a['gender'], 'Date of birth' => $a['dob'],
        'Class' => $a['class_applying'], 'Residency' => $a['residency'], 'Current or last school' => $a['current_school'],
        'Parent or guardian' => $a['parent_name'] . ' (' . $a['relationship'] . ')', 'Phone' => $a['parent_phone'],
        'Alternate phone' => $a['alternate_phone'], 'Email' => $a['parent_email'],
        'Subject combination' => $a['combination'], 'Notes' => $a['message'],
    ]);
    return send_school_mail($config['mail']['admin_email'], $config['school_name'],
        'New application: ' . $student . ' (' . $place . ') [' . $a['reference'] . ']',
        email_layout('New admission application', 'A new application has come in through the school website. <a href="' . e($link) . '">Open it in the dashboard</a>.', $rows),
        "New admission application\nReference: {$a['reference']}\nStudent: $student ($place)\nParent: {$a['parent_name']}, {$a['parent_phone']}\nOpen: $link",
        $a['parent_email'], $a['parent_name']);
}

function mail_applicant(array $a, string $student, string $place): array
{
    $config = lhs_config();
    $rows = email_rows(['Reference' => $a['reference'], 'Student' => $student, 'Class' => $a['class_applying'],
        'Residency' => $a['residency'], 'Current or last school' => $a['current_school']]);
    return send_school_mail($a['parent_email'], $a['parent_name'],
        'We have received your application [' . $a['reference'] . ']',
        email_layout('Application received', 'Dear ' . e($a['parent_name']) . ',<br><br>Thank you for applying to Light High School Seguku. Our admissions team will contact you on <strong>' . e($a['parent_phone']) . '</strong> about the next steps and the documents to bring. Please keep the reference number below.', $rows,
            'This confirms that we received the application. It is not yet an offer of admission. To reach us sooner, call +256 705 199 900 or +256 783 304 150.'),
        "Dear {$a['parent_name']},\n\nThank you for applying to Light High School Seguku. We have received the application for $student ($place).\nReference: {$a['reference']}\n\nOur admissions team will contact you on {$a['parent_phone']}. This is not yet an offer of admission.\n\n+256 705 199 900 / +256 783 304 150",
        $config['mail']['admin_email'], $config['school_name']);
}

function notify_message(array $m): void
{
    $config = lhs_config();
    $r = send_school_mail($config['mail']['admin_email'], $config['school_name'],
        'Website enquiry: ' . $m['subject'] . ' from ' . $m['name'] . ' [' . $m['reference'] . ']',
        email_layout('New website enquiry', 'A message has come in through the contact form. Reply to this email to answer.', email_rows([
            'Reference' => $m['reference'], 'Name' => $m['name'], 'Email' => $m['email'], 'Phone' => $m['phone'],
            'Subject' => $m['subject'], 'Message' => $m['message']])),
        "New website enquiry\n{$m['name']} <{$m['email']}> {$m['phone']}\n{$m['subject']}\n\n{$m['message']}",
        $m['email'], $m['name']);
    log_notification(null, (int) $m['id'], 'email', 'admin', $config['mail']['admin_email'], $r['sent'] ? 'sent' : 'failed', $r['sent'] ? 'Handed to the mail server' : $r['error']);
}
