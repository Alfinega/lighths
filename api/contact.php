<?php
/**
 * POST /api/contact.php — receives a message from the contact form.
 * Stores the message in data/messages.jsonl and emails the school.
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

$config = lhs_config();
$data   = request_body();

if (field($data, 'website', 100) !== '') {
    json_response(['ok' => true, 'message' => 'Message received.']);
}

if (rate_limit_exceeded((int) ($config['rate_limit'] ?? 8))) {
    json_response(['ok' => false, 'message' => 'Too many messages sent. Please try again later or call the school on +256 705 199 900.'], 429);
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

$reference = make_reference('LHS-MSG');

$record = [
    'type'         => 'contact',
    'reference'    => $reference,
    'submitted_at' => date('c'),
    'name'         => $name,
    'email'        => $email,
    'phone'        => $phone,
    'subject'      => $subject,
    'message'      => $message,
    'ip'           => client_ip(),
];

if (!append_record('messages.jsonl', $record)) {
    json_response(['ok' => false, 'message' => 'We could not save your message right now. Please email lighthighschoolseguku@gmail.com or call +256 705 199 900.'], 500);
}

$rows = email_rows([
    'Reference' => $reference,
    'Received'  => date('D, d M Y \a\t H:i'),
    'Name'      => $name,
    'Email'     => $email,
    'Phone'     => $phone,
    'Subject'   => $subject,
    'Message'   => $message,
]);

$html = email_layout(
    'New website enquiry',
    'A new message has been sent through the contact form on the school website.',
    $rows
);
$text = "New website enquiry\nReference: $reference\nName: $name\nEmail: $email\nPhone: $phone\nSubject: $subject\n\n$message";

$sent = send_school_mail(
    (string) $config['school_email'],
    (string) $config['school_name'],
    'Website enquiry — ' . $subject . ' — ' . $name . ' [' . $reference . ']',
    $html,
    $text,
    $email,
    $name
);

json_response([
    'ok'        => true,
    'reference' => $reference,
    'message'   => 'Thank you! Your message has been received. We will get back to you shortly.',
    'email_sent'=> $sent['sent'],
]);
