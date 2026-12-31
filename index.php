<?php
$pageTitle = 'Velox Carbon Private Limited — Industrial Activated Carbon & Kiln Engineering';
$pageDescription = 'Manufacturing, supply, and distribution of wood and coal-based granular, powdered, and extruded pellet activated carbon solutions and rotary activation kilns.';
$currentPage = 'home';
$headerOverlay = true;
$loadHeroSlider = true;
$loadApplicationsSlider = true;

require_once __DIR__ . '/Layout/header.php';
require_once __DIR__ . '/Layout/about-media.php';
require_once __DIR__ . '/Layout/product-specs.php';
?>

<main>

  <!-- =====================================================================
       1. HERO SECTION (SPLIT-LAYOUT PRODUCT SHOWCASE SLIDER)
       ===================================================================== -->
  <div class="hero-wrapper">
    <section class="hero bg-section dark-section" id="home">

      <!-- Subtle Ambient Dark Backdrop -->
      <div class="hero-image-slider" aria-hidden="true">
        <div class="hero-slide-layer is-active" style="background-image: url('assets/images/hero/granular-carbon.jpg');"></div>
        <div class="hero-slide-layer" style="background-image: url('assets/images/hero/powdered-carbon.png');"></div>
        <div class="hero-slide-layer" style="background-image: url('assets/images/hero/extruded-pellets.png');"></div>
      </div>
      <div class="hero-overlay" aria-hidden="true"></div>

      <!-- Split-Layout Hero Content: Left Text Stage + Right Product Card Stage -->
      <div class="container hero-content-container">
        <div class="hero-two-col">
          <div class="hero-static-content">

            <!-- STATIC: Company Identity Badge (Never Moves or Fades) -->
            <div class="hero-pill" id="heroBadge">
              <span class="hero-pill-dot" aria-hidden="true"></span>
              <span>VELOX CARBON PRIVATE LIMITED &ndash; ISO-GRADE MEDIA</span>
            </div>

            <!-- Synchronized Heading & Description Stage -->
            <div class="hero-dynamic-text" aria-live="polite">
              <div class="hero-text-slide is-active" data-slide="0">
                <h1>High-hardness granular carbon for continuous filtration</h1>
                <p class="hero-desc">
                  Abrasion-resistant granular activated carbon (GAC) engineered for fixed-bed municipal water
                  purification, industrial filtration, and environmental applications.
                </p>
              </div>

              <div class="hero-text-slide" data-slide="1">
                <h1>Advanced purification with powdered carbon</h1>
                <p class="hero-desc">
                  High-performance powdered activated carbon (PAC) solutions for rapid liquid-phase
                  decolorization, industrial processing, and water treatment.
                </p>
              </div>

              <div class="hero-text-slide" data-slide="2">
                <h1>Precision engineered extruded carbon pellets</h1>
                <p class="hero-desc">
                  Uniform cylindrical extruded activated carbon (EAC) designed for low pressure drop in
                  gas treatment, air filtration, and industrial scrubbing.
                </p>
              </div>
            </div>

            <!-- STATIC: CTA Buttons (Permanently Stationary) -->
            <div class="hero-actions" id="heroActions">
              <a href="products.php" class="btn-default">
                Explore Carbon Grades
                <span class="btn-arrow-box" aria-hidden="true">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                  </svg>
                </span>
              </a>

              <a href="#applications" class="btn-default btn-light">
                View Applications
                <span class="btn-arrow-box" aria-hidden="true">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                  </svg>
                </span>
              </a>
            </div>

          </div>

          <!-- Right Column: Light Product Presentation Card Stage (All 3 Slides) -->
          <div class="hero-card-stage">

            <!-- Slide 01: Granular Activated Carbon -->
            <article class="hero-product-card is-active" data-slide="0" aria-label="Granular Activated Carbon Showcase">
              <!-- 3D White Display Platform (Top + Front-Left + Side-Right Faces) -->
              <div class="hero-card-plinth" aria-hidden="true">
                <svg viewBox="0 0 600 460" preserveAspectRatio="none">
                  <defs>
                    <linearGradient id="plinthTopGrad1" x1="0" y1="0.4" x2="1" y2="0.8">
                      <stop offset="0%" stop-color="#FCFCFD" />
                      <stop offset="55%" stop-color="#FFFFFF" />
                      <stop offset="100%" stop-color="#F3F5F7" />
                    </linearGradient>
                    <linearGradient id="plinthFrontGrad1" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#ECEEF2" />
                      <stop offset="75%" stop-color="#E4E7EC" />
                      <stop offset="100%" stop-color="#D7DBE2" />
                    </linearGradient>
                    <linearGradient id="plinthSideGrad1" x1="0" y1="0" x2="1" y2="1">
                      <stop offset="0%" stop-color="#D9DDE3" />
                      <stop offset="100%" stop-color="#C8CDD5" />
                    </linearGradient>
                    <radialGradient id="pileContactShadow1" cx="50%" cy="50%" r="50%">
                      <stop offset="0%" stop-color="rgba(1, 2, 5, 0.24)" />
                      <stop offset="65%" stop-color="rgba(1, 2, 5, 0.08)" />
                      <stop offset="100%" stop-color="rgba(1, 2, 5, 0)" />
                    </radialGradient>
                  </defs>
                  <polygon points="0,240 280,214 600,224 600,326 342,396 0,304" fill="url(#plinthTopGrad1)" />
                  <polygon points="0,304 342,396 342,460 0,460" fill="url(#plinthFrontGrad1)" />
                  <polygon points="342,396 600,326 600,460 342,460" fill="url(#plinthSideGrad1)" />
                  <polyline points="0,304 342,396 600,326" fill="none" stroke="rgba(255, 255, 255, 0.96)" stroke-width="2" />
                  <line x1="342" y1="396" x2="342" y2="460" stroke="rgba(1, 2, 5, 0.08)" stroke-width="1.2" />
                  <ellipse cx="288" cy="346" rx="188" ry="26" fill="url(#pileContactShadow1)" />
                </svg>
              </div>

              <!-- Laboratory Glass Beaker Behind Carbon Pile -->
              <div class="hero-card-beaker" aria-hidden="true">
                <svg viewBox="0 0 150 185" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <ellipse cx="75" cy="166" rx="52" ry="11" fill="rgba(1,2,5,0.12)" />
                  <path d="M22 24 C17 24 14 27 18 31 L24 38 L24 156 C24 166 47 173 75 173 C103 173 126 166 126 156 L126 30 C130 27 128 24 122 24 Z" fill="rgba(255,255,255,0.48)" stroke="rgba(1,2,5,0.22)" stroke-width="1.6" />
                  <!-- Carbon Fill Inside Beaker (Granular) -->
                  <path d="M27 78 Q75 70 123 78 L123 154 C123 163 101 169 75 169 C49 169 27 163 27 154 Z" fill="#1E2125" />
                  <path d="M27 78 Q50 72 75 75 Q100 72 123 78 Q98 84 75 82 Q52 84 27 78 Z" fill="#32363C" />
                  <g fill="#121417" opacity="0.75">
                    <circle cx="42" cy="96" r="3.2" /><circle cx="58" cy="104" r="2.8" /><circle cx="76" cy="94" r="3.5" /><circle cx="94" cy="102" r="3" /><circle cx="109" cy="95" r="2.6" />
                    <circle cx="49" cy="120" r="3.4" /><circle cx="67" cy="128" r="2.9" /><circle cx="88" cy="119" r="3.6" /><circle cx="105" cy="126" r="3.1" /><circle cx="40" cy="142" r="3" />
                    <circle cx="62" cy="148" r="3.5" /><circle cx="82" cy="144" r="2.8" /><circle cx="102" cy="149" r="3.2" />
                  </g>
                  <!-- Glass Rim & Specular Highlights -->
                  <ellipse cx="75" cy="24" rx="51" ry="8.5" fill="rgba(255,255,255,0.45)" stroke="rgba(1,2,5,0.24)" stroke-width="1.5" />
                  <path d="M34 42 L34 152" stroke="rgba(255,255,255,0.78)" stroke-width="4" stroke-linecap="round" />
                  <path d="M114 42 L114 148" stroke="rgba(255,255,255,0.45)" stroke-width="2.5" stroke-linecap="round" />
                  <path d="M92 58 H106 M96 76 H106 M92 94 H106 M96 112 H106 M92 130 H106" stroke="rgba(255,255,255,0.45)" stroke-width="1.2" stroke-linecap="round" />
                </svg>
              </div>

              <!-- Real Carbon Pile Image Sitting on White Platform -->
              <div class="hero-card-media">
                <img src="assets/images/products/hero-granular.png" alt="Granular Activated Carbon pile on white display platform">
              </div>

              <!-- Header + Features + Precision Callout Line -->
              <header class="hero-card-header">
                <h2>01 &middot; GRANULAR ACTIVATED CARBON</h2>
                <p class="hero-card-subtitle">ISO-GRADE FILTRATION MEDIA</p>
              </header>

              <ul class="hero-card-features">
                <li><span class="hero-card-check" aria-hidden="true">&#10003;</span> High Hardness</li>
                <li><span class="hero-card-check" aria-hidden="true">&#10003;</span> Particle Size (mm): <?php echo htmlspecialchars($productParticleSizes['gac'], ENT_QUOTES, 'UTF-8'); ?></li>
                <li><span class="hero-card-check" aria-hidden="true">&#10003;</span> Continuous Adsorption</li>
              </ul>

              <svg class="hero-card-callout-svg" viewBox="0 0 600 460" fill="none" aria-hidden="true">
                <polyline points="170,104 260,104 292,174" stroke="#1D2227" stroke-width="1.25" />
                <circle cx="292" cy="174" r="3" fill="#1D2227" />
              </svg>

              <footer class="hero-card-specs">
                <span>Surface Area: &gt;1000 m&sup2;/g</span>
                <span>Low Attrition</span>
                <span>Water &amp; Industrial Purification</span>
              </footer>
            </article>

            <!-- Slide 02: Powdered Activated Carbon -->
            <article class="hero-product-card" data-slide="1" aria-label="Powdered Activated Carbon Showcase">
              <div class="hero-card-plinth" aria-hidden="true">
                <svg viewBox="0 0 600 460" preserveAspectRatio="none">
                  <defs>
                    <linearGradient id="plinthTopGrad2" x1="0" y1="0.4" x2="1" y2="0.8">
                      <stop offset="0%" stop-color="#FCFCFD" />
                      <stop offset="55%" stop-color="#FFFFFF" />
                      <stop offset="100%" stop-color="#F3F5F7" />
                    </linearGradient>
                    <linearGradient id="plinthFrontGrad2" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#ECEEF2" />
                      <stop offset="75%" stop-color="#E4E7EC" />
                      <stop offset="100%" stop-color="#D7DBE2" />
                    </linearGradient>
                    <linearGradient id="plinthSideGrad2" x1="0" y1="0" x2="1" y2="1">
                      <stop offset="0%" stop-color="#D9DDE3" />
                      <stop offset="100%" stop-color="#C8CDD5" />
                    </linearGradient>
                    <radialGradient id="pileContactShadow2" cx="50%" cy="50%" r="50%">
                      <stop offset="0%" stop-color="rgba(1, 2, 5, 0.24)" />
                      <stop offset="65%" stop-color="rgba(1, 2, 5, 0.08)" />
                      <stop offset="100%" stop-color="rgba(1, 2, 5, 0)" />
                    </radialGradient>
                  </defs>
                  <polygon points="0,240 280,214 600,224 600,326 342,396 0,304" fill="url(#plinthTopGrad2)" />
                  <polygon points="0,304 342,396 342,460 0,460" fill="url(#plinthFrontGrad2)" />
                  <polygon points="342,396 600,326 600,460 342,460" fill="url(#plinthSideGrad2)" />
                  <polyline points="0,304 342,396 600,326" fill="none" stroke="rgba(255, 255, 255, 0.96)" stroke-width="2" />
                  <line x1="342" y1="396" x2="342" y2="460" stroke="rgba(1, 2, 5, 0.08)" stroke-width="1.2" />
                  <ellipse cx="288" cy="346" rx="188" ry="26" fill="url(#pileContactShadow2)" />
                </svg>
              </div>

              <div class="hero-card-beaker" aria-hidden="true">
                <svg viewBox="0 0 150 185" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <ellipse cx="75" cy="166" rx="52" ry="11" fill="rgba(1,2,5,0.12)" />
                  <path d="M22 24 C17 24 14 27 18 31 L24 38 L24 156 C24 166 47 173 75 173 C103 173 126 166 126 156 L126 30 C130 27 128 24 122 24 Z" fill="rgba(255,255,255,0.48)" stroke="rgba(1,2,5,0.22)" stroke-width="1.6" />
                  <!-- Carbon Fill Inside Beaker (Fine Powder) -->
                  <path d="M27 80 Q75 74 123 80 L123 154 C123 163 101 169 75 169 C49 169 27 163 27 154 Z" fill="#181A1D" />
                  <path d="M27 80 Q75 73 123 80 Q75 86 27 80 Z" fill="#2A2D32" />
                  <ellipse cx="75" cy="24" rx="51" ry="8.5" fill="rgba(255,255,255,0.45)" stroke="rgba(1,2,5,0.24)" stroke-width="1.5" />
                  <path d="M34 42 L34 152" stroke="rgba(255,255,255,0.78)" stroke-width="4" stroke-linecap="round" />
                  <path d="M114 42 L114 148" stroke="rgba(255,255,255,0.45)" stroke-width="2.5" stroke-linecap="round" />
                  <path d="M92 58 H106 M96 76 H106 M92 94 H106 M96 112 H106 M92 130 H106" stroke="rgba(255,255,255,0.45)" stroke-width="1.2" stroke-linecap="round" />
                </svg>
              </div>

              <div class="hero-card-media">
                <img src="assets/images/products/hero-powdered.png" alt="Powdered Activated Carbon pile on white display platform">
              </div>

              <header class="hero-card-header">
                <h2>02 &middot; POWDERED ACTIVATED CARBON</h2>
                <p class="hero-card-subtitle">HIGH-SURFACE LIQUID ADSORBENT</p>
              </header>

              <ul class="hero-card-features">
                <li><span class="hero-card-check" aria-hidden="true">&#10003;</span> Rapid Decolorization</li>
                <li><span class="hero-card-check" aria-hidden="true">&#10003;</span> Particle Size (mm): <?php echo htmlspecialchars($productParticleSizes['pac'], ENT_QUOTES, 'UTF-8'); ?></li>
                <li><span class="hero-card-check" aria-hidden="true">&#10003;</span> Fast Dosing Kinetics</li>
              </ul>

              <svg class="hero-card-callout-svg" viewBox="0 0 600 460" fill="none" aria-hidden="true">
                <polyline points="196,104 268,104 294,174" stroke="#1D2227" stroke-width="1.25" />
                <circle cx="294" cy="174" r="3" fill="#1D2227" />
              </svg>

              <footer class="hero-card-specs">
                <span>Iodine Value: 900&ndash;1150 mg/g</span>
                <span>Low Ash Purity</span>
                <span>Liquid &amp; Pharma Processing</span>
              </footer>
            </article>

            <!-- Slide 03: Extruded Carbon Pellets -->
            <article class="hero-product-card" data-slide="2" aria-label="Extruded Carbon Pellets Showcase">
              <div class="hero-card-plinth" aria-hidden="true">
                <svg viewBox="0 0 600 460" preserveAspectRatio="none">
                  <defs>
                    <linearGradient id="plinthTopGrad3" x1="0" y1="0.4" x2="1" y2="0.8">
                      <stop offset="0%" stop-color="#FCFCFD" />
                      <stop offset="55%" stop-color="#FFFFFF" />
                      <stop offset="100%" stop-color="#F3F5F7" />
                    </linearGradient>
                    <linearGradient id="plinthFrontGrad3" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="0%" stop-color="#ECEEF2" />
                      <stop offset="75%" stop-color="#E4E7EC" />
                      <stop offset="100%" stop-color="#D7DBE2" />
                    </linearGradient>
                    <linearGradient id="plinthSideGrad3" x1="0" y1="0" x2="1" y2="1">
                      <stop offset="0%" stop-color="#D9DDE3" />
                      <stop offset="100%" stop-color="#C8CDD5" />
                    </linearGradient>
                    <radialGradient id="pileContactShadow3" cx="50%" cy="50%" r="50%">
                      <stop offset="0%" stop-color="rgba(1, 2, 5, 0.24)" />
                      <stop offset="65%" stop-color="rgba(1, 2, 5, 0.08)" />
                      <stop offset="100%" stop-color="rgba(1, 2, 5, 0)" />
                    </radialGradient>
                  </defs>
                  <polygon points="0,240 280,214 600,224 600,326 342,396 0,304" fill="url(#plinthTopGrad3)" />
                  <polygon points="0,304 342,396 342,460 0,460" fill="url(#plinthFrontGrad3)" />
                  <polygon points="342,396 600,326 600,460 342,460" fill="url(#plinthSideGrad3)" />
                  <polyline points="0,304 342,396 600,326" fill="none" stroke="rgba(255, 255, 255, 0.96)" stroke-width="2" />
                  <line x1="342" y1="396" x2="342" y2="460" stroke="rgba(1, 2, 5, 0.08)" stroke-width="1.2" />
                  <ellipse cx="288" cy="346" rx="188" ry="26" fill="url(#pileContactShadow3)" />
                </svg>
              </div>

              <div class="hero-card-beaker" aria-hidden="true">
                <svg viewBox="0 0 150 185" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <ellipse cx="75" cy="166" rx="52" ry="11" fill="rgba(1,2,5,0.12)" />
                  <path d="M22 24 C17 24 14 27 18 31 L24 38 L24 156 C24 166 47 173 75 173 C103 173 126 166 126 156 L126 30 C130 27 128 24 122 24 Z" fill="rgba(255,255,255,0.48)" stroke="rgba(1,2,5,0.22)" stroke-width="1.6" />
                  <!-- Carbon Fill Inside Beaker (Extruded Pellets) -->
                  <path d="M27 78 Q75 72 123 78 L123 154 C123 163 101 169 75 169 C49 169 27 163 27 154 Z" fill="#1F2227" />
                  <g fill="#343940">
                    <rect x="36" y="88" width="12" height="5" rx="2.5" transform="rotate(-14 36 88)" />
                    <rect x="58" y="86" width="13" height="5" rx="2.5" transform="rotate(18 58 86)" />
                    <rect x="84" y="89" width="12" height="5" rx="2.5" transform="rotate(-22 84 89)" />
                    <rect x="102" y="87" width="12" height="5" rx="2.5" transform="rotate(12 102 87)" />
                    <rect x="44" y="108" width="13" height="5" rx="2.5" transform="rotate(24 44 108)" />
                    <rect x="70" y="106" width="12" height="5" rx="2.5" transform="rotate(-12 70 106)" />
                    <rect x="94" y="110" width="13" height="5" rx="2.5" transform="rotate(20 94 110)" />
                    <rect x="38" y="130" width="12" height="5" rx="2.5" transform="rotate(-18 38 130)" />
                    <rect x="64" y="128" width="13" height="5" rx="2.5" transform="rotate(15 64 128)" />
                    <rect x="88" y="132" width="12" height="5" rx="2.5" transform="rotate(-10 88 132)" />
                  </g>
                  <ellipse cx="75" cy="24" rx="51" ry="8.5" fill="rgba(255,255,255,0.45)" stroke="rgba(1,2,5,0.24)" stroke-width="1.5" />
                  <path d="M34 42 L34 152" stroke="rgba(255,255,255,0.78)" stroke-width="4" stroke-linecap="round" />
                  <path d="M114 42 L114 148" stroke="rgba(255,255,255,0.45)" stroke-width="2.5" stroke-linecap="round" />
                  <path d="M92 58 H106 M96 76 H106 M92 94 H106 M96 112 H106 M92 130 H106" stroke="rgba(255,255,255,0.45)" stroke-width="1.2" stroke-linecap="round" />
                </svg>
              </div>

              <div class="hero-card-media">
                <img src="assets/images/products/hero-pellets.png" alt="Extruded Carbon Pellets pile on white display platform">
              </div>

              <header class="hero-card-header">
                <h2>03 &middot; EXTRUDED CARBON PELLETS</h2>
                <p class="hero-card-subtitle">LOW-PRESSURE GAS &amp; VAPOR MEDIA</p>
              </header>

              <ul class="hero-card-features">
                <li><span class="hero-card-check" aria-hidden="true">&#10003;</span> Low Pressure Drop</li>
                <li><span class="hero-card-check" aria-hidden="true">&#10003;</span> Particle Size (mm): <?php echo htmlspecialchars($productParticleSizes['eac'], ENT_QUOTES, 'UTF-8'); ?></li>
                <li><span class="hero-card-check" aria-hidden="true">&#10003;</span> Uniform Cylindrical Shape</li>
              </ul>

              <svg class="hero-card-callout-svg" viewBox="0 0 600 460" fill="none" aria-hidden="true">
                <polyline points="190,104 264,104 292,174" stroke="#1D2227" stroke-width="1.25" />
                <circle cx="292" cy="174" r="3" fill="#1D2227" />
              </svg>

              <footer class="hero-card-specs">
                <span>Hardness: &ge;97%</span>
                <span>High Dust-Free Strength</span>
                <span>Air &amp; Biogas Scrubbing</span>
              </footer>
            </article>

          </div>
        </div>
      </div>

      <!-- Lower Three-Quarter Pill Slider Navigation -->
      <div class="container hero-slider-navigation">
        <div class="hero-selector-dock" role="tablist" aria-label="Activated Carbon Product Showcase">
          <button class="selector-arrow" id="prevProduct" type="button" aria-label="Previous slide">&lsaquo;</button>

          <div class="selector-items">
            <button class="selector-item is-active" data-index="0" type="button" role="tab" aria-selected="true">
              <span class="selector-dot" aria-hidden="true"></span>
              <span class="selector-label">01 &middot; Granular Carbon</span>
            </button>
            <button class="selector-item" data-index="1" type="button" role="tab" aria-selected="false">
              <span class="selector-dot" aria-hidden="true"></span>
              <span class="selector-label">02 &middot; Powdered Carbon</span>
            </button>
            <button class="selector-item" data-index="2" type="button" role="tab" aria-selected="false">
              <span class="selector-dot" aria-hidden="true"></span>
              <span class="selector-label">03 &middot; Extruded Pellets</span>
            </button>
          </div>

          <button class="selector-arrow" id="nextProduct" type="button" aria-label="Next slide">&rsaquo;</button>
        </div>
      </div>

    </section>
  </div>

  <!-- =====================================================================
       2. GREEN SCROLLING TEXT STRIP
       ===================================================================== -->
  <!-- <section class="scrolling-ticker bg-section" aria-label="Core Capabilities">
    <div class="ticker-track">
      <div class="ticker-group">
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Granular Activated Carbon</span>
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Powdered Activated Carbon</span>
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Extruded Carbon Pellets</span>
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Rotary Kiln Manufacturing</span>
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Pure Water Filtration</span>
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Clean Air Solutions</span>
      </div>
      <div class="ticker-group" aria-hidden="true">
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Granular Activated Carbon</span>
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Powdered Activated Carbon</span>
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Extruded Carbon Pellets</span>
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Rotary Kiln Manufacturing</span>
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Pure Water Filtration</span>
        <span class="ticker-item"><span class="ticker-spark">&#10022;</span> Clean Air Solutions</span>
      </div>
    </div>
  </section> -->

  <!-- =====================================================================
       3. ABOUT US SECTION (OVERLAPPING COLLAGE + METRICS)
       ===================================================================== -->
  <section class="section-pad reveal" id="about">
    <div class="container">
      <div class="about-grid">

        <!-- Left Collage -->
        <div class="about-collage">
          <div class="about-img-main">
            <img src="<?php echo htmlspecialchars($homeAboutMedia['main']['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($homeAboutMedia['main']['alt'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" style="object-position: <?php echo htmlspecialchars($homeAboutMedia['main']['pos'], ENT_QUOTES, 'UTF-8'); ?>;">
          </div>
          <div class="about-img-sub">
            <img src="<?php echo htmlspecialchars($homeAboutMedia['secondary']['src'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($homeAboutMedia['secondary']['alt'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" style="object-position: <?php echo htmlspecialchars($homeAboutMedia['secondary']['pos'], ENT_QUOTES, 'UTF-8'); ?>;">
          </div>
          <div class="about-badge-float">
            <strong>100%</strong>
            <span>Wood &amp; Coal-Based Custom Activation Grades</span>
          </div>
        </div>

        <!-- Right Content -->
        <div>
          <span class="section-eyebrow">About Velox Carbon</span>
          <h2 class="section-heading">
            Precision carbon media &amp; <span class="accent-text">kiln technology</span> built for industry
          </h2>
          <p class="section-lead" style="margin-top: 18px;">
            A manufacturing company focused on industrial materials, specifically distributing wood and coal-based
            activated carbon. Velox Carbon, formerly known as Gobar Tesco Carbon Offsetting Private Limited, has
            evolved into a specialized venture focused on manufacturing kilns and furnaces for activated carbon production.
          </p>

          <div class="about-split-list">
            <ul class="check-list">
              <li>
                <span class="check-icon">&#10003;</span>
                <span>Wood, coconut-shell &amp; coal-based carbon grades</span>
              </li>
              <li>
                <span class="check-icon">&#10003;</span>
                <span>In-house rotary kilns &amp; thermal activation furnaces</span>
              </li>
              <li>
                <span class="check-icon">&#10003;</span>
                <span>Consistent iodine adsorption &amp; low-ash purity</span>
              </li>
              <li>
                <span class="check-icon">&#10003;</span>
                <span>Global B2B bulk supply &amp; custom mesh sizing</span>
              </li>
            </ul>

            <div class="about-rating-card">
              <strong>99.4%</strong>
              <p>Batch Purity &amp; ASTM Test Compliance Across Shipments</p>
            </div>
          </div>

          <!-- <div class="about-features-row">
            <div class="mini-feature">
              <div class="icon-box-sm" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
                </svg>
              </div>
              <div>
                <h4>Steam Activation</h4>
                <p>Controlled microporous structure for high-capacity adsorption.</p>
              </div>
            </div>

            <div class="mini-feature">
              <div class="icon-box-sm" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
              </div>
              <div>
                <h4>Certified Quality</h4>
                <p>Rigorous lab QA for moisture, hardness, and ash content.</p>
              </div>
            </div>
          </div> -->

          <div class="about-footer-row">
            <a href="about.php" class="btn-default btn-dark">
              Know More About Us
              <span class="btn-arrow-box" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 12h14" />
                  <path d="m12 5 7 7-7 7" />
                </svg>
              </span>
            </a>

            <!-- <div class="contact-inline">
              <div class="icon-box-sm" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg>
              </div>
              <div>
                <span>Engineering Desk</span>
                <strong>+91 422 245 6789</strong>
              </div>
            </div> -->
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =====================================================================
       4. PRODUCTS & GRADES SECTION (DARK FRAMED LINEX CARDS)
       ===================================================================== -->
  <section class="bg-section dark-section section-pad reveal" id="products">
    <div class="container">

      <div class="section-row">
        <div>
          <span class="section-eyebrow">Velox Carbon Products</span>
          <h2 class="section-heading">
            Engineered activated carbon <span class="accent-text">for every phase</span>
          </h2>
        </div>
        <div>
          <p class="section-lead" style="margin-bottom: 22px;">
            Three flagship morphologies precision-screened and thermally activated for liquid purification,
            vapor-phase scrubbing, and high-flow industrial reactors.
          </p>
          <a href="products.php" class="btn-default">
            Compare All Grades
            <span class="btn-arrow-box" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
              </svg>
            </span>
          </a>
        </div>
      </div>

      <div class="products-grid-3">

        <!-- Product 01: Powdered -->
        <article class="linex-card">
          <div class="linex-card-top">
            <div class="linex-card-head">
              <div class="icon-box-md" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="9" />
                  <circle cx="9" cy="10" r="1.5" fill="currentColor" />
                  <circle cx="14" cy="14" r="1.5" fill="currentColor" />
                  <circle cx="14" cy="9" r="1" fill="currentColor" />
                </svg>
              </div>
              <span class="card-num">01.</span>
            </div>
            <h3>Powdered Activated Carbon</h3>
            <p>Fine, high-surface-area adsorbent (PAC) engineered for rapid contaminant and color removal in liquid streams.</p>
          </div>

          <div class="linex-card-body">
            <div class="linex-card-media">
              <img src="assets/images/products/powdered-carbon-white.webp" alt="Powdered Activated Carbon" loading="lazy">
            </div>
            <ul class="card-spec-list">
              <li>Particle Size (mm): <?php echo htmlspecialchars($productParticleSizes['pac'], ENT_QUOTES, 'UTF-8'); ?></li>
              <li>Iodine Value: 900 &ndash; 1150 mg/g</li>
              <li>Ideal for dosing &amp; decolorization</li>
            </ul>
            <a href="powdered.php" class="readmore-btn">
              View Specifications
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                <path d="M7 17 17 7" />
                <path d="M7 7h10v10" />
              </svg>
            </a>
          </div>
        </article>

        <!-- Product 02: Granular -->
        <article class="linex-card">
          <div class="linex-card-top">
            <div class="linex-card-head">
              <div class="icon-box-md" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polygon points="12 2 20 7 20 17 12 22 4 17 4 7 12 2" />
                </svg>
              </div>
              <span class="card-num">02.</span>
            </div>
            <h3>Granular Activated Carbon</h3>
            <p>High-hardness filtration medium (GAC) built for continuous fixed-bed water and air purification columns.</p>
          </div>

          <div class="linex-card-body">
            <div class="linex-card-media">
              <img src="assets/images/products/granular-carbon-white.webp" alt="Granular Activated Carbon" loading="lazy">
            </div>
            <ul class="card-spec-list">
              <li>Particle Size (mm): <?php echo htmlspecialchars($productParticleSizes['gac'], ENT_QUOTES, 'UTF-8'); ?></li>
              <li>Hardness: &ge; 95% Abrasion Resistant</li>
              <li>Thermal reactivation compatible</li>
            </ul>
            <a href="granular.php" class="readmore-btn">
              View Specifications
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                <path d="M7 17 17 7" />
                <path d="M7 7h10v10" />
              </svg>
            </a>
          </div>
        </article>

        <!-- Product 03: Pellet -->
        <article class="linex-card">
          <div class="linex-card-top">
            <div class="linex-card-head">
              <div class="icon-box-md" aria-hidden="true">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="6" y="4" width="12" height="16" rx="4" />
                  <line x1="6" y1="10" x2="18" y2="10" />
                </svg>
              </div>
              <span class="card-num">03.</span>
            </div>
            <h3>Pellet Activated Carbon</h3>
            <p>Uniform cylindrical extruded carbon (EAC) offering ultra-low pressure drop for gas-phase and VOC scrubbing.</p>
          </div>

          <div class="linex-card-body">
            <div class="linex-card-media">
              <img src="assets/images/products/pellet-carbon-white.webp" alt="Pellet Activated Carbon" loading="lazy">
            </div>
            <ul class="card-spec-list">
              <li>Particle Size (mm): <?php echo htmlspecialchars($productParticleSizes['eac'], ENT_QUOTES, 'UTF-8'); ?></li>
              <li>CTC Adsorption: 55% &ndash; 70%</li>
              <li>Low dust &amp; high mechanical strength</li>
            </ul>
            <a href="pellet.php" class="readmore-btn">
              View Specifications
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                <path d="M7 17 17 7" />
                <path d="M7 7h10v10" />
              </svg>
            </a>
          </div>
        </article>

      </div>

      <!-- <p class="section-footer-note">
        Need custom impregnation or mesh grading? <span class="free-pill">Free</span> laboratory sample testing for qualified industrial buyers &mdash;
        <a href="contact.php" style="color: #94EA48; text-decoration: underline;">Request a sample kit</a>.
      </p> -->

    </div>
  </section>

  <!-- =====================================================================
       5. APPLICATIONS ARCH CAROUSEL (PRESERVED INTERACTIVE SLIDER)
       ===================================================================== -->
  <section class="bg-section applications-section reveal" id="applications" style="margin-top: 24px;">
    <div class="container">
      <div class="section-title-center">
        <span class="section-eyebrow">Industrial Applications</span>
        <h2 class="section-heading">
          Powering purification across <span class="accent-text">10+ global sectors</span>
        </h2>
        <p class="section-lead" style="margin-top: 14px;">
          Drag or step through our active industrial deployments—from municipal drinking water and clean air HVAC
          to gold recovery and food-grade decolorization.
        </p>
      </div>
    </div>

    <div class="slider-container">
      <div class="slider-motion-wrapper" id="sliderMotionWrapper">
        <div class="slider-track" id="sliderTrack">
          <div class="slide image-anim">
            <img src="assets/images/applications/app-industrial-filtration.webp" alt="Industrial Filtration" decoding="async" fetchpriority="high">
            <div class="slide-overlay">
              <h3 class="slide-title">Industrial Filtration</h3>
            </div>
          </div>
          <div class="slide image-anim">
            <img src="assets/images/applications/app-pure-water.webp" alt="Pure Water" decoding="async" fetchpriority="high">
            <div class="slide-overlay">
              <h3 class="slide-title">Pure Water</h3>
            </div>
          </div>
          <div class="slide image-anim">
            <img src="assets/images/applications/app-eco-remediation.webp" alt="Eco Remediation" decoding="async" fetchpriority="high">
            <div class="slide-overlay">
              <h3 class="slide-title">Eco Remediation</h3>
            </div>
          </div>
          <div class="slide image-anim">
            <img src="assets/images/applications/app-clean-air.webp" alt="Clean Air" decoding="async" fetchpriority="high">
            <div class="slide-overlay">
              <h3 class="slide-title">Clean Air</h3>
            </div>
          </div>
          <div class="slide image-anim">
            <img src="assets/images/applications/app-chemical-processing.webp" alt="Chemical Processing" decoding="async" fetchpriority="high" style="object-position: 28% center;">
            <div class="slide-overlay">
              <h3 class="slide-title">Chemical Processing</h3>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="slider-navigation">
      <button class="nav-btn" id="prev" type="button" aria-label="Previous application">&larr;</button>
      <span class="slide-counter" id="counter">01 / 10</span>
      <button class="nav-btn" id="next" type="button" aria-label="Next application">&rarr;</button>
    </div>

    <div class="app-quick-links">
      <a href="purewater.php" class="app-chip">Pure Water</a>
      <a href="cleanair.php" class="app-chip">Clean air</a>
      <a href="gasphase.php" class="app-chip">Gas Phase</a>
      <a href="foodandbeverage.php" class="app-chip">Food &amp; Beverage</a>
    </div>
  </section>

  <!-- =====================================================================
       6. WHY CHOOSE US & KEY METRICS
       ===================================================================== -->
  <section class="section-pad reveal" id="solutions">
    <div class="container">
      <div class="why-grid">

        <div>
          <span class="section-eyebrow">Why Choose Velox Carbon</span>
          <h2 class="section-heading" style="margin-bottom: 24px;">
            Kiln-to-bag control for <span class="accent-text">unmatched consistency</span>
          </h2>

          <div class="why-pills">
            <div class="why-pill is-dark"><span class="why-pill-dot"></span> Proprietary Rotary Kilns</div>
            <div class="why-pill"><span class="why-pill-dot"></span> High Iodine &amp; CTC Values</div>
            <div class="why-pill"><span class="why-pill-dot"></span> Low Ash &amp; Dust Control</div>
            <div class="why-pill is-dark"><span class="why-pill-dot"></span> Global Export Logistics</div>
          </div>

          <div class="stats-grid-2x2">
            <div class="stat-card is-dark">
              <div class="stat-num">12,000+</div>
              <div>
                <h4>Metric Tons / Year</h4>
                <p>Scalable annual activation capacity across wood and coal-based grades.</p>
              </div>
            </div>
            <div class="stat-card">
              <div class="stat-num">1,150</div>
              <div>
                <h4>Max Iodine Number (mg/g)</h4>
                <p>Deep micropore development for superior trace-contaminant capture.</p>
              </div>
            </div>
            <div class="stat-card">
              <div class="stat-num">98%</div>
              <div>
                <h4>On-Time Dispatch</h4>
                <p>Dedicated bulk jumbo-bag and 25 kg multi-wall packaging lines.</p>
              </div>
            </div>
            <div class="stat-card is-dark">
              <div class="stat-num">40+</div>
              <div>
                <h4>Industrial Partners</h4>
                <p>Trusted by municipal water boards, pharma, and chemical plants.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="why-visual-wrap">
          <img src="assets/images/applications/gasphase.webp" alt="Industrial Gas Phase Carbon Filtration Plant" loading="lazy">
          <div class="why-visual-caption">
            <strong>Turnkey Carbon &amp; Kiln Partner</strong>
            <span>From manufacturing activation furnaces to supplying ASTM-certified media worldwide.</span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- =====================================================================
       7. MANUFACTURING PROCESS (4-STEP LINEX CARDS)
       ===================================================================== -->
  <section class="bg-section section-pad reveal">
    <div class="container">
      <div class="section-title-center">
        <span class="section-eyebrow">Production Process</span>
        <h2 class="section-heading">
          How we engineer <span class="accent-text">high-porosity carbon</span>
        </h2>
      </div>

      <div class="process-grid">
        <div class="process-card">
          <div class="process-icon" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2L2 7l10 5 10-5-10-5z" />
              <path d="M2 17l10 5 10-5" />
              <path d="M2 12l10 5 10-5" />
            </svg>
          </div>
          <h3>Raw Material Selection</h3>
          <p>Sourcing low-ash hardwood, coconut shell, and bituminous coal feedstocks.</p>
          <span class="process-step-badge">01</span>
        </div>

        <div class="process-card">
          <div class="process-icon" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2c.5 4.5-3 6-3 10a5 5 0 0 0 10 0c0-4-3.5-5.5-3-10" />
            </svg>
          </div>
          <h3>Kiln Carbonization</h3>
          <p>Controlled pyrolysis in our custom-engineered rotary kilns to form char.</p>
          <span class="process-step-badge">02</span>
        </div>

        <div class="process-card">
          <div class="process-icon" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="9" />
              <path d="M12 7v5l3 3" />
            </svg>
          </div>
          <h3>Steam Activation</h3>
          <p>High-temperature steam oxidation at 850&deg;C&ndash;950&deg;C opens micropore networks.</p>
          <span class="process-step-badge">03</span>
        </div>

        <div class="process-card">
          <div class="process-icon" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 11l3 3L22 4" />
              <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
            </svg>
          </div>
          <h3>Screening &amp; Lab QA</h3>
          <p>Precision mesh grading, acid washing, and ASTM D2867 / D4607 certification.</p>
          <span class="process-step-badge">04</span>
        </div>
      </div>
    </div>
  </section>

  <!-- =====================================================================
       8. TECHNOLOGY & SUSTAINABILITY SPLIT
       ===================================================================== -->
  <section class="section-pad reveal">
    <div class="container">
      <div class="section-title-center">
        <span class="section-eyebrow">Technology &amp; Sustainability</span>
        <h2 class="section-heading">
          Built for circular <span class="accent-text">industrial performance</span>
        </h2>
      </div>

      <div class="features-split-grid">
        <div class="feature-panel">
          <div class="feature-card-light">
            <div>
              <div class="icon-box-md" style="margin-bottom: 20px;" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                </svg>
              </div>
              <h3 style="font-size: 22px; color: var(--primary-color); margin-bottom: 10px;">Custom Kiln &amp; Furnace Fabrication</h3>
              <p>We design, fabricate, and commission energy-efficient activation kilns with heat-recovery flue systems.</p>
            </div>
            <a href="infrastructure.php" class="readmore-btn" style="margin-top: 20px;">
              Explore Infrastructure
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                <path d="M7 17 17 7" />
                <path d="M7 7h10v10" />
              </svg>
            </a>
          </div>
          <div class="feature-photo">
            <img src="assets/images/products/factory-bg.jpg" alt="Rotary Kiln Manufacturing" loading="lazy">
          </div>
        </div>

        <div class="feature-panel">
          <div class="feature-card-dark">
            <div>
              <div class="feature-tags">
                <span class="feature-tag">Eco Remediation</span>
                <span class="feature-tag">Reactivation</span>
                <span class="feature-tag">Zero-Waste</span>
              </div>
              <h3 style="font-size: 22px; color: #FFFFFF; margin-bottom: 10px;">Sustainable Carbon Lifecycle</h3>
              <p style="color: var(--text-on-dark);">Biomass-derived feedstocks and thermal regeneration reduce industrial carbon footprints across water and air plants.</p>
            </div>
            <a href="purewater.php" class="readmore-btn" style="color: var(--accent-color); margin-top: 20px;">
              See Remediation Cases
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                <path d="M7 17 17 7" />
                <path d="M7 7h10v10" />
              </svg>
            </a>
          </div>
          <div class="feature-photo">
            <img src="assets/images/applications/purewater.webp" alt="Pure Water Carbon Filtration" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =====================================================================
       9. TESTIMONIALS (DARK SWIPER CAROUSEL)
       ===================================================================== -->
  <section class="bg-section dark-section section-pad reveal">
    <div class="container">
      <div class="testimonials-grid">
        <div>
          <span class="section-eyebrow">Client Trust</span>
          <h2 class="section-heading" style="margin-bottom: 18px;">
            Trusted by <span class="accent-text">industrial leaders</span> worldwide
          </h2>
          <p class="section-lead" style="margin-bottom: 28px;">
            Process engineers, municipal water utilities, and chemical manufacturers rely on Velox Carbon for
            consistent adsorption kinetics and dependable bulk delivery.
          </p>
          <a href="contact.php" class="btn-default">
            Become a Partner
            <span class="btn-arrow-box" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
              </svg>
            </span>
          </a>
        </div>

        <div>
          <div class="testimonial-viewport" aria-roledescription="carousel" aria-label="Client Testimonials">
            <div class="testimonial-track" id="testimonialTrack">
              <div class="testimonial-slide" aria-hidden="false">
                <div class="testimonial-card">
                  <div>
                    <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="testimonial-quote">
                      &ldquo;Switching our municipal filtration beds to Velox Carbon 8x30 GAC reduced backwash frequency
                      by 22% while consistently hitting our TOC removal targets.&rdquo;
                    </p>
                  </div>
                  <div class="testimonial-author">
                    <div class="testimonial-person">
                      <img class="testimonial-avatar" src="assets/images/testimonials/rajesh-menon.jpg" alt="Rajesh Menon" width="54" height="54" loading="lazy">
                      <div>
                        <strong>Rajesh Menon</strong>
                        <span>Chief Process Engineer, AquaPure Utilities</span>
                      </div>
                    </div>
                    <!-- <span class="quote-badge">&ldquo;</span> -->
                  </div>
                </div>
              </div>

              <div class="testimonial-slide" aria-hidden="true">
                <div class="testimonial-card">
                  <div>
                    <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="testimonial-quote">
                      &ldquo;Their 4mm extruded pellets deliver remarkably low pressure drop in our biogas desulfurization
                      towers, with zero channeling and uniform CTC performance.&rdquo;
                    </p>
                  </div>
                  <div class="testimonial-author">
                    <div class="testimonial-person">
                      <img class="testimonial-avatar" src="assets/images/testimonials/elena-rostova.jpg" alt="Elena Rostova" width="54" height="54" loading="lazy">
                      <div>
                        <strong>Elena Rostova</strong>
                        <span>Plant Director, GreenGas Europe</span>
                      </div>
                    </div>
                    <!-- <span class="quote-badge">&ldquo;</span> -->
                  </div>
                </div>
              </div>

              <div class="testimonial-slide" aria-hidden="true">
                <div class="testimonial-card">
                  <div>
                    <div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p class="testimonial-quote">
                      &ldquo;Velox Carbon&rsquo;s food-grade PAC decolorizes our sweetener streams cleanly with rapid filter
                      cake release and minimal ash leaching.&rdquo;
                    </p>
                  </div>
                  <div class="testimonial-author">
                    <div class="testimonial-person">
                      <img class="testimonial-avatar" src="assets/images/testimonials/vikram-deshmukh.jpg" alt="Vikram Deshmukh" width="54" height="54" loading="lazy">
                      <div>
                        <strong>Vikram Deshmukh</strong>
                        <span>QA Head, Deccan Agro &amp; Beverages</span>
                      </div>
                    </div>
                    <!-- <span class="quote-badge">&ldquo;</span> -->
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="testimonial-controls">
            <div class="testimonial-pagination" role="tablist" aria-label="Testimonial slides">
              <button type="button" class="testimonial-dot is-active" data-index="0" role="tab" aria-selected="true" aria-label="Testimonial 1"></button>
              <button type="button" class="testimonial-dot" data-index="1" role="tab" aria-selected="false" aria-label="Testimonial 2"></button>
              <button type="button" class="testimonial-dot" data-index="2" role="tab" aria-selected="false" aria-label="Testimonial 3"></button>
            </div>
            <div class="testimonial-nav-group">
              <button type="button" class="testimonial-nav-btn" id="testimonialPrev" aria-label="Previous testimonial">&larr;</button>
              <button type="button" class="testimonial-nav-btn" id="testimonialNext" aria-label="Next testimonial">&rarr;</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =====================================================================
       10. FAQS SECTION
       ===================================================================== -->
  <section class="bg-section section-pad reveal" style="margin-top: 24px;">
    <div class="container">
      <div class="faq-grid">
        <div class="faq-sticky">
          <span class="section-eyebrow">Technical FAQs</span>
          <h2 class="section-heading" style="margin-bottom: 16px;">
            Common questions on <span class="accent-text">carbon &amp; kilns</span>
          </h2>
          <p class="section-lead" style="margin-bottom: 28px;">
            Everything you need to know about mesh sizing, iodine ratings, packaging, and custom furnace fabrication.
          </p>
          <a href="contact.php" class="btn-default btn-dark">
            Ask an Engineer
            <span class="btn-arrow-box" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
              </svg>
            </span>
          </a>
        </div>

        <div class="faq-list">
          <div class="faq-item is-open">
            <button class="faq-trigger" type="button" aria-expanded="true">
              <span>What raw materials does Velox Carbon use for activated carbon?</span>
              <span class="faq-toggle-icon">&#9662;</span>
            </button>
            <div class="faq-body">
              We manufacture and distribute wood-based, coconut-shell, and coal-based activated carbon grades, allowing us to tailor micropore, mesopore, and macropore distributions to your exact liquid or gas-phase application.
            </div>
          </div>

          <div class="faq-item">
            <button class="faq-trigger" type="button" aria-expanded="false">
              <span>Do you manufacture activated carbon kilns and furnaces?</span>
              <span class="faq-toggle-icon">&#9662;</span>
            </button>
            <div class="faq-body">
              Yes. Velox Carbon (formerly Gobar Tesco Carbon Offsetting Private Limited) specializes in engineering and manufacturing rotary kilns and activation furnaces for high-yield activated carbon production.
            </div>
          </div>

          <div class="faq-item">
            <button class="faq-trigger" type="button" aria-expanded="false">
              <span>What mesh sizes and pellet diameters are available?</span>
              <span class="faq-toggle-icon">&#9662;</span>
            </button>
            <div class="faq-body">
              Powdered carbon (PAC) is supplied at <?php echo htmlspecialchars($productParticleSizes['pac'], ENT_QUOTES, 'UTF-8'); ?>; Granular carbon (GAC) in <?php echo htmlspecialchars($productParticleSizes['gac'], ENT_QUOTES, 'UTF-8'); ?>; and Extruded Pellets at <?php echo htmlspecialchars($productParticleSizes['eac'], ENT_QUOTES, 'UTF-8'); ?>.
            </div>
          </div>

          <div class="faq-item">
            <button class="faq-trigger" type="button" aria-expanded="false">
              <span>Can we request laboratory samples before bulk ordering?</span>
              <span class="faq-toggle-icon">&#9662;</span>
            </button>
            <div class="faq-body">
              Yes, we provide complimentary 500 g&ndash;1 kg evaluation samples along with Certificates of Analysis (COA) detailing iodine number, moisture, ash, and hardness.
            </div>
          </div>

          <div class="faq-item">
            <button class="faq-trigger" type="button" aria-expanded="false">
              <span>What packaging options do you offer for export?</span>
              <span class="faq-toggle-icon">&#9662;</span>
            </button>
            <div class="faq-body">
              We ship in 25 kg multi-wall HDPE/kraft bags (palletized and shrink-wrapped) as well as 500 kg and 550 kg FIBC jumbo bulk bags for containerized ocean and road freight.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>