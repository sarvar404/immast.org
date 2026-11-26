<?php 
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");

define("COUNT2", 8);

$jid = isset($_REQUEST['jc_id']) ? (int)$_REQUEST['jc_id'] : 0;
$linkid = isset($_REQUEST['linkid']) ? (int)$_REQUEST['linkid'] : 10;
$pgNo = isset($_GET["pgNo"]) ? (int)$_GET["pgNo"] : 1;
$from = $pgNo * COUNT2 - COUNT2;

$urlPgNo = "<li class='page-item'><a class='page-link' href=".SITE_ROOT."career.php?jc_id=$jid&pgNo={pgNo}&linkid=10>{pgTxt}</a></li>";

$objJob = new tblOp("jobs");
$objJobCat = new tblOp("job_category");

$Category_array = $objJobCat->getAll("jc_status='1'", "", "");

$where = "job_status='A'";  
$fetchArray = $objJob->getLimit($from, COUNT2, $where, "priority", "");
$totalPages = ceil($objJob->count($where) / COUNT2);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Career - IMMAST</title>
  <?php include('include/header_css.php'); ?>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>

  <?php include('include/header.php'); ?>

  <!-- Inner Banner -->
  <div class="container-fluid inner-banner">
    <img src="<?= SITE_ROOT ?>assets/images/inner-banner.jpg" alt="">
    <div class="container">
      <div class="page-title">
        <div class="title">Career</div>
        <div class="breadcrumb-wrapper">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= SITE_ROOT ?>">Home</a></li>
            <li class="breadcrumb-item active">Career</li>
          </ol>
        </div>
      </div>
      <a class="navbar-brand" href="index.php" style="position:absolute; top: 45%; margin-left: 180px; z-index:1;">
        <img src="<?= SITE_ROOT ?>assets/images/immast-logo.png" alt="IMMAST" style="width:450px;" class="d-none d-sm-block">
      </a>
    </div>
  </div>

  <!-- Career Content -->
  <div class="container-fluid inner-content">
    <div class="container">
      <div class="row">
        <div class="col-sm-12">
          <section class="my-5">
            <div class="row">
              <!-- Job Listings -->
              <div class="col-lg-8">
                <div class="mb-4">
                  <h2 class="job-heading"><i class="fa fa-briefcase" aria-hidden="true"></i> Current Job Openings!</h2>
                  <div class="list-group jobs">
                    <?php if (empty($fetchArray)) { ?>
                      <p>Sorry, No Job Openings at This Time</p>
                    <?php } else { ?>
                      <?php foreach ($fetchArray as $job) { ?>
                        <a href="<?= SITE_ROOT ?>uploads/jobs/<?= $job['job_pdf'] ?>" target="_blank" class="list-group-item list-group-item-action">
                          <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1"><?= $job['job_title'] ?></h5>
                            <small>Location: <?= $job['job_location'] ?></small>
                          </div>
                          <p class="mb-1"><?= $job['job_desc'] ?></p>
                        </a>
                      <?php } ?>
                    <?php } ?>
                  </div>
                </div>
                <nav aria-label="Page navigation">
                  <?= ($totalPages > 1) ? $objJob->getPageLinkCs($pgNo, $totalPages, $urlPgNo, COUNTSPL, TBLOP_PAGE_STYLE_DEFAULT) : "" ?>
                </nav>
              </div>

              <!-- Application Form -->
              <div class="col-lg-4 mb-lg-0 mb-4">
                <div class="card contact-form-wrapper">
                  <div class="card-body">
                    <form enctype="multipart/form-data" action="<?= SITE_ROOT ?>careermail.php" method="post" class="contact-form">
                      <div class="form-header blue accent-1">
                        <h3 class="mb-2"><i class="fa fa-paper-plane"></i> Send us your updated CV</h3>
                      </div>
                      <div class="md-form">
                        <label>Your name</label>
                        <input type="text" name="txt_name" class="form-control" required>
                      </div>
                      <div class="md-form">
                        <label>Your email</label>
                        <input type="email" name="txt_email" class="form-control" required>
                      </div>
                      <div class="md-form">
                        <label>Your mobile</label>
                        <input type="text" name="txt_phone" class="form-control">
                      </div>
                      <div class="md-form">
                        <label>Select Position</label>
                        <select class="form-control" name="txt_position">
                          <option value="">Select</option>
                          <option>Nurse</option>
                          <option>Doctor</option>
                          <option>Attendant</option>
                          <option>Orthopaedic</option>
                        </select>
                      </div>
                      <div class="md-form">
                        <label>Upload CV</label>
                        <input type="file" name="txt_cv" class="form-control">
                      </div>
                      <div class="md-form">
                        <label>Your message</label>
                        <textarea name="txt_message" rows="3" class="form-control md-textarea"></textarea>
                      </div>
                      <div class="col-12 learts-mb-30">
                        <div class="g-recaptcha" data-sitekey="6LdQt3QgAAAAAIXTvpIAKuVu0XbBo2CzfUNpl7Qo" data-callback="verifyCaptcha" data-expired-callback="recaptchaExpired"></div>
                        <input type="hidden" name="captchaval" id="captchaval" value="" required>
                      </div>
                      <div class="text-center">
                        <button class="btn btn-primary w-100" style="background:#2F54A5; border-color:#2F54A5;">SEND APPLICATION</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>
      </div>
    </div>
  </div>

  <script>
    function verifyCaptcha(token) {
      document.getElementById('captchaval').value = token;
    }
    function recaptchaExpired() {
      document.getElementById('captchaval').value = '';
    }
  </script>

  <?php include('include/footer.php'); ?>
</body>
</html>
