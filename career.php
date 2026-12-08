<?php 
include('include/config.php');
require_once __DIR__ . '/include/recaptcha.php';
if (session_id() === '') {
  session_start();
}
$careerCaptchaSiteKey = immast_recaptcha_site_key();
$careerFormError = isset($_SESSION['career_form_error']) ? $_SESSION['career_form_error'] : '';
unset($_SESSION['career_form_error']);
if (empty($_SESSION['career_form_csrf_token'])) {
  $_SESSION['career_form_csrf_token'] = bin2hex(random_bytes(32));
}
$careerCsrfToken = $_SESSION['career_form_csrf_token'];
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
define("COUNT2", 8);

$jid = isset($_REQUEST['jc_id']) ? (int)$_REQUEST['jc_id'] : 0;
$linkid = isset($_REQUEST['linkid']) ? (int)$_REQUEST['linkid'] : 10;
$id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : "";
$pgNo = isset($_GET["pgNo"]) ? (int)$_GET["pgNo"] : 1;
$from = $pgNo * COUNT2 - COUNT2;
$urlPgNo = "<li class='page-item'><a class='page-link' href=" . SITE_ROOT . "career.php?jc_id=$jid&pgNo={pgNo}&linkid=10>{pgTxt}</a></li>";

$objJob = new tblOp("jobs");
$objJobCat = new tblOp("job_category");

$where = "jc_status='1'";  
$Category_array = $objJobCat->getAll($where, "", "");

$where = "job_status='A'";  
$fetchArray = $objJob->getLimit($from, COUNT2, $where, "priority", "");

