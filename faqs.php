<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objContent = new tblOp('pagecontents');

$objFaq = new tblOp('faq');

$faqArray = $objFaq->getFields("*","status='1'","priority",'');


?><!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php include('include/header_css.php'); ?>
    <title>FAQs - IMMAST</title>
  </head>
  <body>
     <?php include('include/header.php'); ?>

    <!-- Inner Banner -->
    <div class="container-fluid inner-banner">
      <img src="<?= SITE_ROOT?>assets/images/inner-banner.jpg" alt="">

      <!-- breadcrumb -->
      <div class="container">
        <div class="page-title">
          <div class="title">FAQs</div>
          <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">FAQs</li>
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

            

            <!--<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>

            <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>-->

            <br>

          <div class="accordion" id="accordionExample">
		  <?php
		  $i=1;
					foreach($faqArray as $key => $val)
					{
						$faqCollapseId = 'faqCollapse' . (int) $val['faq_id'];
						$faqHeadingId = 'faqHeading' . (int) $val['faq_id'];
						$isFirstFaq = ($i === 1);
						$faqQuestion = trim($val['faq_question']);
						$faqQuestion = preg_replace('/\?\.\s*$/u', '?', $faqQuestion);
						if ($faqQuestion !== '' && !preg_match('/[?.!]$/u', $faqQuestion)) {
							$faqQuestion .= '.';
						}
					?>
            <div class="accordion-item">
              <h2 class="accordion-header" id="<?= $faqHeadingId ?>">
                <button class="accordion-button<?= $isFirstFaq ? '' : ' collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $faqCollapseId ?>" aria-expanded="<?= $isFirstFaq ? 'true' : 'false' ?>" aria-controls="<?= $faqCollapseId ?>">
                  <?= $i ?>. <?=$faqQuestion?>
                </button>
              </h2>
              <div id="<?= $faqCollapseId ?>" class="accordion-collapse collapse<?= $isFirstFaq ? ' show' : '' ?>" aria-labelledby="<?= $faqHeadingId ?>" data-bs-parent="#accordionExample">
                <div class="accordion-body">
				<?=$val['faq_answer']?>               

                </div>
              </div>
            </div>
			<?php
						$i++;
					}
			?>
            
          </div>
          </div>
        </div>
      </div>
    </div>
    <!-- content area -->
<!-- courses -->
<!-- calendar -->
<!-- testimonials -->
<?php include('include/footer.php'); ?>
  </body>
</html>
