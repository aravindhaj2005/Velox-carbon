<?php
$pageTitle = 'Products — Velox Carbon Activated Carbon Grades';
$pageDescription = 'Explore Powdered (PAC), Granular (GAC), and Extruded Pellet (EAC) activated carbon grades manufactured by Velox Carbon.';
$currentPage = 'products';
require_once __DIR__ . '/Layout/header.php';
require_once __DIR__ . '/Layout/product-specs.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg" style="background-image: url('assets/images/hero/granular-carbon.jpg');"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Products</span></div>
        <h1 class="section-heading" style="color: #fff;">Activated Carbon <span class="accent-text">Product Portfolio</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          High-surface-area wood, coconut-shell, and coal-based activated carbon engineered for liquid and vapor-phase purification.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad reveal">
    <div class="container">
      <div class="products-grid-3">
        <article class="linex-card" style="border: 1px solid var(--divider-color);">
          <div class="linex-card-top">
            <div class="linex-card-head"><span class="card-num">PAC &middot; 01</span></div>
            <h3>Powdered Activated Carbon</h3>
            <p>Ultra-fine <?php echo htmlspecialchars($productParticleSizes['pac'], ENT_QUOTES, 'UTF-8'); ?> carbon for rapid batch dosing, decolorization, and trace organic removal.</p>
          </div>
          <div class="linex-card-body">
            <div class="linex-card-media"><img src="assets/images/products/powdered-carbon-white.webp" alt="Powdered Activated Carbon"></div>
            <ul class="card-spec-list">
              <li>Iodine Number: 900&ndash;1150 mg/g</li>
              <li>Moisture: &le; 5%</li>
              <li>Wood &amp; Coal Feedstocks</li>
            </ul>
            <a href="powdered.php" class="readmore-btn">View PAC Specs &rarr;</a>
          </div>
        </article>

        <article class="linex-card" style="border: 1px solid var(--divider-color);">
          <div class="linex-card-top">
            <div class="linex-card-head"><span class="card-num">GAC &middot; 02</span></div>
            <h3>Granular Activated Carbon</h3>
            <p>High-hardness granular media (<?php echo htmlspecialchars($productParticleSizes['gac'], ENT_QUOTES, 'UTF-8'); ?>) for fixed-bed water and air filtration columns.</p>
          </div>
          <div class="linex-card-body">
            <div class="linex-card-media"><img src="assets/images/products/granular-carbon-white.webp" alt="Granular Activated Carbon"></div>
            <ul class="card-spec-list">
              <li>Hardness: &ge; 95%</li>
              <li>Iodine Number: 950&ndash;1150 mg/g</li>
              <li>Acid-Washed Grades Available</li>
            </ul>
            <a href="granular.php" class="readmore-btn">View GAC Specs &rarr;</a>
          </div>
        </article>

        <article class="linex-card" style="border: 1px solid var(--divider-color);">
          <div class="linex-card-top">
            <div class="linex-card-head"><span class="card-num">EAC &middot; 03</span></div>
            <h3>Pellet Activated Carbon</h3>
            <p>Extruded <?php echo htmlspecialchars($productParticleSizes['eac'], ENT_QUOTES, 'UTF-8'); ?> cylindrical pellets delivering low pressure drop in gas-phase and VOC scrubbers.</p>
          </div>
          <div class="linex-card-body">
            <div class="linex-card-media"><img src="assets/images/products/pellet-carbon-white.webp" alt="Pellet Activated Carbon"></div>
            <ul class="card-spec-list">
              <li>CTC Activity: 55% &ndash; 70%</li>
              <li>Crush Strength: High</li>
              <li>Impregnated H2S / NH3 Grades</li>
            </ul>
            <a href="pellet.php" class="readmore-btn">View Pellet Specs &rarr;</a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="section-pad vc-std-specs-section reveal" id="standard-specifications">
    <div class="container">
      <div class="section-title-center vc-std-specs-head">
        <span class="section-eyebrow">Detailed Product Metrics</span>
        <h2 class="section-heading">Standard <span class="accent-text">Specifications</span></h2>
        <p class="section-lead">Technical properties and specified limits based on standard test methods</p>
      </div>

      <div class="vc-std-specs-card" role="region" aria-label="Comparative Standard Specifications Graph">
        <!-- Legend -->
        <div class="vc-spec-legend">
          <div class="vc-spec-legend-title">Grade Comparison Key</div>
          <div class="vc-spec-legend-items">
            <span class="vc-legend-item"><span class="vc-legend-dot is-pac" aria-hidden="true"></span>Powdered (PAC)</span>
            <span class="vc-legend-item"><span class="vc-legend-dot is-gac" aria-hidden="true"></span>Granular (GAC)</span>
            <span class="vc-legend-item"><span class="vc-legend-dot is-eac" aria-hidden="true"></span>Extruded Pellets (EAC)</span>
          </div>
        </div>

        <!-- 1. Particle Size (mm) — Scale: 0 to 5 mm -->
        <div class="vc-cmp-row">
          <div class="vc-cmp-param">
            <strong>Particle Size (mm)</strong>
            <span>ASTM D2862 / Calibrated Die</span>
          </div>
          <div class="vc-cmp-bars">
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-pac">PAC</span>
              <div class="vc-cmp-track">
                <span class="vc-bar-pin is-mm is-pac" style="left: 40%;"><span class="vc-bar-label">2 mm</span></span>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['pac']['particle_size'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-gac">GAC</span>
              <div class="vc-cmp-track">
                <span class="vc-bar-pin is-mm is-gac" style="left: 20%;"><span class="vc-bar-label">1 mm</span></span>
                <span class="vc-bar-pin is-mm is-gac" style="left: 40%;"><span class="vc-bar-label">2 mm</span></span>
                <span class="vc-bar-pin is-mm is-gac" style="left: 80%;"><span class="vc-bar-label">4 mm</span></span>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['gac']['particle_size'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-eac">EAC</span>
              <div class="vc-cmp-track">
                <span class="vc-bar-pin is-mm is-eac" style="left: 60%;"><span class="vc-bar-label">3 mm</span></span>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['eac']['particle_size'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-axis-wrap" aria-hidden="true">
              <div class="vc-cmp-axis"><span>0 mm</span><span>2.5 mm</span><span>5 mm</span></div>
            </div>
          </div>
        </div>

        <!-- 2. Iodine Number — Scale: 850 to 1200 mg/g -->
        <div class="vc-cmp-row">
          <div class="vc-cmp-param">
            <strong>Iodine Number</strong>
            <span>ASTM D4607 &middot; Range: 850&ndash;1200 mg/g</span>
          </div>
          <div class="vc-cmp-bars">
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-pac">PAC</span>
              <div class="vc-cmp-track">
                <div class="vc-cmp-fill is-pac" style="left: 14.3%; width: 71.4%;">
                  <span class="vc-bar-pin is-start"><span class="vc-bar-label">Min 900</span></span>
                  <span class="vc-bar-pin is-end"><span class="vc-bar-label">Max 1150</span></span>
                </div>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['pac']['iodine_unit'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-gac">GAC</span>
              <div class="vc-cmp-track">
                <div class="vc-cmp-fill is-gac" style="left: 28.6%; width: 57.1%;">
                  <span class="vc-bar-pin is-start"><span class="vc-bar-label">Min 950</span></span>
                  <span class="vc-bar-pin is-end"><span class="vc-bar-label">Max 1150</span></span>
                </div>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['gac']['iodine_unit'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-eac">EAC</span>
              <div class="vc-cmp-track">
                <div class="vc-cmp-fill is-eac" style="left: 14.3%; width: 57.1%;">
                  <span class="vc-bar-pin is-start"><span class="vc-bar-label">Min 900</span></span>
                  <span class="vc-bar-pin is-end"><span class="vc-bar-label">Max 1100</span></span>
                </div>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['eac']['iodine_unit'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-axis-wrap" aria-hidden="true">
              <div class="vc-cmp-axis"><span>850 mg/g</span><span>1025 mg/g</span><span>1200 mg/g</span></div>
            </div>
          </div>
        </div>

        <!-- 3. Apparent Density — Scale: 0.35 to 0.60 g/cc -->
        <div class="vc-cmp-row">
          <div class="vc-cmp-param">
            <strong>Apparent Density</strong>
            <span>ASTM D2854 &middot; Scale: 0.35&ndash;0.60 g/cc</span>
          </div>
          <div class="vc-cmp-bars">
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-pac">PAC</span>
              <div class="vc-cmp-track">
                <div class="vc-cmp-fill is-pac" style="left: 12%; width: 40%;">
                  <span class="vc-bar-pin is-start"><span class="vc-bar-label">Min 0.38</span></span>
                  <span class="vc-bar-pin is-end"><span class="vc-bar-label">Max 0.48</span></span>
                </div>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['pac']['apparent_density_unit'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-gac">GAC</span>
              <div class="vc-cmp-track">
                <div class="vc-cmp-fill is-gac" style="left: 40%; width: 36%;">
                  <span class="vc-bar-pin is-start"><span class="vc-bar-label">Min 0.45</span></span>
                  <span class="vc-bar-pin is-end"><span class="vc-bar-label">Max 0.54</span></span>
                </div>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['gac']['apparent_density_unit'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-eac">EAC</span>
              <div class="vc-cmp-track">
                <div class="vc-cmp-fill is-eac" style="left: 44%; width: 36%;">
                  <span class="vc-bar-pin is-start"><span class="vc-bar-label">Min 0.46</span></span>
                  <span class="vc-bar-pin is-end"><span class="vc-bar-label">Max 0.55</span></span>
                </div>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['eac']['apparent_density_unit'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-axis-wrap" aria-hidden="true">
              <div class="vc-cmp-axis"><span>0.35 g/cc</span><span>0.475 g/cc</span><span>0.60 g/cc</span></div>
            </div>
          </div>
        </div>

        <!-- 4. Ash Content — Scale: 0 to 6.0% -->
        <div class="vc-cmp-row">
          <div class="vc-cmp-param">
            <strong>Ash Content</strong>
            <span>Max Limit &middot; Scale: 0&ndash;6.0%</span>
          </div>
          <div class="vc-cmp-bars">
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-pac">PAC</span>
              <div class="vc-cmp-track">
                <div class="vc-cmp-fill is-pac is-limit-max" style="left: 0%; width: 83.3%;">
                  <span class="vc-bar-limit-label">Max 5.0%</span>
                </div>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['pac']['ash_total'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-gac">GAC</span>
              <div class="vc-cmp-track">
                <div class="vc-cmp-fill is-gac is-limit-max" style="left: 0%; width: 66.7%;">
                  <span class="vc-bar-limit-label">Max 4.0%</span>
                </div>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['gac']['ash_total'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-bar-item">
              <span class="vc-grade-tag is-eac">EAC</span>
              <div class="vc-cmp-track">
                <div class="vc-cmp-fill is-eac is-limit-max" style="left: 0%; width: 83.3%;">
                  <span class="vc-bar-limit-label">Max 5.0%</span>
                </div>
              </div>
              <span class="vc-cmp-val"><?php echo htmlspecialchars($productSpecs['eac']['ash_total'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <div class="vc-cmp-axis-wrap" aria-hidden="true">
              <div class="vc-cmp-axis"><span>0%</span><span>3%</span><span>6%</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>