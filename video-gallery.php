<?php 
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
 define("COUNTNEWS", 8);
$objVdo    	= new tblOp("video");
$pgNo			= 	$_GET["pgNo"] 	? $_GET["pgNo"] : 1;
$from			= 	$pgNo * COUNTNEWS - COUNTNEWS;

$urlPgNo		= "<a class='page-link' href=".SITE_ROOT."video/listing/{pgNo}>{pgTxt}</a>";
$fields 		= 	"*";

$where  		= 	"status = '1'";
$fetchArray	=	$objVdo->getLimit($from, COUNTNEWS,$where,"priority ",$fields ); 
$totalPages	= 	$objVdo->count($where);
$totalPages	= 	ceil($totalPages/COUNTNEWS);
?><!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="<?php echo SITE_ROOT; ?>css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_ROOT; ?>css/jquery.fancybox.min.css" />
    <!-- animation -->
    <link rel="stylesheet" href="<?php echo SITE_ROOT; ?>css/animate.css">

    <!-- font awesome icons-->
    <script src="https://use.fontawesome.com/c33dc25a66.js"></script>
    <title>Videos</title>

    <style type="text/css">
        .thumbnail{ text-align: center; margin-bottom: 25px; overflow: hidden;}
         .thumbnail .caption{width: 100%; text-align: center; color: #073580;  font-weight: 600; display: block; padding: 10px 0; transition: all ease-in-out 0.2s; font-size: 16px;}
         .thumbnail:hover .caption{ color: #000; }
   
            .section-title h2 span::before{display: none;}
            .section-title h2 span{padding-right: 0;}
            .section-title h2{font-size: 25px;}

            .gallery ul.list{ margin: 0; padding: 0; position: static !important;}
            .gallery ul.list li{list-style: none; width: 30%; display: inline-block; border: 2px solid #01c100;}
            .gallery ul.list li img{width: 100%; /* width of container */
            height: 280px; /* height of container */
            object-fit: cover;object-position: 100% 0;}
     </style>
  </head>
  <body>
  	<!-- header -->
  	<div class="header container-fluid animated bounceInDown">
  		 <?php include('include/nav.php'); ?>
	</div>

  	

  	<!-- banner wrapper -->
  	<div class="container-fluid inner-banner" style="background: url(<?php echo SITE_ROOT; ?>images/snh-videogallery.jpg) no-repeat center center; background-size: cover;">
  		<div class="container">
  			<h1>Videos</h1>
  			<nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
				  <ol class="breadcrumb">
				    <li class="breadcrumb-item"><a href="<?php echo SITE_ROOT; ?>">Home</a></li>
				    <li class="breadcrumb-item"><a href="" onclick="window.history.go(-1); return false;">Go Back</a></li>
				    <li class="breadcrumb-item active" aria-current="page">Videos</li>
				  </ol>
				</nav>
				
				<?php include('include/links.php'); ?>
  			
  		</div>
  	</div>

  	<!-- content area -->
  	<div class="container-fluid content-area">
  		<div class="container">
  			<div class="row">
  			<!-- <div class="col-md-3">
  				<div class="list-group speciality-wrapper">
					  <a href="#" class="list-group-item list-group-item-action active" aria-current="true">
					    Plastic Surgery
					  <small class="float-end">&raquo;</small></a>
					  <a href="speciality-detail.html" class="list-group-item list-group-item-action">anaesthesia <small class="float-end">&raquo;</small></a>
					  <a href="speciality-detail.html" class="list-group-item list-group-item-action">ent <small class="float-end">&raquo;</small></a>
					  <a href="speciality-detail.html" class="list-group-item list-group-item-action">gastro surgeon <small class="float-end">&raquo;</small></a>
					  <a href="speciality-detail.html" class="list-group-item list-group-item-action">anaesthesia <small class="float-end">&raquo;</small></a>
					  <a href="speciality-detail.html" class="list-group-item list-group-item-action">ent <small class="float-end">&raquo;</small></a>
					  <a href="speciality-detail.html" class="list-group-item list-group-item-action">gastro surgeon <small class="float-end">&raquo;</small></a>
					</div>
  			</div> -->

  			<div class="col-md-12 specialities">
  				<div class="row">
				
				<?php
				 if($fetchArray){			
					 foreach($fetchArray as $key => $val):
					 $script = $val['video_upload'];
				?>
					  <div class="col-md-3">
	            <div class="thumbnail">
	                <a data-fancybox="video-gallery" href="https://youtu.be/<?=$script?>&amp;autoplay=1" title="<?php echo $val['short_description']; ?>"><img src="https://i3.ytimg.com/vi/<?=$script?>/hqdefault.jpg" alt="<?php echo $val['title']; ?>">
	                </a>
	                <div class="caption">
	                    <?php echo $val['title']; ?>                                       </div>
	                    <div style="padding: 5px 0;">
	                    <?php echo substr($val['short_description'],0,100); ?>                                       </div>
	            </div>
        		</div>
                
				<?php
				endforeach;
				 }else
				 {
					 ?>
					 <p>Video gallery not found.</p>
					 <?php
				 }
				?>
				
					</div>

					<!-- Pagintaion -->
					<nav aria-label="pagination" class="pagination-nav">
					  <!--<ul class="pagination justify-content-center">
					    <li class="page-item disabled">
					      <span class="page-link">Previous</span>
					    </li>
					    <li class="page-item"><a class="page-link" href="#">1</a></li>
					    <li class="page-item active" aria-current="page">
					      <span class="page-link">2</span>
					    </li>
					    <li class="page-item"><a class="page-link" href="#">3</a></li>
					    <li class="page-item">
					      <a class="page-link" href="#">Next</a>
					    </li>
					  </ul>-->
					  <?= ($totalPages > '1') ? $objVdo->getPageLinkCs($pgNo, $totalPages, $urlPgNo, COUNTNEWS, TBLOP_PAGE_STYLE_DEFAULT) : "" ?> 
					</nav>

  			</div>
  			</div>
  		</div>
  	</div>

<?php
  include('include/footer.php');
  ?>




    <!-- Optional JavaScript; choose one of the two! -->
    <script type="text/javascript" src="<?php echo SITE_ROOT; ?>js/jquery.min.js"></script>
    <script type="text/javascript" src="<?php echo SITE_ROOT; ?>js/multislider.js"></script>
    <script src="<?php echo SITE_ROOT; ?>js/jquery.fancybox.min.js"></script>

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

    <!-- team carousel -->
    <script type="text/javascript">
    	$('#mixedSlider').multislider({
			duration: 750,
			interval: 3000
			});
    
    /*back to top*/
    var btn = $('#button');
		$(window).scroll(function() {
		  if ($(window).scrollTop() > 300) {
		    btn.addClass('show');
		  } else {
		    btn.removeClass('show');
		  }
		});

		btn.on('click', function(e) {
		  e.preventDefault();
		  $('html, body').animate({scrollTop:0}, '300');
		});

		/*statistics*/
		 $('.counting').each(function() {
  var $this = $(this),
      countTo = $this.attr('data-count');
  
  $({ countNum: $this.text()}).animate({
    countNum: countTo
  },

  {

    duration: 3000,
    easing:'linear',
    step: function() {
      $this.text(Math.floor(this.countNum));
    },
    complete: function() {
      $this.text(this.countNum);
      //alert('finished');
    }

  });  
  

});

    </script>

   </body>
</html>