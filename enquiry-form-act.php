<?php

header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");    // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
//header ("Cache-Control: no-cache, must-revalidate");  // HTTP/1.1
header("Cache-control: private");
header("Pragma: no-cache");

define("DB_USER", "c0_immast_site");
define("DB_PASS", "xzrhTTmAL!L8");
define("DB_DATABASE", "c0_immast_site");
define("DB_HOST", "localhost");

$host = DB_HOST;
$name = DB_DATABASE;
$user = DB_USER;
$pass = DB_PASS;

$conn = new PDO("mysql:host=" . $host . ";dbname=" . $name . "", $user, $pass);

ob_start();
session_start();
if ($_POST) {
  // print_r($_POST);
  // die();
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $course = $_POST['course'];
  $specialty = $_POST['specialty'];
  $date = $_POST['date'];
  $city = $_POST['city'];
  $state = $_POST['state'];
  // $sp = $_POST['speciality'];

  $txt_message = $_POST['txt_message'];
  
  // Storing google recaptcha response
    // in $recaptcha variable
    $recaptcha = $_POST['g-recaptcha-response'];

    // Put secret key here, which we get
    // from google console
    $secret_key = '6Ld0pWsqAAAAAMC30fwESAJPLkKDLIpxELWurIxK';

    // Hitting request to the URL, Google will
    // respond with success or error scenario
    $url = 'https://www.google.com/recaptcha/api/siteverify?secret='
          . $secret_key . '&response=' . $recaptcha;

    // Making request to verify captcha
    $response = file_get_contents($url);

    // Response return by google is in
    // JSON format, so we have to parse
    // that json
    $response = json_decode($response);
	
	// Checking, if response is true or not
    if ($response->success == true) {

  $ins = "INSERT INTO `enquiry`(`name`, `email`, `phone`, `query`, specialty, city, state, enquiry_date) VALUES ('$name', '$email', '$phone', '$course', '$specialty', '$city', '$state', '$date')";
  $qur = $conn->prepare($ins);
  $qur->execute();


  if ($qur) {
    $message = '<html>
            <head>

                <title>Enquiry</title>

                </head>

      <table width="80%" border="0"  bordercolor="red" align="center" cellpadding="2" cellspacing="2" bgcolor="#EEEEEE" >

        <tr valign="top" class="text"> 

        <td valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:10pt; font-weight:bold; color:#000000; padding-left:30px;  border:1px solid #999999;">Name:</td>

            <td style="width:50%; padding-left:20px;  border:1px solid #999999;"">' . $name . '</td>

            </tr>

        <tr valign="top" class="text"> 

            <td valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:10pt; font-weight:bold; color:#000000; padding-left:30px;  border:1px solid #999999;">Phone:</td>

            <td style="width:50%; padding-left:20px;  border:1px solid #999999;"">' . $phone . '</td>

            </tr>

        <tr valign="top" class="text"> 

            <td valign="middle" style="font-family:Arial, Helvetica, sans-serif; font-size:10pt; font-weight:bold; color:#000000; padding-left:30px;  border:1px solid #999999;">Email:</td>

            <td style="width:50%; padding-left:20px;  border:1px solid #999999;"">' . $email . '</td>

            </tr>

          <tr valign="top" class="text"> 
            <td style="width:50%; padding-left:20px;  border:1px solid #999999;"">
            <b>Specialty</b><br>
            I am Interested in attending <u>' . $course . '</u>scheduled on ' . $date . '
            City ' . $city . ' State ' . $state . ' </td>
          </tr>
  </table>
  </body>
  </html>';

    $to = "Shikha.Rudraraju@immast.org,Sandhya.Mourya@immast.org,Surendra.Kamath@immast.org,NehaMaity.immast@immast.org";

    $subject = "Query From : " . $name;

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=iso-8859-1" . "\r\n";
    $headers .= 'From: immast.org' . "\r\n";

    mail($to, $subject, $message, $headers);

    mail($email, $subject, $message, "From : immast.org");

    header("location:thankyou.php");
  } else {
    header('location:enquiry-form.php');
  }
	} else {
    header('location:enquiry-form.php');
  }
}
