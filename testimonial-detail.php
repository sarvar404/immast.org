<?php 
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objTestimonials= new tblOp('success_stories');
$nid = $_GET['test_id'];

$news_det = $objTestimonials->getRow("short_url='$nid'");

$Count = $objTestimonials->count("short_url='$nid'");

if($Count==0)
{
header("location:".SITE_ROOT."404.php");
}
?><!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

   <?php include('include/header_css.php'); ?>
    <title><?=$news_det['case_title']?> - IMMAST</title>
  </head>
  <body>
     <?php include('include/header.php'); ?>

    <!-- Inner Banner -->
    <div class="container-fluid inner-banner">
      <img src="<?= SITE_ROOT?>assets/images/inner-banner.jpg" alt="">

      <!-- breadcrumb -->
      <div class="container">
        <div class="page-title">
          <div class="title"><?=$news_det['case_title']?></div>
          <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_ROOT?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_ROOT?>testimonials.php">Testimonials</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?=$news_det['case_title']?></li>
              </ol>
          </div>
        </div>
        
        <!-- logo -->
        <a class="navbar-brand" href="<?= SITE_ROOT?>" title="IMMATS" style="position:absolute; top: 45%; margin-left: 180px; z-index:1;"><img src="<?= SITE_ROOT?>assets/images/immast-logo.png" alt="IMMAST" style="width:450px;" class="d-none d-sm-block"></a>
      </div>

     

      <div class="gradient-overlay-bottom">
      </div>

    </div>

    <!-- content area -->
    <div class="container-fluid inner-content">
      <div class="container">
        <div class="row">
          <div class="col-sm-12">

            <h1 class="testimonial-title"><?=$news_det['case_title']?></h1>         
              <?=stripslashes($news_det['video_script'] ?? '')?>
              <?=stripslashes($news_det['case_story'])?>


           </div>

          </div>

        </div>
      </div>
    </div>
    <!-- content area -->

<?php include('include/footer.php'); ?>
  </body>
</html>
