<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

ob_start();
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/include/config.php';
require_once __DIR__ . '/include/recaptcha.php';

if (session_id() === '') {
	session_start();
}

function career_form_redirect_error($message, $siteRoot)
{
	$_SESSION['career_form_error'] = $message;
	$jobId = isset($_POST['job_id']) && is_scalar($_POST['job_id']) && ctype_digit((string) $_POST['job_id'])
		? (int) $_POST['job_id']
		: 0;
	$target = $jobId > 0 ? 'job-detail.php?job_id=' . $jobId : 'career.php';
	header('Location: ' . $siteRoot . $target, true, 303);
	exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	header('Allow: POST');
	exit('This request method is not allowed.');
}

$submittedCsrfToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
$sessionCsrfToken = isset($_SESSION['career_form_csrf_token']) ? $_SESSION['career_form_csrf_token'] : '';
if ($submittedCsrfToken === '' || $sessionCsrfToken === '' || !hash_equals($sessionCsrfToken, $submittedCsrfToken)) {
	career_form_redirect_error('Your session has expired. Please reload the page and try again.', SITE_ROOT);
}

$name = isset($_POST['txt_name']) && is_string($_POST['txt_name']) ? trim($_POST['txt_name']) : '';
$email = isset($_POST['txt_email']) && is_string($_POST['txt_email']) ? trim($_POST['txt_email']) : '';
$phone = isset($_POST['txt_phone']) && is_string($_POST['txt_phone']) ? trim($_POST['txt_phone']) : '';
$position = isset($_POST['txt_job']) && is_string($_POST['txt_job']) ? trim($_POST['txt_job']) : '';
$jobId = isset($_POST['job_id']) && is_scalar($_POST['job_id']) && ctype_digit((string) $_POST['job_id'])
	? (int) $_POST['job_id']
	: 0;
// The message is optional and intentionally has no validation rules.
$message = isset($_POST['txt_message']) && is_string($_POST['txt_message']) ? $_POST['txt_message'] : '';
$allowedPositions = array('Nurse', 'Doctor', 'Attendant', 'Orthopaedic');
$errors = array();
$nameLength = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
$phoneDigits = preg_replace('/\D+/', '', $phone);

if ($name === '' || $nameLength > 150 || preg_match('//u', $name) !== 1) {
	$errors[] = 'Enter your name (up to 150 characters).';
}
if ($email === '' || strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
	$errors[] = 'Enter a valid email address.';
}
if ($phone === '' || strlen($phone) > 20 || !preg_match('/\A\+?[0-9().\s-]+\z/', $phone) || strlen($phoneDigits) < 7 || strlen($phoneDigits) > 15) {
	$errors[] = 'Enter a valid mobile number.';
}
if ($jobId > 0) {
	$jobStatement = mysqli_prepare($connection, "SELECT job_position FROM jobs WHERE job_id = ? AND job_status = 'A' LIMIT 1");
	if ($jobStatement) {
		mysqli_stmt_bind_param($jobStatement, 'i', $jobId);
		if (mysqli_stmt_execute($jobStatement)) {
			mysqli_stmt_bind_result($jobStatement, $activeJobPosition);
			if (!mysqli_stmt_fetch($jobStatement) || !is_string($activeJobPosition) || !hash_equals($activeJobPosition, $position)) {
				$errors[] = 'Select a valid job position.';
			}
		} else {
			$errors[] = 'The selected job is unavailable. Please try again.';
		}
		mysqli_stmt_close($jobStatement);
	} else {
		$errors[] = 'The selected job is unavailable. Please try again.';
	}
} elseif (!in_array($position, $allowedPositions, true)) {
	$errors[] = 'Select a valid position.';
}

$cv = isset($_FILES['txt_cv']) && is_array($_FILES['txt_cv']) ? $_FILES['txt_cv'] : null;
if ($cv === null || !isset($cv['error']) || $cv['error'] === UPLOAD_ERR_NO_FILE) {
	$errors[] = 'Upload your CV as a PDF file.';
} elseif ($cv['error'] !== UPLOAD_ERR_OK) {
	$errors[] = 'The CV upload failed. Please choose a PDF file up to 1 MB.';
} else {
	$cvSize = isset($cv['size']) ? (int) $cv['size'] : 0;
	$cvName = isset($cv['name']) ? $cv['name'] : '';
	$cvTemporaryPath = isset($cv['tmp_name']) ? $cv['tmp_name'] : '';
	$hasPdfExtension = strtolower(pathinfo($cvName, PATHINFO_EXTENSION)) === 'pdf';
	$hasPdfSignature = $cvTemporaryPath !== '' && is_uploaded_file($cvTemporaryPath) && file_get_contents($cvTemporaryPath, false, null, 0, 5) === '%PDF-';
	$hasPdfMimeType = true;
	if (class_exists('finfo') && $cvTemporaryPath !== '' && is_file($cvTemporaryPath)) {
		$fileInfo = new finfo(FILEINFO_MIME_TYPE);
		$hasPdfMimeType = $fileInfo->file($cvTemporaryPath) === 'application/pdf';
	}
	if (!$hasPdfExtension || !$hasPdfSignature || !$hasPdfMimeType) {
		$errors[] = 'Only valid PDF files are accepted for the CV.';
	} elseif ($cvSize <= 0 || $cvSize > 1024 * 1024) {
		$errors[] = 'The CV PDF must be 1 MB or smaller.';
	}
}

