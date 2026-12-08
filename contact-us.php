<?php
include('include/config.php');
require_once __DIR__ . '/include/recaptcha.php';
if (session_id() === '') {
  session_start();
}
$contactCaptcha = array(
  'enabled'    => true,
  'site_key'   => immast_recaptcha_site_key()
);
if (empty($_SESSION['contact_csrf_token'])) {
  $_SESSION['contact_csrf_token'] = bin2hex(random_bytes(32));
}
?><!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
     <?php include('include/header_css.php'); ?>
    <title>Contact Us - IMMAST</title>
	<?php if ($contactCaptcha['enabled']) { ?><script src="https://www.google.com/recaptcha/api.js" async defer></script><?php } ?>
  </head>
  <body>
     <?php include('include/header.php'); ?>

    <!-- Inner Banner -->
    <div class="container-fluid inner-banner">
      <img src="<?= SITE_ROOT?>assets/images/inner-banner.jpg" alt="">

      <!-- breadcrumb -->
      <div class="container">
        <div class="page-title">
          <div class="title">Contact Us</div>
          <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_ROOT?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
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

             <div class="container my-4">

           	<!--<div style="background-color: red !important; color: white !important; font-size: 26px !important; overflow: hidden; width: 100%; margin-top: 20px; position: relative;">
  <p style="white-space: nowrap; animation: scroll-left 30s linear infinite; padding: 10px; font-weight: bold;">
    Please note that the IMMAST contact number <span style="color:black !important">8655659845 </span>has been hacked. Please do not click any links sent from this number. Please ignore all messages from this number.
  </p>
</div>-->

<!-- Inline CSS for Scroll Animation -->
<!--<script>
  const style = document.createElement('style');
  style.innerHTML = `
    @keyframes scroll-left {
      0% {
        transform: translateX(100%);
      }
      100% {
        transform: translateX(-100%);
      }
    }
  `;
  document.head.appendChild(style);
