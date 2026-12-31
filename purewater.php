<?php
$pageTitle = 'Pure Water Applications — Velox Carbon';
$pageDescription = 'Activated carbon solutions for municipal drinking water, industrial effluent polishing, PFAS removal, and ultrapure process water.';
$currentPage = 'applications';
require_once __DIR__ . '/Layout/header.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg" style="background-image: url('assets/images/applications/purewater.webp');"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <a href="index.php#applications">Applications</a> <span>/</span> <span>Pure Water</span></div>
        <h1 class="section-heading" style="color: #fff;">Pure Water <span class="accent-text">Filtration</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          High-purity granular and powdered activated carbon for municipal potable water, industrial wastewater polishing, and RO pre-treatment.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad reveal">
    <div class="container">
      <div class="about-grid">
        <div class="why-visual-wrap" style="aspect-ratio: 4/3;">
          <img src="assets/images/applications/purewater.webp" alt="Pure Water Treatment">
        </div>
        <div>
          <span class="section-eyebrow">Liquid-Phase Purification</span>
          <h2 class="section-heading" style="margin-bottom: 18px;">Removing VOCs, chlorine &amp; <span class="accent-text">trace organics</span></h2>
          <p class="section-lead" style="margin-bottom: 24px;">
            Velox Carbon supplies acid-washed coconut-shell and coal-based GAC/PAC grades that safeguard RO membranes, eliminate taste and odor compounds, and reduce COD/BOD in industrial discharge.
          </p>
          <ul class="check-list" style="margin-bottom: 28px;">
            <li><span class="check-icon">&#10003;</span><span>Dechlorination &amp; chloramine catalytic reduction</span></li>
            <li><span class="check-icon">&#10003;</span><span>PFAS, THM, and pesticide adsorption</span></li>
            <li><span class="check-icon">&#10003;</span><span>Municipal &amp; ETP tertiary polishing columns</span></li>
          </ul>
          <a href="contact.php" class="btn-default btn-dark">
            Consult Water Specialists
            <span class="btn-arrow-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg></span>
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>
