<?php
require_once __DIR__ . '/recaptcha.php';
$courseCaptchaSiteKey = immast_recaptcha_site_key();
?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<form action="<?= htmlspecialchars(SITE_ROOT . 'course-interest-submit.php', ENT_QUOTES, 'UTF-8') ?>" method="post" id="course-interest-form">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['course_interest_csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
  <input type="hidden" name="source_page" value="<?= htmlspecialchars($courseInterestSource, ENT_QUOTES, 'UTF-8') ?>">
  <div class="row">
    <div class="col-sm-6">
      <input type="text" name="name" maxlength="20" pattern="\p{L}+(?: \p{L}+)*" class="form-control mb-1" placeholder="Your Name" autocomplete="name" required aria-label="Your Name" title="Use letters and spaces only, up to 20 characters.">
      <input type="email" name="email" maxlength="255" class="form-control mb-1" placeholder="Email Id" autocomplete="email" required aria-label="Email Id">
      <input type="tel" name="phone" maxlength="10" class="form-control mb-1" placeholder="Phone" autocomplete="tel" inputmode="numeric" pattern="[0-9]{10}" required aria-label="Phone" title="Enter exactly 10 digits.">
    </div>
    <div class="col-sm-6">
      <textarea cols="" rows="" name="inquiry" maxlength="10000" class="form-control mb-1" placeholder="Details of Your Inquiry / Interest" aria-label="Details of Your Inquiry / Interest"></textarea>
      <div class="mb-2"><div class="g-recaptcha" data-sitekey="<?= htmlspecialchars($courseCaptchaSiteKey, ENT_QUOTES, 'UTF-8') ?>"></div></div>
      <button type="submit" class="btn btn-primary">Submit</button>
    </div>
  </div>
  <div id="course-interest-status" class="mt-2" role="status" aria-live="polite"></div>
</form>
<script>
(function () {
  const form = document.getElementById('course-interest-form');
  if (!form) return;

  const status = document.getElementById('course-interest-status');
  const submitButton = form.querySelector('button[type="submit"]');

  form.addEventListener('submit', async function (event) {
    event.preventDefault();
    status.textContent = '';
    status.className = 'mt-2';

    if (!form.reportValidity()) return;
    if (!window.grecaptcha || !grecaptcha.getResponse()) {
      status.textContent = 'Please complete the CAPTCHA before submitting.';
      status.className = 'mt-2 text-danger';
      return;
    }

    submitButton.disabled = true;
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json' }
      });
      const result = await response.json();
      if (!response.ok || !result.success) {
        status.textContent = result.message || 'Your submission could not be saved. Please try again.';
        status.className = 'mt-2 text-danger';
        if (window.grecaptcha) grecaptcha.reset();
        return;
      }

      form.reset();
      if (window.grecaptcha) grecaptcha.reset();
      if (result.csrfToken) form.elements.csrf_token.value = result.csrfToken;
      status.textContent = result.message;
      status.className = 'mt-2 text-success';
    } catch (error) {
      status.textContent = 'Your submission could not be saved. Please try again later.';
      status.className = 'mt-2 text-danger';
      if (window.grecaptcha) grecaptcha.reset();
    } finally {
      submitButton.disabled = false;
    }
  });
})();
</script>
