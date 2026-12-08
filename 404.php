<?php
require_once __DIR__ . '/include/config.php';
http_response_code(404);
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, follow">
  <title>Page Not Found - IMMAST</title>
  <?php include __DIR__ . '/include/header_css.php'; ?>
  <style>
    .not-found { min-height: 48vh; display: flex; align-items: center; }
    .not-found-code { color: #3055a6; font-size: clamp(5rem, 16vw, 10rem); font-weight: 700; line-height: 1; }
    .not-found h1 { color: #172b4d; }
  </style>
</head>
<body>
  <?php include __DIR__ . '/include/header.php'; ?>
  <main class="container not-found text-center py-5">
    <div class="w-100">
      <div class="not-found-code" aria-hidden="true">404</div>
      <h1 class="h2 mt-3">We couldn’t find that page</h1>
      <p class="lead">The page may have moved or the address may be incorrect.</p>
      <a class="btn btn-primary mt-2" href="<?= htmlspecialchars(SITE_ROOT, ENT_QUOTES, 'UTF-8') ?>">Go to IMMAST Home</a>
    </div>
  </main>
  <?php include __DIR__ . '/include/footer.php'; ?>
</body>
</html>
