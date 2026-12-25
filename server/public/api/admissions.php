<?php
/**
 * POST /api/admissions.php — receives an online admission application.
 * Saves it in PostgreSQL, then emails and WhatsApps the applicant and the school admin.
 */

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/lib/bootstrap.php';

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
$dobDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dob);
if ($dob !== '' && (!$dobDate || $dobDate->format('Y-m-d') !== $dob || $dobDate > new DateTimeImmutable())) $errors['dob'] = 'Please enter a valid date of birth.';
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

$busy = ' Please try again later or call the school on +256 705 199 900.';
try {
    if (rate_limited('form:' . client_ip(), (int) $config['rate_limit'], 600)
        || rate_limited('apply:' . (whatsapp_number($parentPhone) ?: $parentPhone), 6, 86400)) {
        json_response(['ok' => false, 'message' => 'Too many submissions.' . $busy], 429);
    }
    $application = q(
        'INSERT INTO applications (reference, student_first_name, student_last_name, gender, dob, class_applying, residency,
            current_school, parent_name, relationship, parent_phone, alternate_phone, parent_email, combination, message)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) RETURNING *',
        [make_reference('LHS-APP'), $firstName, $lastName, $gender, $dob ?: null, $class, $residency, $school,
            $parentName, $relation, $parentPhone, $altPhone, $parentEmail, $combination, $message]
    )->fetch();
} catch (Throwable $e) {
    error_log('[LHS] Application not saved: ' . $e->getMessage());
    json_response(['ok' => false, 'message' => 'We could not save your application right now.' . $busy], 500);
}

// The application is safe from here on. A failed message is logged for the dashboard, not shown as an error.
$sent = notify_application($application);

json_response([
    'ok'        => true,
    'reference' => $application['reference'],
    'message'   => 'Thank you! Your application has been received.',
    'email_sent'    => $sent['email:applicant'] === 'sent',
    'whatsapp_sent' => $sent['whatsapp:applicant'] === 'sent',
]);
