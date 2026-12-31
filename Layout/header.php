<?php
$pageTitle = $pageTitle ?? 'Velox Carbon — Activated Carbon & Kiln Manufacturing';
$pageDescription = $pageDescription ?? 'Velox Carbon Private Limited manufactures high-performance granular, powdered, and extruded pellet activated carbon along with industrial activation kilns.';
$currentPage = $currentPage ?? '';
$headerOverlay = $headerOverlay ?? false;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
  <title><?= htmlspecialchars($pageTitle) ?></title>

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Unified Design System CSS -->
  <link rel="stylesheet" href="assets/css/theme.css">
  <style>
    .swiper {
      overflow: hidden;
      width: 100%;
    }

    .swiper-wrapper {
      display: flex;
      transition-property: transform;
      box-sizing: content-box;
    }

    .swiper-slide {
      flex-shrink: 0;
      width: 100%;
    }

    .testimonial-pagination {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 22px;
    }

    .testimonial-pagination .swiper-pagination-bullet {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      cursor: pointer;
      display: inline-block;
    }
  </style>
</head>

<body>

  <!-- HEADER -->
  <header class="site-header" id="siteHeader">
    <div class="header-inner">

      <!-- BRAND -->
      <a href="index.php" class="brand" aria-label="Velox Carbon Home">
        <span class="brand-logo-wrap">
          <img src="assets/images/logo/logo.png" alt="Velox Carbon Logo">
        </span>
        <span class="brand-text">
          <span class="brand-title">VELOX CARBON</span>
          <!-- <span class="brand-sub">Industrial Filtration</span> -->
        </span>
      </a>

      <!-- PRIMARY NAVIGATION -->
      <nav class="main-nav" aria-label="Primary Navigation">
        <a href="index.php" class="nav-link <?= $currentPage === 'home' ? 'is-active' : '' ?>">Home</a>
        <a href="about.php" class="nav-link <?= $currentPage === 'about' ? 'is-active' : '' ?>">About Us</a>

        <!-- APPLICATIONS DROPDOWN -->
        <div class="nav-dropdown">
          <a href="index.php#applications" class="nav-link dropdown-toggle <?= $currentPage === 'applications' ? 'is-active' : '' ?>" aria-expanded="false">
            Applications
            <svg class="dropdown-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="m6 9 6 6 6-6" />
            </svg>
          </a>
          <ul class="sub-menu">
            <li><a href="purewater.php">Pure Water</a></li>
            <li><a href="cleanair.php">Clean Air</a></li>
            <li><a href="gasphase.php">Gas Phase</a></li>
            <li><a href="foodandbeverage.php">Food &amp; Beverage</a></li>
          </ul>
        </div>

        <!-- PRODUCTS DROPDOWN -->
        <div class="nav-dropdown">
          <a href="products.php" class="nav-link dropdown-toggle <?= $currentPage === 'products' ? 'is-active' : '' ?>" aria-expanded="false">
            Products
            <svg class="dropdown-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="m6 9 6 6 6-6" />
            </svg>
          </a>
          <ul class="sub-menu">
            <!-- <li><a href="products.php">All Carbon Grades</a></li> -->
            <li><a href="powdered.php">Powdered Activated Carbon</a></li>
            <li><a href="granular.php">Granular Activated Carbon</a></li>
            <li><a href="pellet.php">Pellet Activated Carbon</a></li>
          </ul>
        </div>

        <a href="infrastructure.php" class="nav-link <?= $currentPage === 'infrastructure' ? 'is-active' : '' ?>">Infrastructure</a>
        <a href="contact.php" class="nav-link <?= $currentPage === 'contact' ? 'is-active' : '' ?>">Contact</a>
      </nav>

      <!-- HEADER CTA -->
      <a href="contact.php" class="btn-default header-cta">
        Get in Touch
        <span class="btn-arrow-box" aria-hidden="true">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14" />
            <path d="m12 5 7 7-7 7" />
          </svg>
        </span>
      </a>

      <!-- MOBILE MENU TOGGLE -->
      <button class="mobile-menu-toggle" id="mobileMenuToggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobileDrawer">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
          <line x1="3" y1="6" x2="21" y2="6" />
          <line x1="3" y1="12" x2="21" y2="12" />
          <line x1="3" y1="18" x2="21" y2="18" />
        </svg>
      </button>

    </div>
  </header>

  <!-- MOBILE NAVIGATION DRAWER -->
  <div class="mobile-drawer" id="mobileDrawer" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
    <div class="mobile-drawer-top">
      <a href="index.php" class="brand" aria-label="Velox Carbon Home">
        <span class="brand-logo-wrap" style="width: 48px; height: 48px;">
          <img src="assets/images/logo/logo.png" alt="Velox Carbon Logo">
        </span>
        <span class="brand-text">
          <span class="brand-title" style="color: #fff;">VELOX CARBON</span>
          <span class="brand-sub" style="color: #94EA48;">Industrial Filtration</span>
        </span>
      </a>
      <button class="mobile-drawer-close" id="mobileDrawerClose" type="button" aria-label="Close menu">&times;</button>
    </div>

    <nav class="mobile-nav-list" aria-label="Mobile Navigation Links">
      <a href="index.php">Home</a>
      <a href="about.php">About Us</a>

      <div class="mobile-sub-label">Products</div>
      <div class="mobile-sub-list">
        <a href="products.php">All Carbon Grades</a>
        <a href="powdered.php">Powdered Activated Carbon</a>
        <a href="granular.php">Granular Activated Carbon</a>
        <a href="pellet.php">Pellet Activated Carbon</a>
      </div>

      <div class="mobile-sub-label">Applications</div>
      <div class="mobile-sub-list">
        <a href="purewater.php">Pure Water</a>
        <a href="cleanair.php">Clean Air</a>
        <a href="gasphase.php">Gas Phase</a>
        <a href="foodandbeverage.php">Food &amp; Beverage</a>
      </div>

      <a href="infrastructure.php">Infrastructure &amp; Kilns</a>
      <a href="contact.php">Contact Us</a>
    </nav>

    <a href="contact.php" class="btn-default" style="width: 100%;">
      Request Technical Quote
      <span class="btn-arrow-box" aria-hidden="true">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12h14" />
          <path d="m12 5 7 7-7 7" />
        </svg>
      </span>
    </a>
  </div>