<?php
$pageTitle = 'Powdered Activated Carbon (PAC) — Velox Carbon';
$pageDescription = 'High-surface-area Powdered Activated Carbon (PAC) for water treatment, food & beverage decolorization, and pharmaceutical purification.';
$currentPage = 'products';
require_once __DIR__ . '/Layout/header.php';
require_once __DIR__ . '/Layout/product-specs.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg" style="background-image: url('assets/images/hero/powdered-carbon.png');"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <a href="products.php">Products</a> <span>/</span> <span>Powdered Activated Carbon</span></div>
        <h1 class="section-heading" style="color: #fff;">Powdered Activated Carbon <span class="accent-text">(PAC)</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          Fine, high-porosity adsorbent engineered for rapid adsorption kinetics in liquid-phase decolorization and municipal water dosing.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad reveal">
    <div class="container">
      <div class="about-grid">
        <div class="contact-card" style="display: flex; align-items: center; justify-content: center; min-height: 360px;">
          <img src="assets/images/products/powdered-carbon-white.webp" alt="Powdered Activated Carbon" style="max-height: 300px; object-fit: contain;">
        </div>
        <div>
          <span class="section-eyebrow">PAC &middot; Fine Adsorbent</span>
          <h2 class="section-heading" style="margin-bottom: 18px;">Rapid kinetics for <span class="accent-text">liquid purification</span></h2>
          <p class="section-lead" style="margin-bottom: 24px;">
            Velox Carbon&rsquo;s Powdered Activated Carbon (PAC) is engineered at a nominal <?php echo htmlspecialchars($productParticleSizes['pac'], ENT_QUOTES, 'UTF-8'); ?> grade to maximize external surface area and accelerate contact time in slurry and batch-dosing systems.
          </p>
          <ul class="check-list" style="margin-bottom: 28px;">
            <li><span class="check-icon">&#10003;</span><span>Superior color &amp; odor removal in sweeteners, oils, and chemicals</span></li>
            <li><span class="check-icon">&#10003;</span><span>Effective PFAS, pesticide, and algal toxin capture in drinking water</span></li>
            <li><span class="check-icon">&#10003;</span><span>Low soluble ash and fast filter-press cake release</span></li>
          </ul>
          <a href="contact.php" class="btn-default btn-dark">
            Request PAC Sample &amp; COA
            <span class="btn-arrow-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg></span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-section section-pad reveal">
    <div class="container">
      <?php
        $pacChartRows = [
          ['Particle Size (mm)', $productSpecs['pac']['particle_size'], 'ASTM D2862'],
          ['Iodine Number', $productSpecs['pac']['iodine_unit'], 'ASTM D4607'],
          ['Methylene Blue Value', $productSpecs['pac']['methylene_blue'], 'JIS K1474'],
          ['Moisture (as packed)', $productSpecs['pac']['moisture'], 'ASTM D2867'],
          ['Water-Soluble Ash', $productSpecs['pac']['ash_soluble'], 'ASTM D2866'],
        ];
      ?>
      <!-- Technical Specification Range Chart -->
      <div class="vc-pac-chart-wrap" id="pacRangeChart" style="margin-top: 0;" data-specs="<?php echo htmlspecialchars(json_encode($pacChartRows, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>">
        <div class="vc-pac-chart-head">
          <div>
            <span class="section-eyebrow">PAC Specification Profile</span>
            <h3 class="vc-pac-chart-title">PAC Technical Specification Profile</h3>
          </div>
          <div class="vc-pac-legend" aria-label="Chart Legend">
            <span class="vc-pac-legend-item"><span class="vc-pac-swatch is-range" aria-hidden="true"></span>Min&ndash;Max Range</span>
            <span class="vc-pac-legend-item"><span class="vc-pac-swatch is-limit" aria-hidden="true"></span>Max Allowable Limit</span>
            <span class="vc-pac-legend-item"><span class="vc-pac-swatch is-mesh" aria-hidden="true"></span>Particle Size (mm)</span>
          </div>
        </div>
        <div class="vc-pac-chart-body" id="pacRangeChartBody" aria-live="polite"></div>
      </div>
    </div>
  </section>
</main>

<script src="assets/js/product-spec-chart.js" defer></script>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>
