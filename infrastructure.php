<?php
$pageTitle = 'Infrastructure & Kiln Engineering — Velox Carbon';
$pageDescription = 'Rotary kilns, activation furnaces, and quality testing laboratories engineered by Velox Carbon Private Limited.';
$currentPage = 'infrastructure';
require_once __DIR__ . '/Layout/header.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg" style="background-image: url('assets/images/products/factory-bg.jpg');"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Infrastructure</span></div>
        <h1 class="section-heading" style="color: #fff;">Kilns, Furnaces &amp; <span class="accent-text">Testing Labs</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          In-house engineering of rotary activation kilns, multi-hearth furnaces, and automated screening lines for high-yield carbon production.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad reveal">
    <div class="container">
      <div class="products-grid-3">
        <div class="linex-card" style="border: 1px solid var(--divider-color);">
          <div class="linex-card-top">
            <div class="linex-card-head"><span class="card-num">01.</span></div>
            <h3>Rotary Activation Kilns</h3>
            <p>High-temperature continuous rotary kilns with precision steam injection zones (850&deg;C&ndash;950&deg;C) and waste-heat recovery.</p>
          </div>
        </div>
        <div class="linex-card" style="border: 1px solid var(--divider-color);">
          <div class="linex-card-top">
            <div class="linex-card-head"><span class="card-num">02.</span></div>
            <h3>Screening &amp; Acid Washing</h3>
            <p>Multi-deck vibrating screens, magnetic separators, and closed-loop acid-wash systems for ultra-low ash grades.</p>
          </div>
        </div>
        <div class="linex-card" style="border: 1px solid var(--divider-color);">
          <div class="linex-card-top">
            <div class="linex-card-head"><span class="card-num">03.</span></div>
            <h3>ASTM Quality Laboratory</h3>
            <p>Dedicated analytical lab testing every batch for Iodine Number, CTC activity, Ball-Pan Hardness, Moisture, and Ash.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>
