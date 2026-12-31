<?php
$pageTitle = 'Clean Air Applications — Velox Carbon';
$pageDescription = 'Activated carbon media for commercial HVAC odor control, VOC abatement, cleanrooms, and industrial air purification.';
$currentPage = 'applications';
require_once __DIR__ . '/Layout/header.php';
require_once __DIR__ . '/Layout/product-specs.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg" style="background-image: url('assets/images/applications/cleanair.webp');"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <a href="index.php#applications">Applications</a> <span>/</span> <span>Clean Air</span></div>
        <h1 class="section-heading" style="color: #fff;">Clean Air &amp; <span class="accent-text">HVAC Scrubbing</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          Low-pressure-drop extruded pellets and granular carbon media engineered for commercial air handling, odor control, and VOC capture.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad reveal">
    <div class="container">
      <div class="about-grid">
        <div class="why-visual-wrap" style="aspect-ratio: 4/3;">
          <img src="assets/images/applications/cleanair.webp" alt="Clean Air Filtration">
        </div>
        <div>
          <span class="section-eyebrow">Air Purification</span>
          <h2 class="section-heading" style="margin-bottom: 18px;">High-efficiency <span class="accent-text">vapor &amp; odor</span> capture</h2>
          <p class="section-lead" style="margin-bottom: 24px;">
            Our calibrated <?php echo htmlspecialchars($productParticleSizes['eac'], ENT_QUOTES, 'UTF-8'); ?> extruded pellets and <?php echo htmlspecialchars($productParticleSizes['gac'], ENT_QUOTES, 'UTF-8'); ?> granular grades deliver uniform airflow distribution across deep-bed scrubbers, airport HVAC, and municipal odor-control towers.
          </p>
          <ul class="check-list" style="margin-bottom: 28px;">
            <li><span class="check-icon">&#10003;</span><span>Low dust &amp; minimal resistance across high-CFM blowers</span></li>
            <li><span class="check-icon">&#10003;</span><span>Effective capture of BTEX, formaldehyde, and exhaust fumes</span></li>
            <li><span class="check-icon">&#10003;</span><span>Custom impregnated grades for corrosive acid gases</span></li>
          </ul>
          <a href="contact.php" class="btn-default btn-dark">
            Request Air Filtration Specs
            <span class="btn-arrow-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg></span>
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>
