<?php 
include('include/jgh_header.php');

$objContent = new tblOp('pagecontents');
$objLinks    = new links('links');

$id = 'testimonials';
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

 $year = date('Y');
 define("COUNTNEWS", 100);
$objNews    	= new tblOp("success_stories");
$pgNo			= 	$_GET["pgNo"] 	? $_GET["pgNo"] : 1;
$from			= 	$pgNo * COUNTNEWS - COUNTNEWS;

$urlPgNo		= " <li class='page-item'><a class='page-item' href=".SITE_ROOT."testimonials/{pgNo}>{pgTxt}</a></li>";
$fields 		= 	"*";

$where  		= 	"status = '1' OR  video_file_type='C' OR video_file_type='F' OR video_file_type!='S' ";
$fetchArray	=	$objNews->getLimit($from, COUNTNEWS,$where,"priority ",$fields ); 
$totalPages	= 	$objNews->count($where);
$totalPages	= 	ceil($totalPages/COUNTNEWS);

?><!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('include/header_css.php'); ?>
    <title>Testimonials - IMMAST</title>
  </head>
  <body>
     <?php include('include/header.php'); ?>

    <!-- Inner Banner -->
    <div class="container-fluid inner-banner">
      <img src="<?= SITE_ROOT?>assets/images/inner-banner.jpg" alt="">

      <!-- breadcrumb -->
      <div class="container">
        <div class="page-title">
          <div class="title">Testimonials</div>
          <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_ROOT?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Testimonials</li>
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
				 if($fetchArray){			
					 foreach($fetchArray as $key => $val):
						if($val['thumb_image'])
						{
							$img = SITE_ROOT."uploaded_files/successStory/thumb/".$val['thumb_image'];
						}
					else
					{
						$img = SITE_ROOT."images/testi.jpg";
					}
					$title = $val['case_title'];
					$name = $val['patient_name'];
					if($val['video_file_type']=='C')
					{
						$url = SITE_ROOT."testimonial-details/".$val['short_url'];
						$target = "_self";
					}
					else
					{
						$url = SITE_ROOT."uploaded_files/successStory/".$val['video_file'];
						$target = "_blank";
					}
					
					if($val['video_file_type']=='C' || $val['video_file_type']=='F')
					{
				 ?> 				 
				  <div class="col-md-4" style="margin-bottom:20px; position: relative; display:inline-block; width:32%;">
              <div class="col-md-12">
                <div class="card">
                  <div class="card-body m-3">
                    <div class="row">
                      <div class="col-lg-4 d-flex justify-content-center align-items-center mb-4 mb-lg-0"
                      >
                        <img src="<?php echo $img ; ?>"
                          class="rounded-circle img-fluid shadow-1"
                          alt="woman avatar"
                          width="200"
                          height="200"
                        />
                      </div>
                      <div class="col-lg-8">
                        <p class="text-muted fw-light mb-4">
                         <?php echo substr($val['short_description'],0,500);?> 
                        </p>
                        <p class="fw-bold lead mb-2"><strong><?=$title?></strong></p>
                        <a href="<?=SITE_ROOT?>testimonial-details/<?=$val['short_url']?>" title="" class="testimonial-link">Read More</a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
                
               <?php
						}
					endforeach;
						 }
					?>
           

            <div class="text-center">
              <nav aria-label="...">
			  <?= ($totalPages > '1') ? $fetchArray->getPageLinkCs($pgNo, $totalPages, $urlPgNo, COUNTNEWS, '') : "" ?>  
               
              </nav>
            </div>



           </div>

          </div>

        </div>
      </div>
    </div>
    <!-- content area -->



<?php include('include/footer.php'); ?>
  </body>
</html>