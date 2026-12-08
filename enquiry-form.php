<?php
include('include/config.php');
require_once __DIR__ . '/include/recaptcha.php';
if (session_id() === '') {
  session_start();
}
if (empty($_SESSION['enquiry_csrf_token'])) {
  $_SESSION['enquiry_csrf_token'] = bin2hex(random_bytes(32));
}
$enquiryError = isset($_SESSION['enquiry_error']) ? $_SESSION['enquiry_error'] : '';
unset($_SESSION['enquiry_error']);
$enquiryCaptchaSiteKey = immast_recaptcha_site_key();
$enquiryToday = (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objContent = new tblOp('pagecontents');

$objLink = new tblOp('links');

$AboutArray = $objContent->getFields("link_id,link_contents", "link_id='166'", "");

$LinkArray = $objLink->getFields("*", "link_id='166'", "");
$objLinks    = new links('links');
$fetchParent = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url", "link_parent_id='166' AND link_status='1'", "link_priority", "");

?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php include('include/header_css.php'); ?>
  <title>Enquiry - IMMAST</title>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<body>
  <?php include('include/header.php'); ?>

  <!-- Inner Banner -->
  <div class="container-fluid inner-banner">
    <img src="<?= SITE_ROOT ?>assets/images/inner-banner.jpg" alt="">

    <!-- breadcrumb -->
    <div class="container">
      <div class="page-title">
        <div class="title">Inquiry Form</div>
        <div class="breadcrumb-wrapper">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= SITE_ROOT ?>">Home</a></li>
            <!--<li class="breadcrumb-item"><a href="#">About</a></li>-->
            <li class="breadcrumb-item active" aria-current="page">Inquiry Form</li>
          </ol>
        </div>
      </div>

      <!-- logo -->
      <a class="navbar-brand" href="index.php" title="IMMATS" style="position:absolute; top: 45%; margin-left: 180px; z-index:1;"><img src="<?= SITE_ROOT ?>assets/images/immast-logo.png" alt="IMMAST" style="width:450px;" class="d-none d-sm-block"></a>
    </div>



    <div class="gradient-overlay-bottom">
    </div>

  </div>

  <!-- content area -->
  <div class="container-fluid inner-content">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <p>Let us know which particular training course are you interested in, and we will get back to you soon.</p>
          <style>
                            input, select{
                                border: none;
                                border-bottom: 1px solid black;
                            }
                            input:focus, select:focus{
                                /* border: none; */
                                outline: none;
                                border-bottom: 1px solid blue;
                            }
                            .ww-25{
                                width: 25% !important;
                            }
                            .ww-50{
                                width: 50% !important;
                            }
                        </style>
          <form id="inquiry_form" method="POST" class="contact-form" action="<?= htmlspecialchars(SITE_ROOT . 'enquiry-form-act.php', ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['enquiry_csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
          <?php if ($enquiryError !== '') { ?><div class="alert alert-danger" role="alert"><?= htmlspecialchars($enquiryError, ENT_QUOTES, 'UTF-8') ?></div><?php } ?>
          <div class="row">
                            <div class="col-sm-12 my-1">
                                <label for="enquiry-name">Full Name</label>
                                <input type="text" id="enquiry-name" class="ww-50 py-1" name="name" maxlength="15" pattern="\p{L}+(?: \p{L}+)*" title="Use letters and spaces only, up to 15 characters." autocomplete="name" required>
                            </div>
                            <div class="col-sm-12 my-1">
                                <label for="enquiry-email">Email ID</label>
                                <input type="email" id="enquiry-email" class="ww-50 py-1" name="email" maxlength="255" autocomplete="email" required>
                            </div>
                            <div class="col-sm-12 my-1">
                                <label for="enquiry-phone">Mobile Phone No</label>
                                <input type="tel" id="enquiry-phone" class="ww-50 py-1" name="phone" maxlength="10" pattern="[0-9]{10}" inputmode="numeric" autocomplete="tel-national" title="Enter exactly 10 digits." required>
                            </div>
                            <div class="col-sm-12 my-1">
                                <label for="enquiry-specialty">Specialty</label>
                                <select name="specialty" id="enquiry-specialty" class="ww-50 mx-3" required>
                                        <option value="" disabled selected>Select a specialty</option>
                                            <option value="Laparoscopic Gynaecology">Laparoscopic Gynaecology</option>
                                            <option value="Urology &amp; Endourology">Urology &amp; Endourology</option>
                                            <option value="Basic Surgical Courses">Basic Surgical Courses</option>
                                            <option value="Laprocscopic Colorectal Surgery">Laprocscopic Colorectal Surgery</option>
                                            <option value="Flexible GI Endoscopy">Flexible GI Endoscopy</option>
                                            <option value="Diabetology">Diabetology</option>
                                            <option value="Bariatric &amp; Metabolic Surgery">Bariatric &amp; Metabolic Surgery</option>
                                            <option value="General Practitioners">General Practitioners</option>
                                            <option value="Hepato-Pancreato-Biliary Surgery">Hepato-Pancreato-Biliary Surgery</option>
                                            <option value="Paediatric Surgery">Paediatric Surgery</option>
                                            <option value="Dermatology">Dermatology</option>
                                            <option value="OR Nursing Team">OR Nursing Team</option>
                                            <option value="Laparoscopic Surgery for Hernia">Laparoscopic Surgery for Hernia</option>
                                            <option value="Proctology"> Proctology</option>
                                            <option value="Ophthalmology">Ophthalmology</option>
                                            <option value="Dental Science">Dental Science</option>
                                            <option value="Essential Surgical Skills">Essential Surgical Skills</option>
                                            <option value="HERNIA">HERNIA</option>
                                            <option value="Flexible Endoscopy Courses">Flexible Endoscopy Courses</option>
                                            <option value="Ear, Nose and Throat">Ear, Nose and Throat</option>
                                            <option value="Orthopaedics">Orthopaedics</option>
                                            <option value="Laparoscopic General Surgery">Laparoscopic General Surgery</option>
                                            <option value="Neurosurgery">Neurosurgery</option>
                                            <option value="Cardiology">Cardiology</option>
                                            <option value="Bronchoscopy">Bronchoscopy</option>
                                            <option value="General Medicine">General Medicine</option>
                                    </select>
                            </div>
                            <div class="col-sm12 my-1">
                                <p style="font-family: Verdana;">
                                    I am Interested in attending 
                                    <input type="text" class="ww-25 py-1" name="course" maxlength="100" pattern="\p{L}+(?: \p{L}+)*" title="Use letters and spaces only." required>
                                    scheduled on 
                                    <input type="date" class="ww-25 mx-3 py-1" name="date" min="<?= htmlspecialchars($enquiryToday, ENT_QUOTES, 'UTF-8') ?>" required>
                                </p>
                            </div>
                            <div class="col-sm12 my-1">
                                <p style="font-family: Verdana;">
                                    City
                                    <input type="text" class="ww-25 py-1 mx-3" name="city" maxlength="60" pattern="\p{L}+(?: \p{L}+)*" title="Use letters and spaces only." required>
                                    State
                                    <input type="text" class="ww-25 mx-3 py-1" name="state" maxlength="60" pattern="\p{L}+(?: \p{L}+)*" title="Use letters and spaces only." required>
                                </p>
                            </div>
                        </div>
            <div class="my-3"><div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($enquiryCaptchaSiteKey, ENT_QUOTES, 'UTF-8') ?>"></div></div>
            <div class="column one" style="width: 125px;margin-right: 0;margin-top: 15px;">
              <input type="submit" value="Send" class="btn btn-warning" />
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
  <!-- content area -->
  <!-- courses -->
  <!-- calendar -->
  <?php include('include/footer.php'); ?>
</body>

</html>
