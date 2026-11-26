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
$rec = mysqli_query($queryId);
$count = mysqli_num_rows($rec);
if($count==0)
{
header("location:".SITE_ROOT."404.php");
}
$fetch = mysqli_fetch_array($rec);
$linkid	=	$fetch['link_id'];
$getLink =	$objLinks->getRow("link_id=".$linkid);
$pgContent = $objContent->getRow("link_id='$linkid'");

?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <!-- Meta Tags -->
    <meta name="description" content="404 Error Page">
    <meta name="keywords" content="404 Error Page">
  
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="<?php echo SITE_ROOT; ?>css/style.css">
    <!-- font awesome icons-->
    <script src="https://use.fontawesome.com/c33dc25a66.js"></script>
    <title>404 Error Page</title>
  </head>
  <body>
  	<!-- header -->
  	<div class="header container-fluid">
  		<!-- top header -->
  		

  		<!-- nav -->
  		
			    <?php include('include/nav.php'); ?>
  	</div>

  	<!-- News Ticker -->
  	<!-- <div class="container-fluid news-ticker">
  		<div class="container">
		    <div class="row">
		        <div class="col-md-12">
		            <div class="d-flex justify-content-between align-items-center breaking-news">
		                <div class="news"><span class="d-flex align-items-center">&nbsp;Latest News</span></div>
		                <marquee class="news-scroll" behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();"> <a href="#">Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. </a> <span class="dot"></span> <a href="#">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut </a> <span class="dot"></span> <a href="#">Duis aute irure dolor in reprehenderit in voluptate velit esse </a> </marquee>
		            </div>
		        </div>
		    </div>
			</div>
  	</div> -->

  	

  	<!-- content area -->
  	<div class="container-fluid content-area">
  		<div class="container">
  			<div class="row">

  			<div class="col-md-12 content text-center">
      		<img src="images/404-error-page.png" style="float:none;">
      		<div class="clear"></div>
      		<div class="text-center mt-5 mb-2">
	    		<a href="https://preferableprojects.in/snh/" title="" class="viewall-btn" style="backgound:#1C4283;">Go back to Home Page</a>
	    	</div>
  			</div>
  			</div>
  		</div>
  	</div>

  	 <?php include('include/jgh_footer.php'); ?>

