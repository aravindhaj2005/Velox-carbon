<?php
$pageTitle = 'About Us — Velox Carbon Private Limited';
$pageDescription = 'Learn about Velox Carbon Private Limited, formerly Gobar Tesco Carbon Offsetting Private Limited, specializing in activated carbon and rotary activation kilns.';
$currentPage = 'about';
require_once __DIR__ . '/Layout/header.php';
require_once __DIR__ . '/Layout/about-media.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg page-hero-bg--about" aria-hidden="true"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>About Us</span></div>
        <h1 class="section-heading" style="color: #fff;">Engineering Carbon &amp; <span class="accent-text">Activation Kilns</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          Velox Carbon Private Limited combines industrial material science with in-house kiln and furnace manufacturing for global purification markets.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad vc-about-section reveal">
    <div class="container">
      <!-- 1. Editorial Split Header + Corporate Dossier -->
      <div class="vc-about-header">
        <div class="vc-about-intro">
          <span class="section-eyebrow">About Us</span>
          <h2 class="section-heading">Industrial carbon media &amp; <span class="accent-text">rotary kiln engineering</span></h2>
          <p class="section-lead">
            Velox Carbon Private Limited is a specialized industrial manufacturing enterprise producing high-performance wood, coconut-shell, and coal-based activated carbon media. Formerly known as Gobar Tesco Carbon Offsetting Private Limited, our company has evolved into a vertically integrated producer focused on engineering rotary kilns and thermal activation furnaces.
          </p>
          <p class="section-lead">
            By uniting proprietary thermal activation hardware with precision screening and grading, we deliver tighter micropore control, lower ash content, and dependable batch-to-batch repeatability across demanding global filtration markets.
          </p>
        </div>

        <aside class="vc-about-dossier" aria-label="Corporate Specifications">
          <div class="vc-about-dossier-head">
            <span class="vc-about-dossier-badge">ISO-Grade Operations</span>
            <h3>Enterprise Snapshot</h3>
          </div>
          <dl class="vc-about-dossier-list">
            <div class="vc-about-dossier-row">
              <dt>Company</dt>
              <dd>Velox Carbon Private Limited</dd>
            </div>
            <div class="vc-about-dossier-row">
              <dt>Legacy Entity</dt>
              <dd>Gobar Tesco Carbon Offsetting Pvt. Ltd.</dd>
            </div>
            <div class="vc-about-dossier-row">
              <dt>Core Specialization</dt>
              <dd>Activated Carbon Media &amp; Rotary Kilns</dd>
            </div>
            <div class="vc-about-dossier-row">
              <dt>Quality Standards</dt>
              <dd>ASTM D4607, D2867 &amp; D3802</dd>
            </div>
          </dl>
        </aside>
      </div>

      <!-- 2. Asymmetric Visual Bento + Industrial Metrics Strip -->
      <div class="vc-about-bento">
        <figure class="vc-about-bento-main">
          <img src="<?php echo htmlspecialchars($aboutPageMedia['main']['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($aboutPageMedia['main']['alt'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" style="object-position: <?php echo htmlspecialchars($aboutPageMedia['main']['pos'], ENT_QUOTES, 'UTF-8'); ?>;">
          <figcaption class="vc-about-bento-caption">
            <span class="vc-about-cap-tag">Thermal Activation</span>
            <strong>In-house rotary kiln architecture engineered for uniform pore development</strong>
          </figcaption>
        </figure>

        <div class="vc-about-bento-side">
          <div class="vc-about-capacity-card">
            <span class="vc-about-cap-eyebrow">Production Scale</span>
            <div class="vc-about-cap-value">12,000+ <span>MT / Yr</span></div>
            <p>Continuous rotary kiln throughput across Powdered (PAC), Granular (GAC), and Extruded Pellet (EAC) grades.</p>
          </div>
          <figure class="vc-about-bento-thumb">
            <img src="<?php echo htmlspecialchars($aboutPageMedia['secondary']['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($aboutPageMedia['secondary']['alt'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" style="object-position: <?php echo htmlspecialchars($aboutPageMedia['secondary']['pos'], ENT_QUOTES, 'UTF-8'); ?>;">
          </figure>
        </div>
      </div>

      <div class="vc-about-metrics-bar" role="list" aria-label="Operational Benchmarks">
        <div class="vc-about-metric" role="listitem">
          <strong class="vc-about-metric-num">99.4%</strong>
          <span class="vc-about-metric-label">ASTM Batch Compliance</span>
        </div>
        <div class="vc-about-metric" role="listitem">
          <strong class="vc-about-metric-num">3 Feedstocks</strong>
          <span class="vc-about-metric-label">Wood, Coconut-Shell &amp; Coal</span>
        </div>
        <div class="vc-about-metric" role="listitem">
          <strong class="vc-about-metric-num">850–1,100</strong>
          <span class="vc-about-metric-label">Iodine Number Range (mg/g)</span>
        </div>
        <div class="vc-about-metric" role="listitem">
          <strong class="vc-about-metric-num">360&deg;</strong>
          <span class="vc-about-metric-label">Kiln-to-Media Integration</span>
        </div>
      </div>

      <!-- 3. Industrial Capabilities & Quality Grid -->
      <div class="vc-about-capabilities">
        <article class="vc-about-cap-card">
          <div class="vc-about-cap-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
            </svg>
          </div>
          <h3>Rotary Kiln &amp; Furnace Systems</h3>
          <p>Custom-built rotary activation kilns and multi-zone thermal furnaces engineered for controlled residence time, high heat recovery, and minimal emissions.</p>
        </article>

        <article class="vc-about-cap-card">
          <div class="vc-about-cap-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polygon points="12 2 2 7 12 12 22 7 12 2" />
              <polyline points="2 17 12 22 22 17" />
              <polyline points="2 12 12 17 22 12" />
            </svg>
          </div>
          <h3>Precision Media Grading</h3>
          <p>Targeted microporous and mesoporous distributions across PAC, GAC, and extruded pellets, custom-screened for liquid, gas-phase, and catalytic adsorption.</p>
        </article>

        <article class="vc-about-cap-card">
          <div class="vc-about-cap-icon" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
              <path d="m9 12 2 2 4-4" />
            </svg>
          </div>
          <h3>Verified ASTM Laboratory QA</h3>
          <p>Every production lot undergoes rigorous testing for iodine adsorption, ball-pan hardness, moisture, apparent density, and ash purity before dispatch.</p>
        </article>
      </div>

      <div class="vc-about-actions">
        <a href="products.php" class="btn-default btn-dark">
          Explore Carbon Grades
          <span class="btn-arrow-box" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14" />
              <path d="m12 5 7 7-7 7" />
            </svg>
          </span>
        </a>
        <a href="infrastructure.php" class="btn-default btn-outline-dark">
          View Kiln Infrastructure
          <span class="btn-arrow-box" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14" />
              <path d="m12 5 7 7-7 7" />
            </svg>
          </span>
        </a>
      </div>
    </div>
  </section>

  <section class="bg-section dark-section section-pad reveal">
    <div class="container">
      <div class="section-title-center">
        <span class="section-eyebrow">Our Pillars</span>
        <h2 class="section-heading">Built on <span class="accent-text">engineering rigor</span></h2>
      </div>
      <div class="products-grid-3">
        <div class="linex-card">
          <div class="linex-card-top">
            <div class="linex-card-head"><span class="card-num">01.</span></div>
            <h3>Material Expertise</h3>
            <p>Deep domain mastery in wood-based, coconut-shell, and coal-based activated carbon adsorption kinetics.</p>
          </div>
        </div>
        <div class="linex-card">
          <div class="linex-card-top">
            <div class="linex-card-head"><span class="card-num">02.</span></div>
            <h3>Kiln Fabrication</h3>
            <p>Turnkey rotary kilns and multi-zone activation furnaces engineered for thermal efficiency and low emissions.</p>
          </div>
        </div>
        <div class="linex-card">
          <div class="linex-card-top">
            <div class="linex-card-head"><span class="card-num">03.</span></div>
            <h3>Global Sustainability</h3>
            <p>Supporting municipal water, clean air, and industrial remediation with reactivable carbon media.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>