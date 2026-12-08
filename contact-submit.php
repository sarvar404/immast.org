<?php
require_once __DIR__ . '/include/config.php';
require_once __DIR__ . '/include/contact_captcha.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

function contact_json_response($status, $success, $message, $errors = array(), $csrfToken = null)
{
	http_response_code($status);
	$response = array(
		'success' => $success,
		'message' => $message,
		'errors' => (object) $errors
	);
	if ($csrfToken !== null) {
		$response['csrfToken'] = $csrfToken;
	}
	echo json_encode($response);
	exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Allow: POST');
	contact_json_response(405, false, 'This request method is not allowed.');
}

if (session_id() === '') {
	session_start();
}

$submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
$sessionToken = isset($_SESSION['contact_csrf_token']) ? $_SESSION['contact_csrf_token'] : '';
if ($submittedToken === '' || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
	contact_json_response(403, false, 'Your session has expired. Please reload the page and try again.');
}

if (!empty($_POST['website'])) {
	contact_json_response(400, false, 'The message could not be submitted.');
}

$now = time();
$recentAttempts = isset($_SESSION['contact_attempts']) && is_array($_SESSION['contact_attempts'])
	? $_SESSION['contact_attempts']
	: array();
$recentAttempts = array_values(array_filter($recentAttempts, function ($timestamp) use ($now) {
	return is_numeric($timestamp) && (int) $timestamp > $now - 60;
}));
if (count($recentAttempts) >= 10) {
	contact_json_response(429, false, 'Please wait a moment before submitting another message.');
}
$recentAttempts[] = $now;
$_SESSION['contact_attempts'] = $recentAttempts;

$fields = array(
	'name' => isset($_POST['txt_name']) && is_string($_POST['txt_name']) ? trim($_POST['txt_name']) : '',
	'email' => isset($_POST['txt_email']) && is_string($_POST['txt_email']) ? trim($_POST['txt_email']) : '',
	'mobile' => isset($_POST['txt_phone']) && is_string($_POST['txt_phone']) ? trim($_POST['txt_phone']) : '',
	'subject' => isset($_POST['txt_subject']) && is_string($_POST['txt_subject']) ? trim($_POST['txt_subject']) : '',
	'message' => isset($_POST['txt_message']) && is_string($_POST['txt_message']) ? trim($_POST['txt_message']) : ''
);
$errors = array();
$nameLength = function_exists('mb_strlen') ? mb_strlen($fields['name'], 'UTF-8') : strlen($fields['name']);
$subjectLength = function_exists('mb_strlen') ? mb_strlen($fields['subject'], 'UTF-8') : strlen($fields['subject']);

if ($fields['name'] === '' || $nameLength > 150 || preg_match('//u', $fields['name']) !== 1) {
	$errors['txt_name'] = 'Enter your name (up to 150 characters).';
}
if ($fields['email'] === '' || strlen($fields['email']) > 255 || !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
	$errors['txt_email'] = 'Enter a valid email address.';
}
$mobileDigits = preg_replace('/\D+/', '', $fields['mobile']);
if ($fields['mobile'] === '' || strlen($fields['mobile']) > 20 || !preg_match('/\A\+?[0-9().\s-]+\z/', $fields['mobile']) || strlen($mobileDigits) < 7 || strlen($mobileDigits) > 15) {
	$errors['txt_phone'] = 'Enter a valid mobile number.';
}
if ($fields['subject'] === '' || $subjectLength > 255 || preg_match('//u', $fields['subject']) !== 1) {
	$errors['txt_subject'] = 'Enter a subject (up to 255 characters).';
}
$messageLength = function_exists('mb_strlen') ? mb_strlen($fields['message'], 'UTF-8') : strlen($fields['message']);
if ($fields['message'] === '' || $messageLength > 10000 || preg_match('//u', $fields['message']) !== 1) {
	$errors['txt_message'] = 'Enter a message (up to 10,000 characters).';
}

foreach (array('name', 'subject', 'message') as $fieldName) {
	if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $fields[$fieldName])) {
		$errors[$fieldName] = 'Remove unsupported control characters.';
	}
}

if (!empty($errors)) {
	contact_json_response(422, false, 'Please correct the highlighted fields.', $errors);
}

$captchaSettings = contact_captcha_settings($siteEnvironment['environment']);
if ($captchaSettings['enabled']) {
	$captchaToken = isset($_POST['g-recaptcha-response']) && is_string($_POST['g-recaptcha-response'])
		? trim($_POST['g-recaptcha-response'])
		: (isset($_POST['captchaval']) && is_string($_POST['captchaval']) ? trim($_POST['captchaval']) : '');
	if ($captchaSettings['secret_key'] === '') {
		error_log('Contact form CAPTCHA secret is not configured for this environment.');
		contact_json_response(503, false, 'The contact form is temporarily unavailable. Please try again later.');
	}
	if ($captchaToken === '' || !contact_captcha_verify($captchaToken, $captchaSettings['secret_key'], $siteEnvironment['environment'])) {
		contact_json_response(422, false, 'Please complete the CAPTCHA and try again.', array('captcha' => 'CAPTCHA verification failed.'));
	}
}

if (!isset($connection) || !($connection instanceof mysqli)) {
	error_log('Contact form database connection is unavailable.');
	contact_json_response(500, false, 'Your message could not be submitted. Please try again later.');
}
if (!mysqli_set_charset($connection, 'utf8mb4')) {
	error_log('Contact form database character set could not be configured.');
	contact_json_response(500, false, 'Your message could not be submitted. Please try again later.');
}

$createTableSql = "CREATE TABLE IF NOT EXISTS `write_to_us` (
	`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(150) NOT NULL,
	`email` VARCHAR(255) NOT NULL,
	`mobile` VARCHAR(20) NOT NULL,
	`subject` VARCHAR(255) NOT NULL,
	`message` TEXT NOT NULL,
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
if (!mysqli_query($connection, $createTableSql)) {
	error_log('Contact form database table could not be created.');
	contact_json_response(500, false, 'Your message could not be submitted. Please try again later.');
}

$statement = mysqli_prepare($connection, 'INSERT INTO write_to_us (name, email, mobile, subject, message) VALUES (?, ?, ?, ?, ?)');
if (!$statement) {
	error_log('Contact form database statement could not be prepared.');
	contact_json_response(500, false, 'Your message could not be submitted. Please try again later.');
}

mysqli_stmt_bind_param($statement, 'sssss', $fields['name'], $fields['email'], $fields['mobile'], $fields['subject'], $fields['message']);
$stored = mysqli_stmt_execute($statement);
mysqli_stmt_close($statement);

if (!$stored) {
	error_log('Contact form database insert failed.');
	contact_json_response(500, false, 'Your message could not be submitted. Please try again later.');
}

$_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
contact_json_response(200, true, 'Thank you! Your message has been submitted successfully.', array(), $_SESSION['contact_csrf_token']);
?>