$totalPages = $objJob->count($where);
$totalPages = ceil($totalPages / COUNT2); 
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('include/header_css.php'); ?>
    <title>Career - IMMAST</title>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  </head>
  <body>
    <?php include('include/header.php'); ?>

    <!-- Inner Banner -->
    <div class="container-fluid inner-banner">
      <img src="<?= SITE_ROOT?>assets/images/inner-banner.jpg" alt="">

      <!-- breadcrumb -->
      <div class="container">
        <div class="page-title">
          <div class="title">Career</div>
          <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_ROOT?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Career</li>
              </ol>
          </div>
        </div>

        <!-- logo -->
        <a class="navbar-brand" href="index.php" title="IMMATS" style="position:absolute; top: 45%; margin-left: 180px; z-index:1;"><img src="<?= SITE_ROOT?>assets/images/immast-logo.png" alt="IMMAST" style="width:450px;" class="d-none d-sm-block"></a>
      </div>

      <div class="gradient-overlay-bottom"></div>
    </div>

    <!-- content area -->
    <div class="container-fluid inner-content">
      <div class="container">
        <div class="row">
          <div class="col-sm-12">
            <div class="container my-4">
              <!-- Section: Career -->
              <section class="my-5">
                <div class="row">
                  <!-- Grid column -->
                  <div class="col-lg-8">
                    <div id="map-container-section" class="z-depth-1-half map-container-section mb-4">
                      <h2 class="job-heading"><i class="fa fa-briefcase" aria-hidden="true"></i> Current Job Openings!</h2>
                      <div class="list-group jobs">
                        <!-- Display jobs only if available -->
                        <?php
                          if (count($fetchArray) > 0) {
                            foreach ($fetchArray as $job) {
                        ?>
                          <a href="job-detail.php?job_id=<?php echo $job['job_id']; ?>" class="list-group-item list-group-item-action" aria-current="true" style="cursor:pointer">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1"><?= $job['job_position']; ?></h5>
                              <small><?= time_elapsed_string($job['job_posted_date']) ?> </small>
                            </div>
                            <p class="mb-1"><?= $job['job_desc']; ?></p>
                          </a>
                        <?php
                            }
                          } else {
                        ?>
                          <p>Sorry, No Job Openings at This Time</p>
                        <?php
                          }
                        ?>                 
                      </div>
                    </div>

                    <nav aria-label="...">
                      <?=($totalPages > '1') ? $objJob->getPageLinkCs($pgNo, $totalPages, $urlPgNo, COUNTSPL, TBLOP_PAGE_STYLE_DEFAULT) : "" ?>
                    </nav>
                  </div>
                  <!-- Grid column -->

                  <!-- Grid column -->
                  <div class="col-lg-4 mb-lg-0 mb-4">
                    <!-- Form with header -->
                    <div class="card contact-form-wrapper">
                      <div class="card-body">
                        <form enctype="multipart/form-data" action="<?php echo SITE_ROOT?>careermail.php" class="contact-form" method="post">
                          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($careerCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                          <div class="form-header blue accent-1">
                            <h3 class="mb-2"><i class="fa fa-paper-plane"></i> Send us your updated CV</h3>
                          </div>
                          <div class="md-form">
                            <label for="form-name">Your name</label>
                            <input type="text" id="form-name" name="txt_name" maxlength="150" class="form-control" required>
                          </div>
                          <div class="md-form">
                            <label for="form-email">Your email</label>
                            <input type="email" id="form-email" name="txt_email" maxlength="255" class="form-control" required>
                          </div>
                          <div class="md-form">
                            <label for="form-phone">Your mobile</label>
                            <input type="tel" id="form-phone" name="txt_phone" maxlength="20" class="form-control" pattern="[+]?[0-9(). -]{7,20}" required>
                          </div>
                          <div class="md-form">
                            <label for="form-job">Select Position</label>
                            <select class="form-control" name="txt_job" id="form-job" required>
                              <option value="">Select</option>
                              <option>Nurse</option>
                              <option>Doctor</option>
                              <option>Attendant</option>
                              <option>Orthopaedic</option>
                            </select>
                          </div>
                          <div class="md-form">
                            <label for="file">Upload CV</label>
                            <input type="file" id="file" name="txt_cv" class="form-control" accept=".pdf,application/pdf" required>
                            <small class="form-text text-muted">PDF only, maximum size 1 MB.</small>
                          </div>
                          <div class="md-form">
                            <label for="form-text">Your message</label>
                            <textarea id="form-text" class="form-control md-textarea" name="txt_message" rows="3"></textarea>
                          </div>
                          <div class="col-12 learts-mb-30">
                            <div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($careerCaptchaSiteKey, ENT_QUOTES, 'UTF-8') ?>"></div>
                          </div>
                          <?php if ($careerFormError !== '') { ?>
                            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($careerFormError, ENT_QUOTES, 'UTF-8') ?></div>
                          <?php } ?>
                          <div class="text-center">
                            <button class="btn btn-primary" style="width: 100%; background:#2F54A5; border-color: #2F54A5;">SEND APPLICATION</button>
                          </div>
                        </form>
                      </div>
                    </div>
                    <!-- Form with header -->
                  </div>
                  <!-- Grid column -->
                </div>
              </section>
              <!-- Section: Career -->
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- content area -->

    <!-- Paragraph description short trim -->
    <script>
      document.addEventListener("DOMContentLoaded", function () {
        const jobItems = document.querySelectorAll(".jobs .list-group-item p.mb-1");
        const maxLength = 200; // Set your character limit here

        jobItems.forEach(p => {
          const fullText = p.innerText.trim();
          if (fullText.length > maxLength) {
            const trimmedText = fullText.substring(0, maxLength) + "...";
            p.innerText = trimmedText;
          }
        });
      });
    </script>
    <!-- end trim -->

    <script>
      const careerCvInput = document.getElementById('file');
      if (careerCvInput) {
        const validateCareerCvSize = function () {
          const file = careerCvInput.files && careerCvInput.files[0];
          careerCvInput.setCustomValidity(file && file.size > 1024 * 1024 ? 'The CV PDF must be 1 MB or smaller.' : '');
        };
        careerCvInput.addEventListener('change', validateCareerCvSize);
      }
    </script>

    <?php include('include/footer.php'); ?>
  </body>
</html>
