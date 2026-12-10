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
$objTestimonials = new tblOp('jobs');
$nid = $_GET['job_id'];

$news_det = $objTestimonials->getRow("job_id='$nid'");

$jobPdfUrl = '';
if (!empty($news_det['job_pdf'])) {
  $jobPdfUrl = trim((string) $news_det['job_pdf']);
  $jobPdfParts = parse_url($jobPdfUrl);
  if (is_array($jobPdfParts) && !empty($jobPdfParts['path'])) {
    $jobPdfHost = strtolower(isset($jobPdfParts['host']) ? $jobPdfParts['host'] : '');
    $isLocalSiteHost = $jobPdfHost === '' || in_array($jobPdfHost, array('immast.org', 'www.immast.org'), true);
    if ($isLocalSiteHost && preg_match('~\A/?uploaded_files/jobs/~i', $jobPdfParts['path'])) {
      $jobPdfUrl = SITE_ROOT . ltrim($jobPdfParts['path'], '/');
      if (isset($jobPdfParts['query'])) {
        $jobPdfUrl .= '?' . $jobPdfParts['query'];
      }
      if (isset($jobPdfParts['fragment'])) {
        $jobPdfUrl .= '#' . $jobPdfParts['fragment'];
      }
    }
  }
}

$Count = $objTestimonials->count("job_id='$nid'");

if($Count == 0) {
  header("location:" . SITE_ROOT . "404.php");
}
 
?><!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('include/header_css.php'); ?>
    <title><?php echo $news_det['job_position']; ?> - IMMAST</title>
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
                <li class="breadcrumb-item"><a href="<?= SITE_ROOT ?>career.php">Career</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $news_det['job_position']; ?></li>
              </ol>
          </div>
        </div>
        <a class="navbar-brand" href="index.php" title="IMMATS" style="position:absolute; top: 45%; margin-left: 180px; z-index:1;">
          <img src="<?= SITE_ROOT ?>assets/images/immast-logo.png" alt="IMMAST" style="width:450px;" class="d-none d-sm-block">
        </a>
      </div>
      <div class="gradient-overlay-bottom"></div>
    </div>

    <!-- content area -->
    <div class="container-fluid inner-content">
      <div class="container">
        <div class="row">
          <div class="col-sm-12">
            <div class="container my-4">
              <section class="my-5">
                <div class="row">
                  <div class="col-lg-8">
                    <div id="map-container-section" class="z-depth-1-half map-container-section mb-4">
                      <h2 class="job-heading"><?=$news_det['job_position']?></h2>

                      <div class="list-group jobs">
                        <div class="d-flex w-100 justify-content-between">
                          <h5 class="mb-1">Job Description</h5>
                        </div>
                        <p class="mb-1"><?= $news_det['job_desc']; ?></p>
                      </div>

                      <!-- ✅ JOB PDF SECTION -->
                      <?php if (!empty($news_det['job_pdf'])): ?>
                      <div class="list-group jobs">
                        <div class="d-flex w-100 justify-content-between">
                          <h5 class="mb-1">Job PDF</h5>
                        </div>
                        <p class="mb-1">
                          <a href="<?= htmlspecialchars($jobPdfUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary">
                            View Job Description (PDF)
                          </a>
                        </p>
                      </div>
                      <?php endif; ?>
                      <!-- ✅ END JOB PDF -->

                      <div class="list-group jobs">
                        <div class="d-flex w-100 justify-content-between">
                          <h5 class="mb-1">Other Information</h5>
                        </div>
                        <p class="mb-1"><?= $news_det['job_other_information']; ?></p>
                      </div>

                      <div class="list-group jobs">
                        <div class="d-flex w-100 justify-content-between">
                          <h5 class="mb-1">Salary</h5>
                        </div>
                        <p class="mb-1"><?= $news_det['job_salary']; ?></p>
                      </div>

                      <div class="list-group jobs">
                        <div class="d-flex w-100 justify-content-between">
                          <h5 class="mb-1">Job Posted Date</h5>
                        </div>
                        <p class="mb-1"><?= date('l, d F Y', strtotime($news_det['job_posted_date'])); ?></p>
                      </div>

                      <div class="list-group jobs">
                        <div class="d-flex w-100 justify-content-between">
                          <h5 class="mb-1">Last Date</h5>
                        </div>
                        <p class="mb-1"><?= date('l, d F Y', strtotime($news_det['job_last_date'])); ?></p>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-4 mb-lg-0 mb-4">
                    <div class="card contact-form-wrapper">
                      <div class="card-body">
                        <form enctype="multipart/form-data" action="<?php echo SITE_ROOT ?>careermail.php" class="contact-form" method="post">
                          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($careerCsrfToken, ENT_QUOTES, 'UTF-8') ?>">
                          <input type="hidden" name="job_id" value="<?= (int) $news_det['job_id'] ?>">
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
                            <label for="form-job">Selected Job</label>
                            <input type="text" id="form-job" class="form-control" value="<?= htmlspecialchars($news_det['job_position'], ENT_QUOTES, 'UTF-8') ?>" disabled>
                            <input type="hidden" name="txt_job" value="<?= htmlspecialchars($news_det['job_position'], ENT_QUOTES, 'UTF-8') ?>">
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
                  </div>
                </div>
              </section>
          </div>
        </div>
      </div>
    </div>

<script>
  const careerCvInput = document.getElementById('file');
  if (careerCvInput) {
    careerCvInput.addEventListener('change', function () {
      const file = careerCvInput.files && careerCvInput.files[0];
      careerCvInput.setCustomValidity(file && file.size > 1024 * 1024 ? 'The CV PDF must be 1 MB or smaller.' : '');
    });
  }
</script>
  
<?php include('include/footer.php'); ?>
  </body>
</html>
