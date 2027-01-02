/* ==========================================================================
   VELOX CARBON — SITE-WIDE INTERACTIONS
   Sticky Header, Mobile Drawer, Scroll Reveals, FAQ Accordion, Testimonials, Forms
   ========================================================================== */

document.addEventListener("DOMContentLoaded", function () {
  // 1. Sticky Header on Scroll
  const header = document.getElementById("siteHeader");
  if (header) {
    const isOverlay = header.classList.contains("is-overlay");
    const onScroll = () => {
      if (window.scrollY > 90) {
        header.classList.add("is-sticky");
        if (isOverlay) header.classList.remove("is-overlay");
      } else {
        header.classList.remove("is-sticky");
        if (isOverlay) header.classList.add("is-overlay");
      }
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  // 1b. Desktop & Touch Dropdown Navigation (250ms close delay, zero hover gap)
  const dropdowns = document.querySelectorAll(".nav-dropdown");
  dropdowns.forEach((dropdown) => {
    const toggle = dropdown.querySelector(".dropdown-toggle");
    let closeTimer = null;

    const openMenu = () => {
      clearTimeout(closeTimer);
      dropdowns.forEach((other) => {
        if (other !== dropdown) {
          other.classList.remove("is-open");
          const otherToggle = other.querySelector(".dropdown-toggle");
          if (otherToggle) otherToggle.setAttribute("aria-expanded", "false");
        }
      });
      dropdown.classList.add("is-open");
      if (toggle) toggle.setAttribute("aria-expanded", "true");
    };

    const scheduleClose = () => {
      clearTimeout(closeTimer);
      closeTimer = setTimeout(() => {
        dropdown.classList.remove("is-open");
        if (toggle) toggle.setAttribute("aria-expanded", "false");
      }, 250);
    };

    dropdown.addEventListener("mouseenter", openMenu);
    dropdown.addEventListener("mouseleave", scheduleClose);

    if (toggle) {
      toggle.addEventListener("click", (e) => {
        const isTouchOrSmall = window.matchMedia("(hover: none)").matches || window.innerWidth <= 1120;
        if (isTouchOrSmall || toggle.getAttribute("href") === "#") {
          e.preventDefault();
          if (dropdown.classList.contains("is-open")) {
            clearTimeout(closeTimer);
            dropdown.classList.remove("is-open");
            toggle.setAttribute("aria-expanded", "false");
          } else {
            openMenu();
          }
        }
      });
    }
  });

  document.addEventListener("click", (e) => {
    if (!e.target.closest(".nav-dropdown")) {
      dropdowns.forEach((dropdown) => {
        dropdown.classList.remove("is-open");
        const t = dropdown.querySelector(".dropdown-toggle");
        if (t) t.setAttribute("aria-expanded", "false");
      });
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      dropdowns.forEach((dropdown) => {
        dropdown.classList.remove("is-open");
        const t = dropdown.querySelector(".dropdown-toggle");
        if (t) t.setAttribute("aria-expanded", "false");
      });
    }
  });

  // 2. Mobile Navigation Drawer
  const mobileToggle = document.getElementById("mobileMenuToggle");
  const mobileDrawer = document.getElementById("mobileDrawer");
  const mobileClose = document.getElementById("mobileDrawerClose");

  if (mobileToggle && mobileDrawer) {
    const openDrawer = () => {
      mobileDrawer.classList.add("is-open");
      mobileToggle.setAttribute("aria-expanded", "true");
      document.body.style.overflow = "hidden";
    };

    const closeDrawer = () => {
      mobileDrawer.classList.remove("is-open");
      mobileToggle.setAttribute("aria-expanded", "false");
      document.body.style.overflow = "";
    };

    mobileToggle.addEventListener("click", openDrawer);
    if (mobileClose) mobileClose.addEventListener("click", closeDrawer);

    mobileDrawer.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", closeDrawer);
    });
  }

  // 3. Scroll Reveal Observer
  const revealEls = document.querySelectorAll(".reveal");
  if (revealEls.length > 0 && "IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.01, rootMargin: "0px 0px -10px 0px" }
    );
    revealEls.forEach((el) => observer.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add("is-visible"));
  }

  // 4. FAQ Accordion
  const faqItems = document.querySelectorAll(".faq-item");
  faqItems.forEach((item) => {
    const trigger = item.querySelector(".faq-trigger");
    if (!trigger) return;
    trigger.addEventListener("click", () => {
      const wasOpen = item.classList.contains("is-open");
      faqItems.forEach((other) => {
        other.classList.remove("is-open");
        const otherBtn = other.querySelector(".faq-trigger");
        if (otherBtn) otherBtn.setAttribute("aria-expanded", "false");
      });
      if (!wasOpen) {
        item.classList.add("is-open");
        trigger.setAttribute("aria-expanded", "true");
      }
    });
  });

  // 5. Testimonials Carousel (Deterministic 3-Slide Track)
  const testimonialTrack = document.getElementById("testimonialTrack");
  const testimonialSlides = document.querySelectorAll(".testimonial-slide");
  const testimonialPrev = document.getElementById("testimonialPrev");
  const testimonialNext = document.getElementById("testimonialNext");
  const testimonialDots = document.querySelectorAll(".testimonial-dot");

  if (testimonialTrack && testimonialSlides.length > 0) {
    const totalSlides = testimonialSlides.length;
    let activeTestimonial = 0;
    let testimonialTimer = null;

    function goToTestimonial(index) {
      activeTestimonial = ((index % totalSlides) + totalSlides) % totalSlides;
      testimonialTrack.style.transform = `translate3d(-${activeTestimonial * 100}%, 0, 0)`;

      testimonialSlides.forEach((slide, idx) => {
        slide.setAttribute("aria-hidden", String(idx !== activeTestimonial));
      });

      testimonialDots.forEach((dot, idx) => {
        const isCurrent = idx === activeTestimonial;
        dot.classList.toggle("is-active", isCurrent);
        dot.setAttribute("aria-selected", String(isCurrent));
      });
    }

    function startTestimonialAuto() {
      clearInterval(testimonialTimer);
      testimonialTimer = setInterval(() => {
        goToTestimonial(activeTestimonial + 1);
      }, 5500);
    }

    if (testimonialPrev) {
      testimonialPrev.addEventListener("click", () => {
        goToTestimonial(activeTestimonial - 1);
        startTestimonialAuto();
      });
    }

    if (testimonialNext) {
      testimonialNext.addEventListener("click", () => {
        goToTestimonial(activeTestimonial + 1);
        startTestimonialAuto();
      });
    }

    testimonialDots.forEach((dot, idx) => {
      dot.addEventListener("click", () => {
        const target = dot.dataset.index !== undefined ? Number(dot.dataset.index) : idx;
        goToTestimonial(target);
        startTestimonialAuto();
      });
    });

    const viewport = document.querySelector(".testimonial-viewport");
    if (viewport) {
      viewport.addEventListener("mouseenter", () => clearInterval(testimonialTimer));
      viewport.addEventListener("mouseleave", startTestimonialAuto);
    }

    goToTestimonial(0);
    startTestimonialAuto();
  }

  // 6. Newsletter & Contact Form Handling
  const newsletterForm = document.getElementById("footerNewsletterForm");
  if (newsletterForm) {
    newsletterForm.addEventListener("submit", function (e) {
      e.preventDefault();
      const input = newsletterForm.querySelector("input[type='email']");
      const msg = document.getElementById("newsletterMsg");
      if (input && input.value.trim()) {
        if (msg) {
          msg.textContent = "Thank you for subscribing to Velox Carbon updates.";
          msg.style.color = "#94EA48";
        }
        input.value = "";
      }
    });
  }

  const contactForm = document.getElementById("contactInquiryForm");
  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      e.preventDefault();
      const status = document.getElementById("contactFormStatus");
      if (status) {
        status.textContent =
          "Your technical enquiry has been recorded. Our engineering team will respond within 24 business hours.";
        status.style.display = "block";
      }
      contactForm.reset();
    });
  }
});
