<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objContent = new tblOp('pagecontents');

$objLink = new tblOp('links');

$AboutArray = $objContent->getFields("link_id,link_contents","link_id='166'","");

$LinkArray = $objLink->getFields("*","link_id='166'","");


?><!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('include/header_css.php'); ?>
    <title>Thank You - IMMAST</title>
  </head>
  <body>
      <?php include('include/header.php'); ?>

    <!-- Inner Banner -->
    <div class="container-fluid inner-banner">
      <img src="<?= SITE_ROOT?>assets/images/inner-banner.jpg" alt="">

      <!-- breadcrumb -->
      <div class="container">
        <div class="page-title">
          <div class="title">Thank You</div>
          <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_ROOT?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Thank you</li>
              </ol>
          </div>
        </div>
        
        <!-- logo -->
        <a class="navbar-brand" href="index.php" title="IMMAST" style="position:absolute; top: 45%; margin-left: 180px; z-index:1;"><img src="<?= SITE_ROOT?>assets/images/immast-logo.png" alt="IMMAST" style="width:450px;" class="d-none d-sm-block"></a>
      </div>

     

      <div class="gradient-overlay-bottom">
      </div>

    </div>

    <!-- content area -->
    <div class="container-fluid inner-content">
      <div class="container">
        <div class="row">
          <div class="col-sm-3">
            <ul class="left-sub-menus">
              <li><a href="<?= SITE_ROOT ?>about-us" title="About IMMAST">About Us</a></li>
              <li><a href="<?= SITE_ROOT ?>history-immast" title="History">History</a></li>
              <li><a href="<?= SITE_ROOT ?>vision-quality" title="Vision and Quality Policy">Vision/Quality Policy</a></li>
              <li><a href="<?= SITE_ROOT ?>our-team" title="Our Team">Our Team</a></li>
              <li><a href="<?= SITE_ROOT ?>our-faculty" title="Our Faculty">Our Faculty</a></li>
              <li><a href="<?= SITE_ROOT ?>accreditations-affiliations" title="Accreditations and Affiliations">Accreditations & Affiliations</a></li>
              <li><a href="<?= SITE_ROOT ?>registrations-and-cancellations-policy" title="Policies">Policies</a></li>
              <li><a href="<?= SITE_ROOT ?>testimonials.php" title="What they say about us">What they say about us</a></li>
            </ul>
          </div>

          <div class="col-sm-9">
              <br><br>
            <h2 style="text-align:center;">Thank you! Your email has been sent!</h2>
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


