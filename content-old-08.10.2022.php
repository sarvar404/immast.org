<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objContent = new tblOp('pagecontents');
$objLinks    = new links('links');
$objSpeciality= new tblOp('specialityMaster');
$splCoeArray = $objSpeciality->getFields("*","status='1'","priority",'');
$id = $_GET['linkid'];
$queryId = "SELECT * FROM links WHERE short_url='$id' AND link_status='1'";
$rec = mysqli_query($objLinks->connect(), $queryId);
$count = mysqli_num_rows($rec);
if($count==0)
{
header("location:".SITE_ROOT."404.php");
}
$fetch = mysqli_fetch_array($rec);
$linkid	=	$fetch['link_id'];
$getLink =	$objLinks->getRow("link_id=".$linkid);
$pgContent = $objContent->getRow("link_id='$linkid'");

?><!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('include/header_css.php'); ?>
    <title><?php echo $getLink['link_text']?> - IMMAST</title>
  </head>
  <body>
      <?php include('include/header.php'); ?>

    <!-- Inner Banner -->
    <div class="container-fluid inner-banner">
      <img src="<?= SITE_ROOT?>assets/images/inner-banner.jpg" alt="">

      <!-- breadcrumb -->
      <div class="container">
        <div class="page-title">
          <div class="title"><?php echo $getLink['link_text']?></div>
          <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_ROOT?>">Home</a></li>
                <!--<li class="breadcrumb-item"><a href="#">About</a></li>-->
                <li class="breadcrumb-item active" aria-current="page"><?php echo $getLink['link_text']?></li>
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
        
          <div class="col-sm-12">
           <?php	  
  if($pgContent['link_contents']!='')
  {			
  echo stripslashes($pgContent['link_contents']);		
  } 
  else 
  {		
  ?>		
  Coming Soon.....!		
  <?php		
  }		
  ?>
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