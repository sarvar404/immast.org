<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objContent = new tblOp('pagecontents');
$objLinks    = new links('links');
$objSpeciality = new tblOp('specialityMaster');
$splCoeArray = $objSpeciality->getFields("*", "status='1'", "priority", '');
$id = $_GET['linkid'];
$queryId = "SELECT * FROM links WHERE short_url='$id' AND link_status='1'";
$rec = mysqli_query($objLinks->connect(), $queryId);
$count = mysqli_num_rows($rec);
if ($count == 0) {
  header("location:" . SITE_ROOT . "404.php");
}
$fetch = mysqli_fetch_array($rec);
$linkid  =  $fetch['link_id'];
$getLink =  $objLinks->getRow("link_id=" . $linkid);
$pgContent = $objContent->getRow("link_id='$linkid'");
$fetchParent = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url", "link_parent_id='166' AND link_status='1'", "link_priority", "");

?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php include('include/header_css.php'); ?>
  <title><?php echo $getLink['link_text'] ?> - IMMAST</title>
  <?php if ($_SERVER["REQUEST_URI"] == '/history-immast') { ?>
    <style>
      .col-sm-9 p img {
        width: 100% !important;
        height: auto !important;
      }
    </style>
  <?php } ?>
  <?php if ($_SERVER["REQUEST_URI"] == '/our-team') { ?>
    <style>
      .query-btn {
        position: fixed;
        font-weight: bold;
        font-size: 20px;
        right: -200px !important;
        top: 65vh;
        padding: 11px 22px;
        color: white;
        background-color: #ff7b00;
        transform-origin: 0 0;
        transform: rotate(-90deg);
        box-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.438);
        border-radius: 10px 10px 0px 0px;
        border: none !important;
      }

      .query-btn:hover {
        background-color: #3f63b2;
        color: white;
      }
    </style>
  <?php } ?>
</head>

<body>
  
  <?php include('include/header.php'); ?>

  <!-- Inner Banner -->
  <div class="container-fluid inner-banner">
    <?php
    // echo $_SERVER["REQUEST_URI"];
    if ($_SERVER["REQUEST_URI"] == '/about-us') { ?>
      <img src="<?= SITE_ROOT ?>assets/images/about-banner.jpg" alt="">
    <?php } else { ?>
      <img src="<?= SITE_ROOT ?>assets/images/inner-banner.jpg" alt="">
    <?php } ?>


    <!-- breadcrumb -->
    <div class="container">
      <div class="page-title">
        <div class="title"><?php echo $getLink['link_text'] ?></div>
        <div class="breadcrumb-wrapper">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= SITE_ROOT ?>">Home</a></li>
            <!--<li class="breadcrumb-item"><a href="#">About</a></li>-->
            <li class="breadcrumb-item active" aria-current="page"><?php echo $getLink['link_text'] ?></li>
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
    <?php if ($_SERVER['REQUEST_URI'] != '/our-team') : ?>
      <div class="container">
      <?php endif; ?>
      <!--<div class="row">

       <?php /*?> <?php if($fetchParent['link_parent_id']=166){ ?>
          <div class="col-sm-3">
            <ul class="left-sub-menus">
			
              <li><a href="" title="" class="active">About Us</a></li>
              <?php
                foreach($fetchParent as $abp)
                {
              ?>
              <li><a href="<?php echo SITE_ROOT?><?=$abp['short_url']; ?>" title=""><?php echo $abp['link_text'] ?></a></li>
              <?php
                }
              ?>  
            
            </ul>
          </div>
          <?php } ?><?php */ ?>-->

      <div class="col-sm-10" style="width:100%;">
        <?php
        if ($pgContent['link_contents'] != '') {
          echo stripslashes($pgContent['link_contents']);
        } else {
        ?>
          Coming Soon.....!
        <?php
        }
        ?>
      </div>
      <?php if ($_SERVER['REQUEST_URI'] != '/our-team') : ?>
      </div>
    <?php endif; ?>
  </div>
  </div>

  <!-- content area -->
  <!-- courses -->
  <!-- calendar -->
  <?php include('include/footer.php'); ?>
</body>

</html>


<!--  -->