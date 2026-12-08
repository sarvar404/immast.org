<?php
require_once __DIR__ . '/include/config.php';
require_once __DIR__ . '/include/recaptcha.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

function course_interest_response($status, $success, $message, $errors = array(), $csrfToken = null)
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
	course_interest_response(405, false, 'This request method is not allowed.');
}

if (session_id() === '') {
	session_start();
}

$submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
$sessionToken = isset($_SESSION['course_interest_csrf_token']) ? $_SESSION['course_interest_csrf_token'] : '';
if ($submittedToken === '' || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
	course_interest_response(403, false, 'Your session has expired. Please reload the page and try again.');
}

$name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) && is_string($_POST['phone']) ? trim($_POST['phone']) : '';
$inquiry = isset($_POST['inquiry']) && is_string($_POST['inquiry']) ? trim($_POST['inquiry']) : '';
$sourcePage = isset($_POST['source_page']) && is_string($_POST['source_page']) ? trim($_POST['source_page']) : '';
$allowedSourcePages = array('training-courses', 'technology-equipment-instruments', 'research-innovation');
$errors = array();
$nameLength = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
$inquiryLength = function_exists('mb_strlen') ? mb_strlen($inquiry, 'UTF-8') : strlen($inquiry);

if ($name === '' || $nameLength > 20 || preg_match('/\A\p{L}+(?: \p{L}+)*\z/u', $name) !== 1) {
	$errors['name'] = 'Enter a name using letters and spaces only (up to 20 characters).';
}
if ($email === '' || strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
	$errors['email'] = 'Enter a valid email address.';
}
if (!preg_match('/\A[0-9]{10}\z/', $phone)) {
	$errors['phone'] = 'Enter a phone number using exactly 10 digits.';
}
if ($inquiryLength > 10000 || preg_match('//u', $inquiry) !== 1) {
	$errors['inquiry'] = 'The inquiry must be 10,000 characters or fewer.';
}
if (!in_array($sourcePage, $allowedSourcePages, true)) {
	$errors['source_page'] = 'Reload the form and try submitting again.';
}

foreach (array('name', 'inquiry') as $fieldName) {
	if (preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $$fieldName)) {
		$errors[$fieldName] = 'Remove unsupported control characters.';
	}
}

if (!empty($errors)) {
	course_interest_response(422, false, 'Please check your name, email, and phone number.', $errors);
}

if (immast_recaptcha_secret_key() === '') {
	error_log('Course interest CAPTCHA secret is not configured.');
	course_interest_response(503, false, 'The course interest form is temporarily unavailable. Please try again later.');
}
$captchaToken = isset($_POST['g-recaptcha-response']) && is_string($_POST['g-recaptcha-response'])
	? trim($_POST['g-recaptcha-response'])
	: '';
if (!immast_recaptcha_verify($captchaToken, $siteEnvironment['environment'])) {
	course_interest_response(422, false, 'Please complete the CAPTCHA and try submitting again.', array('captcha' => 'CAPTCHA verification failed.'));
}

if (!isset($connection) || !($connection instanceof mysqli) || !mysqli_set_charset($connection, 'utf8mb4')) {
	error_log('Course interest database connection is unavailable.');
	course_interest_response(500, false, 'Your submission could not be saved. Please try again later.');
}

$createTableSql = "CREATE TABLE IF NOT EXISTS `course_interest` (
	`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(150) NOT NULL,
	`email` VARCHAR(255) NOT NULL,
	`phone` VARCHAR(20) NOT NULL,
	`inquiry` TEXT NOT NULL,
	`source_page` VARCHAR(100) NOT NULL DEFAULT 'training-courses',
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
if (!mysqli_query($connection, $createTableSql)) {
	error_log('Course interest table could not be created.');
	course_interest_response(500, false, 'Your submission could not be saved. Please try again later.');
}

$statement = mysqli_prepare($connection, 'INSERT INTO course_interest (name, email, phone, inquiry, source_page) VALUES (?, ?, ?, ?, ?)');
if (!$statement) {
	error_log('Course interest database statement could not be prepared.');
	course_interest_response(500, false, 'Your submission could not be saved. Please try again later.');
}

mysqli_stmt_bind_param($statement, 'sssss', $name, $email, $phone, $inquiry, $sourcePage);
$stored = mysqli_stmt_execute($statement);
mysqli_stmt_close($statement);
if (!$stored) {
	error_log('Course interest insert failed.');
	course_interest_response(500, false, 'Your submission could not be saved. Please try again later.');
}

$_SESSION['course_interest_csrf_token'] = bin2hex(random_bytes(32));
course_interest_response(200, true, 'Your form has been submitted successfully.', array(), $_SESSION['course_interest_csrf_token']);
?>
