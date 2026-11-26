<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objContent = new tblOp('pagecontents');

$objLink = new tblOp('links');

$AboutArray = $objContent->getFields("link_id,link_contents","link_id='166'","");

$LinkArray = $objLink->getFields("*","link_id='166'","");
$objLinks    = new links('links');
$fetchParent = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url","link_parent_id='166' AND link_status='1'","link_priority","");

?><!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('include/header_css.php'); ?>
    <title>About - IMMAST</title>
  </head>
  <body>
      <?php include('include/header.php'); ?>

    <!-- Inner Banner -->
    <div class="container-fluid inner-banner">
      <img src="<?= SITE_ROOT?>assets/images/about-banner.jpg" alt="">

      <!-- breadcrumb -->
      <div class="container">
        <div class="page-title">
          <div class="title">About Us</div>
          <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_ROOT?>">Home</a></li>
                <!--<li class="breadcrumb-item"><a href="#">About</a></li>-->
                <li class="breadcrumb-item active" aria-current="page">About Us</li>
              </ol>
          </div>
        </div>
        
        <!-- logo -->
        <a class="navbar-brand" href="index.php" title="IMMATS" style="position:absolute; top: 45%; margin-left: 180px; z-index:1;"><img src="<?= SITE_ROOT?>assets/images/immast-logo.png" alt="IMMAST" style="width:450px;" class="d-none d-sm-block"></a>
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

          <div class="col-sm-9">
            <?php echo $AboutArray[0]['link_contents']; ?>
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