</script>-->
            
            <!-- Section: Contact v.1 -->
        <section class="my-5">

          
          
          <!-- Grid row -->
          <div class="row">

            <!-- Grid column -->
            <div class="col-lg-5 mb-lg-0 mb-4">
               <form action="<?= SITE_ROOT ?>contact-submit.php" id="contact-form" method="post">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['contact_csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
              <div class="contact-honeypot" aria-hidden="true"><label for="contact-website">Leave this field blank</label><input type="text" id="contact-website" name="website" tabindex="-1" autocomplete="off"></div>
              <!-- Form with header -->
              <div class="card contact-form-wrapper">
                <div class="card-body">
                  <!-- Header -->
                  <div class="form-header blue accent-1">
                    <h3 class="mb-2"><i class="fa fa-envelope"></i> Write to us:</h3>
                  </div>
                  <!-- Body -->
                  <div class="md-form">
                    <label for="form-name">Your name</label>
                    <input type="text" id="form-name" name="txt_name" maxlength="20" pattern="\p{L}+(?: \p{L}+)*" class="form-control" required title="Use letters and spaces only, up to 20 characters.">
                  </div>
                  <div class="md-form">
                    <label for="form-email">Your email</label>
                    <input type="email" id="form-email" name="txt_email" maxlength="255" class="form-control" required>
                  </div>
                  <div class="md-form">
                    <label for="form-email">Your mobile</label>
                    <input type="tel" id="form-mobile" name="txt_phone" maxlength="10" pattern="[0-9]{10}" inputmode="numeric" class="form-control" required title="Enter exactly 10 digits.">
                  </div>
                  <div class="md-form">
                    <label for="form-Subject">Subject</label>
                    <input type="text" id="form-Subject" name="txt_subject" maxlength="255" class="form-control" required>
                  </div>
                  <div class="md-form">
                    <label for="form-text">Your message</label>
                    <textarea id="form-text" class="form-control md-textarea" name="txt_message" maxlength="10000" rows="3" required></textarea>
                  </div>
				  <?php if ($contactCaptcha['enabled']) { ?>
				  <div class="col-12 learts-mb-30"><div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($contactCaptcha['site_key'], ENT_QUOTES, 'UTF-8') ?>" data-callback="verifyCaptcha" data-expired-callback="recaptchaExpired"></div>
								<input type="hidden" name="captchaval" id="captchaval" value="">
								</div>
				  <?php } ?>
                  <div id="contact-form-status" class="mt-2" role="status" aria-live="polite"></div>
                  <div class="text-center">
                    <button id="contact-submit" type="submit" class="btn btn-primary" style="width: 100%;">Submit</button>
                  </div>
                </div>
              </div>
              <!-- Form with header -->
             </form>
            </div>
            <!-- Grid column -->

            <!-- Grid column -->
            <div class="col-lg-7">
			
			<div class="row text-center icons">
                <div class="con-rw">
                  <a class="btn-floating blue accent-1">
                    <i class="fa fa-map-marker"></i><br/>
                  </a>
                  <p>VIOS Tower, 8th floor, New Cuff Parade, Off Eastern Express Highway, Sewri-Chembur Road, Mumbai – 400037</p>
                 
                </div>
                <div class="con-rw">
                  <a class="btn-floating blue accent-1">
                    <i class="fa fa-phone"></i>
                  </a>
                  <p>+91 22 61012000  (Mon - Fri, 8:00-22:00)</p>
                
                </div>
                <div class="con-rw">
                  <a class="btn-floating blue accent-1">
                    <i class="fa fa-envelope"></i>
                  </a>
                  <p><a href="mailto:contact@immast.org">contact@immast.org</a></p>
                </div>
              </div>

              <!--Google map-->
              <div id="map-container-section" class="z-depth-1-half map-container-section mb-4" style="height: 400px">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3584.9302974529796!2d72.87659377520441!3d19.039844382157373!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c8a1c7f00539%3A0x42fad0973fc21ff3!2sVIOS%20Tower!5e1!3m2!1sen!2sin!4v1789992994260!5m2!1sen!2sin" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
              </div>
            
              

            </div>
            <!-- Grid column -->

          </div>
          <!-- Grid row -->

        </section>
        <!-- Section: Contact v.1 -->

          </div>

          </div>
        </div>
      </div>
    </div>
    <!-- content area -->
<?php include('include/footer.php'); ?>
<style>
  .contact-honeypot { position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden; }
</style>
<script>
const contactCaptchaEnabled = <?= $contactCaptcha['enabled'] ? 'true' : 'false' ?>;
function verifyCaptcha(token) {
  const field = document.getElementById('captchaval');
  if (field) field.value = token;
}
function recaptchaExpired() {
  const field = document.getElementById('captchaval');
  if (field) field.value = '';
}

document.getElementById('contact-form').addEventListener('submit', async function (event) {
  event.preventDefault();
  if (!this.reportValidity()) return;

  const form = this;
  const submitButton = document.getElementById('contact-submit');
  const status = document.getElementById('contact-form-status');
  if (contactCaptchaEnabled && (!window.grecaptcha || !grecaptcha.getResponse())) {
    status.textContent = 'Please complete the CAPTCHA before submitting.';
    status.className = 'mt-2 text-danger';
    return;
  }
  submitButton.disabled = true;
  status.textContent = 'Submitting…';
  status.className = 'mt-2';

  try {
    const submissionData = new FormData(form);
    // Browsers and password managers may autofill the visually hidden honeypot.
    // Keep it out of normal user submissions; the endpoint still checks it for
    // direct/non-AJAX requests.
    submissionData.delete('website');
    const response = await fetch(form.action, {
      method: 'POST',
      body: submissionData,
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json' }
    });
    const result = await response.json();
    if (!response.ok || !result.success) {
      status.textContent = result.message || 'Your message could not be submitted. Please try again.';
      status.className = 'mt-2 text-danger';
      if (result.errors && result.errors.captcha && contactCaptchaEnabled && window.grecaptcha) {
        window.grecaptcha.reset();
        recaptchaExpired();
      }
      return;
    }

    status.textContent = result.message;
    status.className = 'mt-2 text-success';
    form.reset();
    if (result.csrfToken) form.elements.csrf_token.value = result.csrfToken;
    if (contactCaptchaEnabled && window.grecaptcha) window.grecaptcha.reset();
  } catch (error) {
    status.textContent = 'Your message could not be submitted. Please try again later.';
    status.className = 'mt-2 text-danger';
  } finally {
    submitButton.disabled = false;
  }
});
</script>
  
<?php include('include/footer.php'); ?>
  </body>
</html>
