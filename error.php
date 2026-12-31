<?php
$pageTitle = 'Page Not Found — Velox Carbon';
$currentPage = '';
require_once __DIR__ . '/Layout/header.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section" style="text-align: center;">
      <div class="container page-hero-inner">
        <span class="section-eyebrow">404</span>
        <h1 class="section-heading" style="color: #fff;">Page <span class="accent-text">Unavailable</span></h1>
        <p class="section-lead" style="max-width: 560px; margin: 18px auto 32px;">
          The section you requested has been moved or updated. Explore our activated carbon grades or return to the homepage.
        </p>
        <a href="index.php" class="btn-default">
          Return to Home
          <span class="btn-arrow-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg></span>
        </a>
      </div>
    </section>
  </div>
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>
