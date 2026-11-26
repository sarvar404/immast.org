<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objLinks    = new links('links');
$objContent		= new tblOp('pagecontents');
$objTestimonials= new tblOp('success_stories');
$objSpeciality= new tblOp('specialityMaster');
$objNews= new tblOp('news');
$objPress = new tblOp('pressRelease');
$objDoctor= new tblOp('doctors');
$objProduct= new tblOp('products');
$objLogo = new tblOp('bannerManagement');
$obBanner = new tblOp('media_gallery');
$obSocial = new tblOp('greetings');

$fetchProduct = $objProduct->getFields("*","status='1' ","id desc",3);

$fetchFooter = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url","link_parent_id='1' AND link_status='1'","link_priority",57);

$AboutArray = $objContent->getFields("link_id,link_contents","link_id='166'","");



$testimonialArray = $objTestimonials->getAll("status ='1' and video_file_type='C'","success_story_id DESC limit 2");

$videoTestimonialArray = $objTestimonials->getAll("status ='1' and video_file_type='S'","success_story_id DESC limit 2");


/*******************************CODE START FOR PAGE CONTENT*********************************/

$id = $_GET['linkid'];



$queryId = "SELECT * FROM links WHERE short_url='$id' AND link_status='1'";

$rec = mysqli_query($objLinks->connect(), $queryId);

$fetch = mysqli_fetch_array($rec);

$linkid	=	$fetch['link_id'];

$getLink =	$objLinks->getRow("link_id=".$linkid);

$pgContent = $objContent->getRow("link_id='$linkid'"); 


// Logo Code start here
$loho_array = $objLogo->getRow("status='1'");
//$banner_array = $obBanner->getRow("status='1'");
$banner_array = $obBanner->getFields("media_title,banner_image","media_status='1'","priority",9);
//$logo_array = $loho_array->getFields("banner_image,fav_icon","status='1'","priority",9);


?><!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>CS Diagnostics</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="">
   <?php include('include/header_css.php'); ?>

</head>

<body>

   
   <?php include('include/header.php'); ?>

    <!-- Slider main container Start -->
    <div class="section section-fluid bg-white">
        <div class="container-fluid">
            <div class="home3-slider swiper-container">
                <div class="swiper-wrapper">
				 <?php
			    $bcls='active';
				  foreach($banner_array as $bIm):
				  $image = SITE_ROOT."uploaded_files/banners/".$bIm['banner_image'];
				  ?>
                    <div class="home3-slide-item swiper-slide" data-swiper-autoplay="5000" data-bg-image="<?php echo $image; ?>">
                        <div class="container">
                            <div class="home3-slide-content">
                                <h2 class="title"><?php echo $bIm['media_title'];?></h2>
                                <div class="link"><a href="shop.html" class="btn btn-black btn-hover-primary">view all products</a></div>
                            </div>
                        </div>
                    </div>
			      <?php
					endforeach;
					?>	
                   
                </div>
                <div class="home3-slider-prev swiper-button-prev"><i class="ti-angle-left"></i></div>
                <div class="home3-slider-next swiper-button-next"><i class="ti-angle-right"></i></div>
            </div>
        </div>
    </div>
    <!-- Slider main container End -->

    

    <!-- Product Section Start -->
    <div class="section section-padding">
        <div class="container">

            <div class="row">

                <!-- Section Title Start -->
                <div class="col">
                    <div class="section-title2 text-center">
                        <h2 class="title">Our Latest Products</h2>
                        
                    </div>
                </div>
                <!-- Section Title End -->

               

            </div>
            <div class="prodyct-tab-content1">
                <div class="tab-pane fade show active" id="tab-gift-ideas">
                    <!-- Products Start -->
                    <div class="products row row-cols-md-3 row-cols-sm-2 row-cols-1">

                        <?php

						
							foreach($fetchProduct as $spA){			
							
						?>
                <div class="col">
                    <div class="product">
                                <div class="product-thumb">
                                    <a href="<?=SITE_ROOT?>product-detail/<?=$spA['short_url']?>" class="image">
                                        <img src="<?php echo SITE_ROOT?>uploaded_files/product/<?php echo $spA['image1']?>" alt="Product Image">
                                    </a>
                                    
                                </div>

                                <div class="product-info">
                                    <h6 class="title"><a href="<?=SITE_ROOT?>product-detail/<?=$spA['short_url']?>"><?=$spA['name']?></a></h6>
                                    
                                    <div class="product-buttons">
                                        <a href="<?=SITE_ROOT?>product-detail/<?=$spA['short_url']?>"><?=$spA['name']?></a>
                                    </div>
                                </div>
                            </div>
                </div>
<?php
							}
?>
                       

                        

                    </div>
                    <!-- Products End -->
                </div>
                
                
            </div>

            <div class="text-center learts-mt-70">
                <a href="products.html" class="btn btn-dark btn-outline-hover-dark"><i class="ti-plus"></i> View All Products</a>
            </div>

        </div>
    </div>
    <!-- Product Section End -->

    <!-- Video Banner Section Start -->
    <div class="section">
        <div class="container">
            <div class="video-banner2" data-bg-image="assets/images/banner/video/video-banner-2.webp">
                <div class="content">
                    <a href="https://www.youtube.com/watch?v=1jSsy7DtYgc" class="video-popup">
                        <img src="<?= SITE_ROOT?>assets/images/icons/button-play-light.webp" alt="">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Video Banner Section End -->


    <!-- About Section Start -->
    <div class="section section-padding pb-0">
        <div class="container">
            <div class="row learts-mb-n30">

                <div class="col-md-6 col-12 align-self-center learts-mb-30">
                    <div class="about-us3">
                        <span class="sub-title">CS Diagnostics India</span>
                        <h2 class="title">World Class Quality <br> Medical Kits Provider in India</h2>
                        <div class="desc">
                            <p>It’s all about the joy when finally you have done something beautiful on your own and observe it with quite a great deal of proud & successful feeling.</p>
                        </div>
                        <a href="about.html" class="link">Learn more</a>
                    </div>
                </div>
                <div class="col-md-6 col-12 text-center learts-mb-30">
                    <img src="<?= SITE_ROOT?>assets/images/about/about-5.webp" alt="">
                </div>

            </div>
        </div>

    </div>
    <!-- About Section End -->


    <!-- Testimonial Section Start -->
    <div class="section section-padding" style="background-color: #f1f1f1; margin-top: 100px;">
        <div class="container">

            <div class="section-title2 row justify-content-between align-items-center">
                <div class="col-md-auto col-12">
                    <!-- Section Title Start -->
                    <h2 class="title title-icon-right">Client Testimonials</h2>
                    <!-- Section Title End -->
                </div>
                <div class="col-md-auto col-12 mt-4 mt-md-0">
                    <a href="testimonial.php" class="btn btn-light btn-hover-black">view all</a>
                </div>
            </div>

            <div class="testimonial-carousel">
			 <?php 
					   foreach($testimonialArray as $tA) 
					   { 
					   ?>
					     <div class="col">
                    <div class="testimonial">
                        <p><?php echo substr($tA['short_description'],0,100);?>.</p>
                        <div class="author">
                            <img src="<?= SITE_ROOT?>assets/images/testimonial/testimonial-1.webp" alt="">
                            <div class="content">
                                <h6 class="name"><?php echo ucfirst($tA['patient_name']);?></h6>
                                <span class="title">Actor</span>
                            </div>
                        </div>
                    </div>
                </div>
						
					   
							
					 <?php } ?>
				
            </div>

        </div>
    </div>
    <!-- Testimonial Section End -->

  
   <?php include('include/jgh_footer.php'); ?>