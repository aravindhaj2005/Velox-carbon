<?php
$pageTitle = 'Food & Beverage Applications — Velox Carbon';
$pageDescription = 'Food-grade activated carbon for sugar decolorization, edible oil refining, organic acid purification, and beverage polishing.';
$currentPage = 'applications';
require_once __DIR__ . '/Layout/header.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg" style="background-image: url('assets/images/applications/foodandbeverages.webp');"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <a href="index.php#applications">Applications</a> <span>/</span> <span>Food &amp; Beverage</span></div>
        <h1 class="section-heading" style="color: #fff;">Food &amp; Beverage <span class="accent-text">Decolorization</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          High-purity wood-based powdered and granular activated carbon for liquid sugar, sweeteners, edible oils, and beverage polishing.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad reveal">
    <div class="container">
      <div class="about-grid">
        <div class="why-visual-wrap" style="aspect-ratio: 4/3;">
          <img src="assets/images/applications/foodandbeverages.webp" alt="Food and Beverage Decolorization">
        </div>
        <div>
          <span class="section-eyebrow">Food-Grade Purity</span>
          <h2 class="section-heading" style="margin-bottom: 18px;">Crystal clarity with <span class="accent-text">minimal ash</span></h2>
          <p class="section-lead" style="margin-bottom: 24px;">
            Our high-mesopore wood-based PAC and GAC grades remove high-molecular-weight color bodies, off-flavors, and trace impurities without altering product pH.
          </p>
          <ul class="check-list" style="margin-bottom: 28px;">
            <li><span class="check-icon">&#10003;</span><span>Cane &amp; beet sugar syrup decolorization</span></li>
            <li><span class="check-icon">&#10003;</span><span>Edible oil PAH &amp; pigment adsorption</span></li>
            <li><span class="check-icon">&#10003;</span><span>Brewery, spirit, and juice taste polishing</span></li>
          </ul>
          <a href="contact.php" class="btn-default btn-dark">
            Request Food-Grade COA
            <span class="btn-arrow-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
              </svg></span>
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>