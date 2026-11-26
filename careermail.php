<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Adjust path if not using Composer

ob_start();
session_start();

if ($_POST) {
    $pname = $_POST['txt_name'];
    $txt_phone = $_POST['txt_phone'];
    $txt_email = $_POST['txt_email'];
    $txt_message = $_POST['txt_message'];
    $txt_job = $_POST['txt_job'];

    $recipient_email = 'careers.immast@immast.org';
    $subject = 'Career form submission';

    // Construct HTML message
    $message = "
    <html>
    <head><title>Career Form Submission</title></head>
    <body>
    <table border='1' cellpadding='10' cellspacing='0' style='width:80%; border-collapse:collapse;'>
        <tr><td><strong>Name:</strong></td><td>{$pname}</td></tr>
        <tr><td><strong>Phone:</strong></td><td>{$txt_phone}</td></tr>
        <tr><td><strong>Email:</strong></td><td>{$txt_email}</td></tr>
        <tr><td><strong>Job Position:</strong></td><td>{$txt_job}</td></tr>
        <tr><td><strong>Message:</strong></td><td>{$txt_message}</td></tr>
    </table>
    </body>
    </html>
    ";

    // File attachment
    $attachment_tmp = $_FILES['txt_cv']['tmp_name'];
    $attachment_name = $_FILES['txt_cv']['name'];

    // Initialize PHPMailer
    $mail = new PHPMailer(true);

    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'immast44@gmail.com';
        $mail->Password   = 'hfkargjvbzjsgjjk';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Email headers
        $mail->setFrom('immast44@gmail.com', 'IMMAST Career Form');
        $emails = explode(',', $recipient_email);
        foreach ($emails as $email) {
            $mail->addAddress(trim($email));
        }

        $mail->addReplyTo($txt_email);
        if (!empty($attachment_tmp)) {
            $mail->addAttachment($attachment_tmp, $attachment_name);
        }

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;

        $mail->send();
        header("Location: thankyou.php");
        exit;
    } catch (Exception $e) {
        echo "Mailer Error: " . $mail->ErrorInfo;
    }
}
?>
