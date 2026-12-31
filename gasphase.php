<?php
$pageTitle = 'Gas Phase Applications — Velox Carbon';
$pageDescription = 'Activated carbon for biogas desulfurization, natural gas sweetening, solvent recovery, and industrial gas-phase purification.';
$currentPage = 'applications';
require_once __DIR__ . '/Layout/header.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg" style="background-image: url('assets/images/applications/gasphase.webp');"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <a href="index.php#applications">Applications</a> <span>/</span> <span>Gas Phase</span></div>
        <h1 class="section-heading" style="color: #fff;">Gas Phase &amp; <span class="accent-text">Biogas Upgrading</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          Impregnated and high-CTC extruded carbon pellets built for H2S removal, siloxane capture, and industrial solvent recovery.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad reveal">
    <div class="container">
      <div class="about-grid">
        <div class="why-visual-wrap" style="aspect-ratio: 4/3;">
          <img src="assets/images/applications/gasphase.webp" alt="Gas Phase Purification">
        </div>
        <div>
          <span class="section-eyebrow">Vapor &amp; Biogas</span>
          <h2 class="section-heading" style="margin-bottom: 18px;">Protecting turbines &amp; <span class="accent-text">catalyst beds</span></h2>
          <p class="section-lead" style="margin-bottom: 24px;">
            Velox Carbon&rsquo;s KOH, NaOH, and KI-impregnated extruded pellets provide high H2S breakthrough capacity in anaerobic digesters, landfill gas plants, and petrochemical streams.
          </p>
          <ul class="check-list" style="margin-bottom: 28px;">
            <li><span class="check-icon">&#10003;</span><span>High H2S &amp; mercaptan loading capacity</span></li>
            <li><span class="check-icon">&#10003;</span><span>Siloxane &amp; VOC polishing before CHP engines</span></li>
            <li><span class="check-icon">&#10003;</span><span>Mercury &amp; acid-gas removal in natural gas</span></li>
          </ul>
          <a href="contact.php" class="btn-default btn-dark">
            Speak With Gas Engineers
            <span class="btn-arrow-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg></span>
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>