if (!empty($errors)) {
	career_form_redirect_error(implode(' ', $errors), SITE_ROOT);
}

$captchaSecret = immast_recaptcha_secret_key();
if ($captchaSecret === '') {
	error_log('Career form reCAPTCHA secret is not configured.');
	career_form_redirect_error('The application form is temporarily unavailable. Please try again later.', SITE_ROOT);
}
$captchaToken = isset($_POST['g-recaptcha-response']) && is_string($_POST['g-recaptcha-response'])
	? trim($_POST['g-recaptcha-response'])
	: '';
if (!immast_recaptcha_verify($captchaToken, $siteEnvironment['environment'])) {
	career_form_redirect_error('Please complete the CAPTCHA and try submitting your application again.', SITE_ROOT);
}

if (!isset($connection) || !($connection instanceof mysqli) || !mysqli_set_charset($connection, 'utf8mb4')) {
	error_log('Career application database connection is unavailable.');
	career_form_redirect_error('Your application could not be saved. Please try again later.', SITE_ROOT);
}

$createTableSql = "CREATE TABLE IF NOT EXISTS `course_career` (
	`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(150) NOT NULL,
	`email` VARCHAR(255) NOT NULL,
	`phone` VARCHAR(20) NOT NULL,
	`position` VARCHAR(150) NOT NULL,
	`message` TEXT NOT NULL,
	`cv_path` VARCHAR(255) NOT NULL,
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
if (!mysqli_query($connection, $createTableSql)) {
	error_log('Career application table could not be created.');
	career_form_redirect_error('Your application could not be saved. Please try again later.', SITE_ROOT);
}

$uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'pdf';
if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0750, true) && !is_dir($uploadDirectory)) {
	error_log('Career CV upload directory could not be created.');
	career_form_redirect_error('Your CV could not be stored. Please try again later.', SITE_ROOT);
}

$storedFileName = bin2hex(random_bytes(16)) . '.pdf';
$storedFilePath = $uploadDirectory . DIRECTORY_SEPARATOR . $storedFileName;
$relativeCvPath = 'pdf/' . $storedFileName;
if (!move_uploaded_file($cv['tmp_name'], $storedFilePath)) {
	error_log('Career CV file could not be moved to its storage directory.');
	career_form_redirect_error('Your CV could not be stored. Please try again later.', SITE_ROOT);
}

$statement = mysqli_prepare($connection, 'INSERT INTO course_career (name, email, phone, position, message, cv_path) VALUES (?, ?, ?, ?, ?, ?)');
if (!$statement) {
	@unlink($storedFilePath);
	error_log('Career application database statement could not be prepared.');
	career_form_redirect_error('Your application could not be saved. Please try again later.', SITE_ROOT);
}
mysqli_stmt_bind_param($statement, 'ssssss', $name, $email, $phone, $position, $message, $relativeCvPath);
$stored = mysqli_stmt_execute($statement);
mysqli_stmt_close($statement);
if (!$stored) {
	@unlink($storedFilePath);
	error_log('Career application database insert failed.');
	career_form_redirect_error('Your application could not be saved. Please try again later.', SITE_ROOT);
}

// Keep the existing email notification, but the database remains the saved application record.
$safeName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safePhone = htmlspecialchars($phone, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeEmail = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safePosition = htmlspecialchars($position, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
$mailBody = "<html><body><table border='1' cellpadding='10' cellspacing='0' style='width:80%; border-collapse:collapse;'>
	<tr><td><strong>Name:</strong></td><td>{$safeName}</td></tr>
	<tr><td><strong>Phone:</strong></td><td>{$safePhone}</td></tr>
	<tr><td><strong>Email:</strong></td><td>{$safeEmail}</td></tr>
	<tr><td><strong>Job Position:</strong></td><td>{$safePosition}</td></tr>
	<tr><td><strong>Message:</strong></td><td>{$safeMessage}</td></tr>
</table></body></html>";

$mail = new PHPMailer(true);
try {
	$mail->isSMTP();
	$mail->Host = 'smtp.gmail.com';
	$mail->SMTPAuth = true;
	$mail->Username = 'immast44@gmail.com';
	$mail->Password = 'hfkargjvbzjsgjjk';
	$mail->SMTPSecure = 'tls';
	$mail->Port = 587;
	$mail->setFrom('immast44@gmail.com', 'IMMAST Career Form');
	$mail->addAddress('careers.immast@immast.org');
	$mail->addReplyTo($email, $name);
	$mail->addAttachment($storedFilePath, $storedFileName);
	$mail->isHTML(true);
	$mail->Subject = 'Career form submission';
	$mail->Body = $mailBody;
	$mail->send();
} catch (Exception $e) {
	error_log('Career application notification email could not be sent: ' . $mail->ErrorInfo);
}

unset($_SESSION['career_form_csrf_token']);
header('Location: ' . SITE_ROOT . 'thankyou.php', true, 303);
exit;
?>
