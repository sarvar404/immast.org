<?php 
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");

$objSpeciality= new tblOp('specialityMaster');
$splCoeArraynew = $objSpeciality->getFields("*","status='1'","priority","");

$objLinks    = new links('links');
$fetchParent = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url","link_parent_id='166' AND link_status='1'","link_priority","");

$fetchSerParent = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url","link_parent_id='191' AND link_status='1'","link_priority","");

$resParent = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url","link_parent_id='275' AND link_status='1'","link_priority","");

//print_r($fetchParent);
?><!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="<?php echo SITE_ROOT; ?>css/style.css">
    <!-- font awesome icons-->
    <script src="https://use.fontawesome.com/c33dc25a66.js"></script>
    <title>Sitemap</title>
    <style>
        ul.sitemap{margin:0; padding:0;}
        ul.sitemap li{ list-style:none; display:block; margin-left:20px;}
        ul.sitemap li a{color:#000; text-decoration:none;}
    </style>
  </head>
  <body>
  	<!-- header -->
  	<div class="header container-fluid">
  		<!-- top header -->
  		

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

  	<!-- banner wrapper -->
  	<div class="container-fluid inner-banner" style="background: url(images/snh-contactus.jpg) no-repeat center center; background-size: cover;">
  		<div class="container">
  			<h1>Sitemap</h1>
  			<nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
				  <ol class="breadcrumb">
				    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
				    <li class="breadcrumb-item active" aria-current="page">Sitemap</li>
				  </ol>
				</nav>
				
				<?php include('include/links.php'); ?>
  			
  		</div>
  	</div>

  	<!-- content area -->
  	<div class="container-fluid content-area">
  		<div class="container">
  			<div class="row">
  
    <div class="col-sm-12" id="parent">
    	<div class="row">

    	<div class="col-sm-6">
    	    <h2>Sitemap</h2>
    	<ul class="sitemap">
    	     <li><a href="https://www.preferableprojects.in/snh/" title="">Home</a></li>
    	     <li>
            <a  href="#" id="dropdown07"></a>About Us</a>
            
            <ul>
			<?php
			foreach($fetchParent as $abp)
			{
			?>
              <li><a href="<?php echo SITE_ROOT?><?php echo $abp['link_url'] ?>?linkid=<?php echo $abp['short_url'] ?>"><?php echo $abp['link_text'] ?></a></li>
			  <?php
			}
			  ?>
             
              
            </ul>
            
          </li>
           <li >
		            <a href="specialities" >Services & Facilities</a>
		            <ul>
		             
		            <?php
					foreach($fetchSerParent as $abp)
					{
					?>
		              <li><a href="<?php echo SITE_ROOT?><?php echo $abp['link_url'] ?>?linkid=<?php echo $abp['short_url'] ?>"><?php echo $abp['link_text'] ?></a></li>
					  <?php
					}
					  ?>
		            </ul>
		          </li>
		          <li >
		            <a href="#" >Our Specialities</a>
		            <ul>
		             
		            <?php
					foreach($splCoeArraynew as $row)
					{
					?>
		              <li><a href="<?php echo SITE_ROOT?>speciality-detail/<?php echo $row['short_url'] ?>"><?php echo $row['speciality']; ?></a></li>
					  <?php
					}
					  ?>
		            </ul>
		          </li>
    	    <li><a href="#" title="">Media</a>
    	        <ul>
    	            <li><a href="photo-gallery" title="">Photo Gallery</a></li>
    	            <li><a href="video-gallery" title="">Video Gallery</a></li>
    	            <li><a href="news-events-listing" title="">News & Event</a></li>
    	        </ul>
    	    </li>
    	    <li><a href="#" title="">Academics</a>
    	        <ul>
    	            <li><a href="laparoscopictraining" title="">Laproscopic Training Center</a></li>
    	            <li><a href="techmahindra" title="">Tech Mahindra</a></li>
    	            <li><a href="skillindia" title="">Skill India</a></li>
    	        </ul>
    	    </li>
    	    <li><a href="career" title="">Career</a></li>
    	    <li><a href="contact-us" title="">Contact Us</a></li>
    	   
    	</ul>
    	</div>
    </div>
    </div>
  </div>

  
  		</div>
  	</div>

 <?php include('include/jgh_footer.php'); ?>
