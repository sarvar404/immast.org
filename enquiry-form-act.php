<?php
require_once __DIR__ . '/include/config.php';
require_once __DIR__ . '/include/recaptcha.php';

if (session_id() === '') {
	session_start();
}

function enquiry_form_redirect_error($message)
{
	$_SESSION['enquiry_error'] = $message;
	header('Location: ' . SITE_ROOT . 'enquiry-form.php', true, 303);
	exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: ' . SITE_ROOT . 'enquiry-form.php', true, 303);
	exit;
}

$submittedCsrfToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
$sessionCsrfToken = isset($_SESSION['enquiry_csrf_token']) ? $_SESSION['enquiry_csrf_token'] : '';
if ($submittedCsrfToken === '' || $sessionCsrfToken === '' || !hash_equals($sessionCsrfToken, $submittedCsrfToken)) {
	enquiry_form_redirect_error('Your session has expired. Please reload the form and try again.');
}

$fields = array(
	'name' => isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '',
	'email' => isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '',
	'phone' => isset($_POST['phone']) && is_string($_POST['phone']) ? trim($_POST['phone']) : '',
	'course' => isset($_POST['course']) && is_string($_POST['course']) ? trim($_POST['course']) : '',
	'specialty' => isset($_POST['specialty']) && is_string($_POST['specialty']) ? trim($_POST['specialty']) : '',
	'date' => isset($_POST['date']) && is_string($_POST['date']) ? trim($_POST['date']) : '',
	'city' => isset($_POST['city']) && is_string($_POST['city']) ? trim($_POST['city']) : '',
	'state' => isset($_POST['state']) && is_string($_POST['state']) ? trim($_POST['state']) : ''
);
$allowedSpecialties = array(
	'Laparoscopic Gynaecology', 'Urology & Endourology', 'Basic Surgical Courses',
	'Laprocscopic Colorectal Surgery', 'Flexible GI Endoscopy', 'Diabetology',
	'Bariatric & Metabolic Surgery', 'General Practitioners', 'Hepato-Pancreato-Biliary Surgery',
	'Paediatric Surgery', 'Dermatology', 'OR Nursing Team', 'Laparoscopic Surgery for Hernia',
	'Proctology', 'Ophthalmology', 'Dental Science', 'Essential Surgical Skills', 'HERNIA',
	'Flexible Endoscopy Courses', 'Ear, Nose and Throat', 'Orthopaedics',
	'Laparoscopic General Surgery', 'Neurosurgery', 'Cardiology', 'Bronchoscopy', 'General Medicine'
);
$errors = array();
$nameLength = function_exists('mb_strlen') ? mb_strlen($fields['name'], 'UTF-8') : strlen($fields['name']);
$courseLength = function_exists('mb_strlen') ? mb_strlen($fields['course'], 'UTF-8') : strlen($fields['course']);
$cityLength = function_exists('mb_strlen') ? mb_strlen($fields['city'], 'UTF-8') : strlen($fields['city']);
$stateLength = function_exists('mb_strlen') ? mb_strlen($fields['state'], 'UTF-8') : strlen($fields['state']);

$lettersAndSpaces = '/\A\p{L}+(?: \p{L}+)*\z/u';
if ($nameLength > 15 || preg_match($lettersAndSpaces, $fields['name']) !== 1) {
	$errors[] = 'Name must contain letters and spaces only, up to 15 characters.';
}
if ($fields['email'] === '' || strlen($fields['email']) > 255 || !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
	$errors[] = 'Enter a valid email address.';
}
if (preg_match('/\A[0-9]{10}\z/', $fields['phone']) !== 1) {
	$errors[] = 'Mobile number must contain exactly 10 digits.';
}
if ($courseLength < 1 || $courseLength > 100 || preg_match($lettersAndSpaces, $fields['course']) !== 1) {
	$errors[] = 'Course must contain letters and spaces only.';
}
if (!in_array($fields['specialty'], $allowedSpecialties, true)) {
	$errors[] = 'Select a specialty from the list.';
}
if ($cityLength < 1 || $cityLength > 60 || preg_match($lettersAndSpaces, $fields['city']) !== 1) {
	$errors[] = 'City must contain letters and spaces only.';
}
if ($stateLength < 1 || $stateLength > 60 || preg_match($lettersAndSpaces, $fields['state']) !== 1) {
	$errors[] = 'State must contain letters and spaces only.';
}

$timezone = new DateTimeZone('Asia/Kolkata');
$today = new DateTimeImmutable('today', $timezone);
$scheduledDate = DateTimeImmutable::createFromFormat('!Y-m-d', $fields['date'], $timezone);
$dateErrors = DateTimeImmutable::getLastErrors();
if (!$scheduledDate || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0)) || $scheduledDate->format('Y-m-d') !== $fields['date'] || $scheduledDate < $today) {
	$errors[] = 'Select today or a future schedule date.';
}

if (!empty($errors)) {
	enquiry_form_redirect_error(implode(' ', $errors));
}

if (immast_recaptcha_secret_key() === '') {
	error_log('Enquiry form CAPTCHA secret is not configured.');
	enquiry_form_redirect_error('The enquiry form is temporarily unavailable. Please try again later.');
}
$captchaToken = isset($_POST['g-recaptcha-response']) && is_string($_POST['g-recaptcha-response'])
	? trim($_POST['g-recaptcha-response'])
	: '';
if (!immast_recaptcha_verify($captchaToken, $siteEnvironment['environment'])) {
	enquiry_form_redirect_error('Please complete the CAPTCHA before submitting the enquiry.');
}

if (!isset($connection) || !($connection instanceof mysqli) || !mysqli_set_charset($connection, 'utf8mb4')) {
	error_log('Enquiry form database connection is unavailable.');
	enquiry_form_redirect_error('Your enquiry could not be submitted. Please try again later.');
}

$statement = mysqli_prepare($connection, 'INSERT INTO `enquiry` (`name`, `email`, `phone`, `query`, `specialty`, `city`, `state`, `enquiry_date`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
if (!$statement) {
	error_log('Enquiry form database statement could not be prepared.');
	enquiry_form_redirect_error('Your enquiry could not be submitted. Please try again later.');
}
mysqli_stmt_bind_param($statement, 'ssssssss', $fields['name'], $fields['email'], $fields['phone'], $fields['course'], $fields['specialty'], $fields['city'], $fields['state'], $fields['date']);
$stored = mysqli_stmt_execute($statement);
mysqli_stmt_close($statement);
if (!$stored) {
	error_log('Enquiry form database insert failed.');
	enquiry_form_redirect_error('Your enquiry could not be submitted. Please try again later.');
}

$message = "Name: {$fields['name']}\nEmail: {$fields['email']}\nPhone: {$fields['phone']}\nSpecialty: {$fields['specialty']}\nCourse: {$fields['course']}\nScheduled on: {$fields['date']}\nCity: {$fields['city']}\nState: {$fields['state']}";
$recipients = 'Shikha.Rudraraju@immast.org,Sandhya.Mourya@immast.org,Surendra.Kamath@immast.org,NehaMaity.immast@immast.org';
$subject = 'Query From: ' . $fields['name'];
$headers = "From: immast.org\r\n";
@mail($recipients, $subject, $message, $headers);
@mail($fields['email'], $subject, $message, $headers);

unset($_SESSION['enquiry_csrf_token']);
header('Location: ' . SITE_ROOT . 'thankyou.php', true, 303);
exit;
?>
