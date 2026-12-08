<?php
require_once __DIR__ . '/include/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: enquiry-form.php');
	exit;
}

if (!isset($connection) || !($connection instanceof mysqli) || !mysqli_set_charset($connection, 'utf8mb4')) {
	error_log('Inquiry form database connection is unavailable.');
	header('Location: enquiry-form.php?error=submit');
	exit;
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

if ($fields['name'] === '' || !filter_var($fields['email'], FILTER_VALIDATE_EMAIL) || $fields['phone'] === '' ||
	$fields['course'] === '' || $fields['date'] === '' || $fields['city'] === '' || $fields['state'] === '') {
	header('Location: enquiry-form.php?error=invalid');
	exit;
}

$statement = mysqli_prepare($connection, 'INSERT INTO `enquiry` (`name`, `email`, `phone`, `query`, `specialty`, `city`, `state`, `enquiry_date`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
if (!$statement) {
	error_log('Inquiry form database statement could not be prepared.');
	header('Location: enquiry-form.php?error=submit');
	exit;
}

mysqli_stmt_bind_param($statement, 'ssssssss', $fields['name'], $fields['email'], $fields['phone'], $fields['course'], $fields['specialty'], $fields['city'], $fields['state'], $fields['date']);
$stored = mysqli_stmt_execute($statement);
mysqli_stmt_close($statement);

if (!$stored) {
	error_log('Inquiry form database insert failed.');
	header('Location: enquiry-form.php?error=submit');
	exit;
}

$message = "Name: {$fields['name']}\nEmail: {$fields['email']}\nPhone: {$fields['phone']}\nSpecialty: {$fields['specialty']}\nCourse: {$fields['course']}\nScheduled on: {$fields['date']}\nCity: {$fields['city']}\nState: {$fields['state']}";
$recipients = 'Shikha.Rudraraju@immast.org,Sandhya.Mourya@immast.org,Surendra.Kamath@immast.org,NehaMaity.immast@immast.org';
$subject = 'Query From: ' . str_replace(array("\r", "\n"), '', $fields['name']);
$headers = "From: immast.org\r\n";
@mail($recipients, $subject, $message, $headers);
@mail($fields['email'], $subject, $message, $headers);

header('Location: thankyou.php');
exit;
?>
