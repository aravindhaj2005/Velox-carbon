<?php
$pageTitle = 'Pellet Activated Carbon (EAC) — Velox Carbon';
$pageDescription = 'Extruded Pellet Activated Carbon (2mm, 3mm, 4mm) engineered for low pressure drop in gas-phase, biogas, and industrial air scrubbing.';
$currentPage = 'products';
require_once __DIR__ . '/Layout/header.php';
require_once __DIR__ . '/Layout/product-specs.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg" style="background-image: url('assets/images/hero/extruded-pellets.png');"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <a href="products.php">Products</a> <span>/</span> <span>Pellet Activated Carbon</span></div>
        <h1 class="section-heading" style="color: #fff;">Pellet Activated Carbon <span class="accent-text">(EAC)</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          Uniform cylindrical extruded carbon engineered for minimal pressure drop, high CTC activity, and heavy-duty vapor-phase scrubbing.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad reveal">
    <div class="container">
      <div class="about-grid">
        <div class="contact-card" style="display: flex; align-items: center; justify-content: center; min-height: 360px;">
          <img src="assets/images/products/pellet-carbon-white.webp" alt="Pellet Activated Carbon" style="max-height: 300px; object-fit: contain;">
        </div>
        <div>
          <span class="section-eyebrow">EAC &middot; Cylindrical Media</span>
          <h2 class="section-heading" style="margin-bottom: 18px;">Low pressure drop for <span class="accent-text">gas &amp; air towers</span></h2>
          <p class="section-lead" style="margin-bottom: 24px;">
            Precision-extruded <?php echo htmlspecialchars($productParticleSizes['eac'], ENT_QUOTES, 'UTF-8'); ?> pellets provide uniform bed packing, preventing channeling and reducing blower energy consumption in industrial scrubbers.
          </p>
          <ul class="check-list" style="margin-bottom: 28px;">
            <li><span class="check-icon">&#10003;</span><span>High CTC adsorption (55%&ndash;70%) for VOCs and solvent recovery</span></li>
            <li><span class="check-icon">&#10003;</span><span>KOH / NaOH / KI impregnated grades for H2S and acid gas removal</span></li>
            <li><span class="check-icon">&#10003;</span><span>Ultra-low dust generation and high crush strength</span></li>
          </ul>
          <a href="contact.php" class="btn-default btn-dark">
            Request Pellet Sample
            <span class="btn-arrow-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg></span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-section section-pad reveal">
    <div class="container">
      <?php
        $eacChartRows = [
          ['Particle Size (mm)', $productSpecs['eac']['particle_size'], 'Calibrated Die'],
          ['CTC Activity', $productSpecs['eac']['ctc'], 'ASTM D3467'],
          ['Hardness', $productSpecs['eac']['hardness'], 'ASTM D3802'],
          ['Apparent Density', $productSpecs['eac']['apparent_density_unit'], 'ASTM D2854'],
          ['Moisture', $productSpecs['eac']['moisture'], 'ASTM D2867'],
        ];
      ?>
      <!-- EAC Technical Specification Profile Chart -->
      <div class="vc-pac-chart-wrap" id="eacRangeChart" style="margin-top: 0;" data-specs="<?php echo htmlspecialchars(json_encode($eacChartRows, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="vc-pac-chart-head">
          <div>
            <span class="section-eyebrow">EAC Specification Profile</span>
            <h3 class="vc-pac-chart-title">EAC Technical Specification Profile</h3>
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
