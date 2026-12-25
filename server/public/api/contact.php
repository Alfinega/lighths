<?php
/**
 * POST /api/contact.php — receives a message from the contact form.
 * Saves it in PostgreSQL and emails the school admin.
 */

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/lib/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

$config = lhs_config();
$data   = request_body();

if (field($data, 'website', 100) !== '') {
    json_response(['ok' => true, 'message' => 'Message received.']);
}

$errors = [];

$name    = field($data, 'name', 100);
$email   = field($data, 'email', 190);
$phone   = field($data, 'phone', 30);
$subject = field($data, 'subject', 80);
$message = field($data, 'message', 3000);

$validSubjects = [
    'General enquiry',
    'Admissions',
    'Fees & payments',
    'Academics',
    'Boarding',
    'Sports & co-curricular',
    'Other',
];

if (strlen($name) < 2) $errors['name'] = 'Please enter your full name.';
if (!valid_email($email)) $errors['email'] = 'Please enter a valid email address.';
if ($phone !== '' && !valid_phone($phone)) $errors['phone'] = 'Please enter a valid phone number.';
if (!in_array($subject, $validSubjects, true)) $errors['subject'] = 'Please choose a subject.';
if (strlen($message) < 10) $errors['message'] = 'Please write a message of at least 10 characters.';

if ($errors) {
    json_response(['ok' => false, 'message' => 'Please check the highlighted fields and try again.', 'errors' => $errors], 422);
}

try {
    if (rate_limited('form:' . client_ip(), (int) $config['rate_limit'], 600)) {
        json_response(['ok' => false, 'message' => 'Too many messages sent. Please try again later.'], 429);
    }
    $row = q('INSERT INTO messages (reference, name, email, phone, subject, message) VALUES (?,?,?,?,?,?) RETURNING *',
        [make_reference('LHS-MSG'), $name, $email, $phone, $subject, $message])->fetch();
} catch (Throwable $e) {
    error_log('[LHS] Message not saved: ' . $e->getMessage());
    json_response(['ok' => false, 'message' => 'We could not save your message right now.'], 500);
}

notify_message($row);

json_response([
    'ok'        => true,
    'reference' => $row['reference'],
    'message'   => 'Thank you! Your message has been received. We will get back to you shortly.',
]);
