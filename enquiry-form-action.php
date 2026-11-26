<?php
require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_POST['name'] != '' && $_POST['phone'] != '' && $_POST['email'] && $_POST['txt_message']) {
    echo "<pre>";
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $msg = $_POST['txt_message'];

    $subject = "Query From : " . $name;

    $mail = new PHPMailer(true);
    $mail->SMTPDebug = 3;
    $mail->isSMTP();
    $mail->Host = 'localhost';
    $mail->SMTPAuth = true;
    $mail->Username = "";
    $mail->Password = "";
    $mail->SMTPSecure = "tls";
    $mail->Port = 587;

    $mail->From = "Shikha.Rudraraju@immast.org";
    $mail->FromName = "IMMAST";

    $mail->addAddress($email, $name);
    // $mail->addAddress('Shikha.Rudraraju@immast.org');
    // $mail->addAddress('Sandhya.Mourya@immast.org');
    // $mail->addAddress('Surendra.Kamath@immast.org');
    // $mail->addAddress('NehaMaity.immast@immast.org');
    $mail_to = $email;
    $mail->isHTML(true);

    $mail->Subject = $subject;
    $mail->Body = $msg;
    try {
        $mail->send();
        $sts = '1';
        header("location:thankyou.php");
    } catch (Exception $e) {
        $sts = '0';
        // var_dump($e);
        // header('location:enquiry-form.php');
    }
} else {
    header('location:enquiry-form.php');
}
