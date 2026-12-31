<?php
$pageTitle = 'Contact Us — Velox Carbon Private Limited';
$pageDescription = 'Contact Velox Carbon Private Limited for bulk activated carbon quotes, laboratory samples, and custom kiln engineering enquiries.';
$currentPage = 'contact';
require_once __DIR__ . '/Layout/header.php';
?>

<main>
  <div class="hero-wrapper">
    <section class="page-hero bg-section dark-section">
      <div class="page-hero-bg page-hero-bg--contact" aria-hidden="true"></div>
      <div class="container page-hero-inner">
        <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span>Contact Us</span></div>
        <h1 class="section-heading" style="color: #fff;">Get in Touch with <span class="accent-text">Velox Carbon</span></h1>
        <p class="section-lead" style="max-width: 680px; margin-top: 16px;">
          Request bulk pricing, laboratory evaluation samples, or technical consultation for activated carbon media and activation kilns.
        </p>
      </div>
    </section>
  </div>

  <section class="section-pad reveal">
    <div class="container">
      <div class="contact-grid">
        <div>
          <span class="section-eyebrow">Direct Channels</span>
          <h2 class="section-heading" style="margin-bottom: 18px;">Speak with our <span class="accent-text">technical desk</span></h2>
          <p class="section-lead" style="margin-bottom: 28px;">
            Share your target iodine number, mesh size, flow rate, or kiln capacity requirements and our engineers will prepare a tailored specification sheet.
          </p>

          <div style="display: flex; flex-direction: column; gap: 16px;">
            <div class="contact-card" style="padding: 24px;">
              <strong style="display: block; color: var(--primary-color); font-size: 16px;">Engineering &amp; Sales Phone</strong>
              <span style="color: var(--teal-color); font-weight: 700; font-size: 18px;">+91 422 245 6789</span>
            </div>
            <div class="contact-card" style="padding: 24px;">
              <strong style="display: block; color: var(--primary-color); font-size: 16px;">Email &amp; Export Enquiries</strong>
              <span style="color: var(--teal-color); font-weight: 700; font-size: 18px;">info@veloxcarbon.com</span>
            </div>
            <div class="contact-card" style="padding: 24px;">
              <strong style="display: block; color: var(--primary-color); font-size: 16px;">Plant &amp; Kiln Works</strong>
              <span>Velox Carbon Private Limited, Industrial Estate, Tamil Nadu, India</span>
            </div>
          </div>
        </div>

        <div class="contact-card">
          <h3 style="font-size: 24px; color: var(--primary-color); margin-bottom: 22px;">Technical Enquiry Form</h3>
          <form id="contactInquiryForm">
            <div class="form-grid">
              <div class="form-group">
                <label for="inqName">Full Name *</label>
                <input class="form-control" id="inqName" type="text" placeholder="Your name" required>
              </div>
              <div class="form-group">
                <label for="inqCompany">Company Name *</label>
                <input class="form-control" id="inqCompany" type="text" placeholder="Organization" required>
              </div>
              <div class="form-group">
                <label for="inqEmail">Work Email *</label>
                <input class="form-control" id="inqEmail" type="email" placeholder="name@company.com" required>
              </div>
              <div class="form-group">
                <label for="inqProduct">Product / Service</label>
                <select class="form-control" id="inqProduct">
                  <option>Granular Activated Carbon (GAC)</option>
                  <option>Powdered Activated Carbon (PAC)</option>
                  <option>Pellet Activated Carbon (EAC)</option>
                  <option>Activation Kiln &amp; Furnace Engineering</option>
                  <option>Laboratory Sample Request</option>
                </select>
              </div>
              <div class="form-group full">
                <label for="inqMsg">Application &amp; Specifications *</label>
                <textarea class="form-control" id="inqMsg" rows="5" placeholder="Describe mesh size, iodine value, monthly volume, or application..." required></textarea>
              </div>
              <div class="form-group full">
                <button type="submit" class="btn-default btn-dark" style="width: 100%;">
                  Submit Enquiry
                  <span class="btn-arrow-box"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14" /><path d="m12 5 7 7-7 7" /></svg></span>
                </button>
              </div>
            </div>
            <p id="contactFormStatus" style="display: none; margin-top: 16px; padding: 14px; border-radius: 8px; background: var(--teal-soft); color: var(--primary-color); font-weight: 600;"></p>
          </form>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/Layout/footer.php'; ?>
