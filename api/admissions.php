<?php
/**
 * POST /api/admissions.php — receives an online admission application.
 * Stores the application in data/applications.jsonl and emails the school.
 */

declare(strict_types=1);

require_once __DIR__ . '/../lib/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

$config = lhs_config();
$data   = request_body();

// Honeypot — bots fill hidden fields; silently accept without saving.
if (field($data, 'website', 100) !== '') {
    json_response(['ok' => true, 'reference' => '', 'message' => 'Application received.']);
}

if (rate_limit_exceeded((int) ($config['rate_limit'] ?? 8))) {
    json_response(['ok' => false, 'message' => 'Too many submissions. Please try again later or call the school on +256 705 199 900.'], 429);
}

$errors = [];

$firstName   = field($data, 'student_first_name', 60);
$lastName    = field($data, 'student_last_name', 60);
$gender      = field($data, 'gender', 20);
$dob         = field($data, 'dob', 20);
$class       = field($data, 'class_applying', 20);
$residency   = field($data, 'residency', 20);
$school      = field($data, 'current_school', 120);
$parentName  = field($data, 'parent_name', 100);
$relation    = field($data, 'relationship', 40);
$parentPhone = field($data, 'parent_phone', 30);
$altPhone    = field($data, 'alternate_phone', 30);
$parentEmail = field($data, 'parent_email', 190);
$combination = field($data, 'combination', 120);
$message     = field($data, 'message', 1500);
$consent     = field($data, 'consent', 10);

$validClasses   = ['S.1', 'S.2', 'S.3', 'S.4', 'S.5', 'S.6'];
$validResidency = ['Day', 'Boarding'];
$validGenders   = ['Girl', 'Boy'];
$validRelations = ['Mother', 'Father', 'Guardian', 'Other'];

if (strlen($firstName) < 2) $errors['student_first_name'] = 'Please enter the student\'s first name.';
if (strlen($lastName) < 2)  $errors['student_last_name']  = 'Please enter the student\'s last name.';
if (!in_array($gender, $validGenders, true)) $errors['gender'] = 'Please select the student\'s gender.';
if ($dob !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) $errors['dob'] = 'Please enter a valid date of birth.';
if (!in_array($class, $validClasses, true)) $errors['class_applying'] = 'Please choose the class you are applying for.';
if (!in_array($residency, $validResidency, true)) $errors['residency'] = 'Please choose Day or Boarding.';
if (strlen($school) < 2) $errors['current_school'] = 'Please enter the current or last school.';
if (strlen($parentName) < 2) $errors['parent_name'] = 'Please enter the parent or guardian\'s name.';
if (!in_array($relation, $validRelations, true)) $errors['relationship'] = 'Please select your relationship to the student.';
if (!valid_phone($parentPhone)) $errors['parent_phone'] = 'Please enter a valid phone number.';
if ($altPhone !== '' && !valid_phone($altPhone)) $errors['alternate_phone'] = 'Please enter a valid alternate phone number.';
if ($parentEmail !== '' && !valid_email($parentEmail)) $errors['parent_email'] = 'Please enter a valid email address.';
if ($consent !== 'yes') $errors['consent'] = 'Please confirm that the information is accurate and that we may contact you.';

if ($errors) {
    json_response(['ok' => false, 'message' => 'Please check the highlighted fields and try again.', 'errors' => $errors], 422);
}

$reference = make_reference('LHS-APP');
$submittedAt = date('c');
$studentName = $firstName . ' ' . $lastName;

$record = [
    'type'          => 'admission',
    'reference'     => $reference,
    'submitted_at'  => $submittedAt,
    'student_name'  => $studentName,
    'gender'        => $gender,
    'dob'           => $dob,
    'class'         => $class,
    'residency'     => $residency,
    'current_school'=> $school,
    'parent_name'   => $parentName,
    'relationship'  => $relation,
    'parent_phone'  => $parentPhone,
    'alternate_phone' => $altPhone,
    'parent_email'  => $parentEmail,
    'combination'   => $combination,
    'message'       => $message,
    'consent'       => true,
    'ip'            => client_ip(),
];

if (!append_record('applications.jsonl', $record)) {
    json_response(['ok' => false, 'message' => 'We could not save your application right now. Please call the school on +256 705 199 900.'], 500);
}

$rows = email_rows([
    'Reference'            => $reference,
    'Submitted'            => date('D, d M Y \a\t H:i'),
    'Student name'         => $studentName,
    'Gender'               => $gender,
    'Date of birth'        => $dob,
    'Class applying for'   => $class,
    'Residency'            => $residency,
    'Current / last school'=> $school,
    'Parent / guardian'    => $parentName . ' (' . $relation . ')',
    'Phone'                => $parentPhone,
    'Alternate phone'      => $altPhone,
    'Email'                => $parentEmail,
    'Subject combination'  => $combination,
    'Additional notes'     => $message,
]);

$schoolHtml = email_layout(
    'New admission application',
    'A new online application has been submitted through the school website. Please review it and contact the parent or guardian.',
    $rows
);
$schoolText = "New admission application\nReference: $reference\nStudent: $studentName\nClass: $class ($residency)\nParent: $parentName\nPhone: $parentPhone\nEmail: $parentEmail";

$sent = send_school_mail(
    (string) $config['school_email'],
    (string) $config['school_name'],
    'New admission application — ' . $studentName . ' (' . $class . ', ' . $residency . ') [' . $reference . ']',
    $schoolHtml,
    $schoolText,
    $parentEmail,
    $parentName
);

// Confirmation to the parent / guardian.
$autoReplySent = false;
if (!empty($config['send_auto_reply']) && valid_email($parentEmail)) {
    $ackRows = email_rows([
        'Reference'          => $reference,
        'Student'            => $studentName,
        'Class applying for' => $class,
        'Residency'          => $residency,
        'Current / last school' => $school,
    ]);
    $ackHtml = email_layout(
        'Application received',
        'Dear ' . e($parentName) . ',<br><br>Thank you for applying to <strong>Light High School Seguku</strong>. We have received your application and our admissions team will contact you on <strong>' . e($parentPhone) . '</strong> to discuss the next steps and the documents required.<br><br>Please keep the reference number below for your records.',
        $ackRows,
        'This message confirms receipt of your application; it is not a final offer of admission. If you need to reach us sooner, call +256 705 199 900 or +256 783 304 150.'
    );
    $ackText = "Dear $parentName,\n\nThank you for applying to Light High School Seguku. We have received your application (Reference: $reference) for $studentName, $class ($residency). Our admissions team will contact you on $parentPhone.\n\nThis is a confirmation of receipt, not a final offer of admission.\n\nLight High School Seguku\n+256 705 199 900 / +256 783 304 150";
    $ack = send_school_mail(
        $parentEmail,
        $parentName,
        'Application received — Light High School Seguku [' . $reference . ']',
        $ackHtml,
        $ackText,
        (string) $config['school_email'],
        (string) $config['school_name']
    );
    $autoReplySent = $ack['sent'];
}

json_response([
    'ok'             => true,
    'reference'      => $reference,
    'message'        => 'Thank you! Your application has been received.',
    'email_sent'     => $sent['sent'],
    'auto_reply_sent'=> $autoReplySent,
]);
