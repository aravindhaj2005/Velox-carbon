<?php
$pageTitle = 'Granular Activated Carbon (GAC) — Velox Carbon';
$pageDescription = 'High-hardness Granular Activated Carbon (GAC) for continuous municipal water treatment, industrial filtration, and gold recovery.';
$currentPage = 'products';
require_once __DIR__ . '/Layout/header.php';
require_once __DIR__ . '/Layout/product-specs.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg" style="background-image: url('assets/images/hero/granular-carbon.jpg');"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <a href="products.php">Products</a> <span>/</span> <span>Granular Activated Carbon</span></div>
        <h1 class="section-heading" style="color: #fff;">Granular Activated Carbon <span class="accent-text">(GAC)</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          Abrasion-resistant granular media engineered for continuous fixed-bed columns, municipal water plants, and thermal reactivation.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad reveal">
    <div class="container">
      <div class="about-grid">
        <div class="contact-card" style="display: flex; align-items: center; justify-content: center; min-height: 360px;">
          <img src="assets/images/products/granular-carbon-white.webp" alt="Granular Activated Carbon" style="max-height: 300px; object-fit: contain;">
        </div>
        <div>
          <span class="section-eyebrow">GAC &middot; Fixed-Bed Media</span>
          <h2 class="section-heading" style="margin-bottom: 18px;">Built for <span class="accent-text">continuous flow</span> &amp; longevity</h2>
          <p class="section-lead" style="margin-bottom: 24px;">
            Our Granular Activated Carbon features high mechanical hardness (&ge;95%) to withstand repeated backwashing and transport without generating excessive fines.
          </p>
          <ul class="check-list" style="margin-bottom: 28px;">
            <li><span class="check-icon">&#10003;</span><span>Standard particle sizes: <?php echo htmlspecialchars($productParticleSizes['gac'], ENT_QUOTES, 'UTF-8'); ?></span></li>
            <li><span class="check-icon">&#10003;</span><span>Acid-washed and pH-neutralized grades for ultrapure water</span></li>
            <li><span class="check-icon">&#10003;</span><span>High-density coconut-shell grades for CIL/CIP gold recovery</span></li>
          </ul>
          <a href="contact.php" class="btn-default btn-dark">
            Request GAC Quote
            <span class="btn-arrow-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg></span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-section section-pad reveal">
    <div class="container">
      <?php
        $gacChartRows = [
          ['Particle Size (mm)', $productSpecs['gac']['particle_size'], 'ASTM D2862'],
          ['Iodine Number', $productSpecs['gac']['iodine_unit'], 'ASTM D4607'],
          ['Ball-Pan Hardness', $productSpecs['gac']['hardness'], 'ASTM D3802'],
          ['Apparent Density', $productSpecs['gac']['apparent_density_unit'], 'ASTM D2854'],
          ['Moisture', $productSpecs['gac']['moisture'], 'ASTM D2867'],
        ];
      ?>
      <!-- GAC Technical Specification Profile Chart -->
      <div class="vc-pac-chart-wrap" id="gacRangeChart" style="margin-top: 0;" data-specs="<?php echo htmlspecialchars(json_encode($gacChartRows, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="vc-pac-chart-head">
          <div>
            <span class="section-eyebrow">GAC Specification Profile</span>
            <h3 class="vc-pac-chart-title">GAC Technical Specification Profile</h3>
          </div>
          <div class="vc-pac-legend" aria-label="Chart Legend">
            <span class="vc-pac-legend-item"><span class="vc-pac-swatch is-range" aria-hidden="true"></span>Min&ndash;Max Range</span>
            <span class="vc-pac-legend-item"><span class="vc-pac-swatch is-limit" aria-hidden="true"></span>Allowable Limit</span>
            <span class="vc-pac-legend-item"><span class="vc-pac-swatch is-mesh" aria-hidden="true"></span>Particle Size (mm)</span>
          </div>
        </div>
        <div class="vc-pac-chart-body" aria-live="polite"></div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/product-spec-chart.js" defer></script>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>
