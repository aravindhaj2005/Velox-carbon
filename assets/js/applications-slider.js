// =====================================
// FIXED FIVE-SLOT INFINITE ARCH CAROUSEL
// Five stationary arch slots; only image content transitions
// Cycles through all 10 optimized WebP images
// =====================================

document.addEventListener("DOMContentLoaded", function () {
  const track = document.getElementById("sliderTrack");
  const container = document.querySelector(".slider-container");
  const counter = document.getElementById("counter");
  const nextBtn = document.getElementById("next");
  const prevBtn = document.getElementById("prev");

  if (track && container && counter && nextBtn && prevBtn) {
    // =====================================
    // ALL 10 IMAGE DATA (OPTIMIZED WEBP)
    // =====================================

    const imageData = [
      {
        src: "app-industrial-filtration.webp",
        title: "Industrial Filtration",
        alt: "Industrial water filtration plant basins and piping",
        pos: "center center",
      },
      {
        src: "pure-water.webp",
        title: "Pure Water",
        alt: "Crystal-clear purified drinking water",
        pos: "center center",
      },
      {
        src: "eco-remidiation.jpg",
        title: "Eco Remediation",
        alt: "Municipal wastewater treatment and environmental remediation facility",
        pos: "center center",
      },
      {
        src: "app-clean-air.webp",
        title: "Clean Air",
        alt: "Industrial air handling unit and HVAC filtration ductwork",
        pos: "35% center",
      },
      {
        src: "app-chemical-processing.webp",
        title: "Chemical Processing",
        alt: "Industrial chemical processing plant and distillation columns",
        pos: "28% center",
      },
      {
        src: "app-automotive.webp",
        title: "Automotive",
        alt: "Automotive manufacturing assembly line",
        pos: "42% center",
      },
      {
        src: "app-mining-refining.webp",
        title: "Mining & Refining",
        alt: "Open-pit mining bucket-wheel excavator operation",
        pos: "38% 45%",
      },
      {
        src: "food-images-velox.webp",
        title: "Food & Beverage",
        alt: "Industrial beverage bottling and processing line",
        pos: "45% center",
      },
      {
        src: "app-gas-phase.webp",
        title: "Gas Phase",
        alt: "Industrial natural gas processing wellhead and piping",
        pos: "center center",
      },
      {
        src: "app-metal-recovery.webp",
        title: "Metal Recovery",
        alt: "Metallurgical furnace pouring molten metal into ladle",
        pos: "38% center",
      },
    ];

    const TOTAL_IMAGES = imageData.length;
    const VISIBLE_COUNT = 5;
    const CENTER_POSITION = 2;
    const GAP = 50;
    const IMAGE_BASE_URL = "assets/images/applications/";

    const prefersReducedMotion =
      window.matchMedia &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    function getImageUrl(filename) {
      return IMAGE_BASE_URL + filename;
    }

    // =====================================
    // PRIORITIZED PRELOADING & ASYNC DECODING
    // =====================================

    const imageCache = new Map();

    function preloadImage(filename, priority) {
      const imageUrl = getImageUrl(filename);

      if (imageCache.has(imageUrl)) {
        return imageCache.get(imageUrl).promise;
      }

      const img = new Image();
      img.decoding = "async";
      if (priority) {
        img.fetchPriority = priority;
      }

      const promise = new Promise((resolve) => {
        img.onload = () => {
          if (typeof img.decode === "function") {
            img
              .decode()
              .catch(() => {})
              .finally(() => resolve(true));
          } else {
            resolve(true);
          }
        };
        img.onerror = () => resolve(false);

        img.src = imageUrl;

        if (img.complete && img.naturalWidth > 0) {
          resolve(true);
        }
      });

      imageCache.set(imageUrl, { img, promise });
      return promise;
    }

    function preloadUpcoming(baseIndex) {
      const nextIdx = (baseIndex + VISIBLE_COUNT) % TOTAL_IMAGES;
      const prevIdx = (baseIndex - 1 + TOTAL_IMAGES) % TOTAL_IMAGES;
      preloadImage(imageData[nextIdx].src, "high");
      preloadImage(imageData[prevIdx].src, "high");
    }

    preloadUpcoming(0);
    imageData.forEach((item, idx) => {
      preloadImage(item.src, idx < VISIBLE_COUNT ? "high" : "low");
    });

    // =====================================
    // KEEP EXACTLY FIVE FIXED DOM SLOTS
    // =====================================

    let slides = Array.from(track.querySelectorAll(":scope > .slide"));

    if (slides.length < VISIBLE_COUNT) {
      console.error("Carousel requires at least 5 slide elements.");
      return;
    }

    slides.slice(VISIBLE_COUNT).forEach((slide) => slide.remove());
    slides = slides.slice(0, VISIBLE_COUNT);

    // =====================================
    // CAROUSEL STATE
    // =====================================

    let currentIndex = 0;
    let isAnimating = false;
    let dragging = false;
    let startX = 0;

    const ARCH_ASPECT = {
      0: 259 / 116,
      1: 182.5 / 90,
      2: 148 / 69.5,
    };

    // =====================================
    // FIXED GRID LAYOUT (INIT & RESIZE ONLY)
    // =====================================

    function applyGridLayout() {
      const containerWidth = container.clientWidth;
      const gap = containerWidth <= 540 ? 8 : containerWidth <= 900 ? 20 : GAP;
      const baseUsableWidth = Math.max(containerWidth - gap * 4, 180);
      const baseOuter = baseUsableWidth * (69.5 / 435);
      const baseAdjacent = baseUsableWidth * (90 / 435);
      const baseCenter = baseUsableWidth - baseOuter * 2 - baseAdjacent * 2;

      const widths = {
        0: baseCenter,
        1: baseAdjacent,
        2: baseOuter,
      };

      const heights = {
        0: Math.round((widths[0] / 0.75) * ARCH_ASPECT[0] * 0.69),
        1: Math.round((widths[1] / 0.75) * ARCH_ASPECT[1] * 0.69),
        2: Math.round((widths[2] / 0.75) * ARCH_ASPECT[2] * 0.69),
      };

      track.style.transition = "none";
      track.style.gap = `${gap}px`;

      slides.forEach((slide, position) => {
        const level = Math.min(Math.abs(position - CENTER_POSITION), 2);
        slide.classList.remove("distance-0", "distance-1", "distance-2");
        slide.classList.add(`distance-${level}`);
        slide.style.width = `${widths[level]}px`;
        slide.style.height = `${heights[level]}px`;
      });

      const targetLeft = widths[2] + gap + widths[1] + gap;
      const targetOffset = containerWidth / 2 - (targetLeft + widths[0] / 2);

      track.style.transform = `translate3d(${targetOffset}px, 0, 0)`;
      container.style.clipPath = "none";
    }

    // =====================================
    // UPDATE IMAGE CONTENT INSIDE FIXED SLOTS
    // =====================================

    function updateImageContent() {
      slides.forEach((slide, position) => {
        const imageIndex = (currentIndex + position) % TOTAL_IMAGES;
        const data = imageData[imageIndex];
        const img = slide.querySelector("img");
        const title = slide.querySelector(".slide-title");
        const imageUrl = getImageUrl(data.src);

        if (img) {
          if (img.src !== imageUrl) {
            img.src = imageUrl;
          }
          img.alt = data.alt;
          img.style.objectPosition = data.pos || "center";
          img.draggable = false;
          img.decoding = "async";
        }

        slide.style.setProperty("--slide-bg", `url("${imageUrl}")`);

        if (title) {
          title.textContent = data.title;
        }
      });

      counter.textContent =
        String(currentIndex + 1).padStart(2, "0") +
        " / " +
        String(TOTAL_IMAGES).padStart(2, "0");

      preloadUpcoming(currentIndex);
    }

    // =====================================
    // SMOOTH CONTENT TRANSITION (SLOTS STAY FIXED)
    // =====================================

    function transitionContent(direction) {
      if (isAnimating) return;

      const nextIndex =
        direction === 1
          ? (currentIndex + 1) % TOTAL_IMAGES
          : (currentIndex - 1 + TOTAL_IMAGES) % TOTAL_IMAGES;

      if (
        prefersReducedMotion ||
        typeof Element.prototype.animate !== "function"
      ) {
        currentIndex = nextIndex;
        updateImageContent();
        return;
      }

      isAnimating = true;
      const shiftOut = direction === 1 ? -18 : 18;
      const shiftIn = direction === 1 ? 18 : -18;

      // Horizontal mechanical jerk/wobble on the 5-image grid without touching track's translate3d
      const jerkSign = direction === 1 ? -1 : 1;
      container.getAnimations().forEach((a) => a.cancel());
      container.animate(
        [
          { transform: "translate3d(0, 0, 0)" },
          { transform: `translate3d(${jerkSign * 14}px, 0, 0)`, offset: 0.18 },
          { transform: `translate3d(${jerkSign * -9}px, 0, 0)`, offset: 0.42 },
          { transform: `translate3d(${jerkSign * 5}px, 0, 0)`, offset: 0.68 },
          { transform: `translate3d(${jerkSign * -2}px, 0, 0)`, offset: 0.86 },
          { transform: "translate3d(0, 0, 0)" },
        ],
        {
          duration: 380,
          easing: "cubic-bezier(0.36, 0.07, 0.19, 0.97)",
        },
      );

      const outAnimations = [];
      slides.forEach((slide) => {
        const img = slide.querySelector("img");
        const overlay = slide.querySelector(".slide-overlay");
        if (img) {
          outAnimations.push(
            img.animate(
              [
                { opacity: 1, transform: "translate3d(0, 0, 0) scale(1)" },
                {
                  opacity: 0.18,
                  transform: `translate3d(${shiftOut}px, 0, 0) scale(0.985)`,
                },
              ],
              { duration: 220, easing: "ease-out", fill: "forwards" },
            ).finished,
          );
        }
        if (overlay) {
          overlay.animate([{ opacity: 1 }, { opacity: 0.25 }], {
            duration: 220,
            easing: "ease-out",
            fill: "forwards",
          });
        }
      });

      Promise.all(outAnimations)
        .catch(() => {})
        .finally(() => {
          currentIndex = nextIndex;
          updateImageContent();

          const inAnimations = [];
          slides.forEach((slide) => {
            const img = slide.querySelector("img");
            const overlay = slide.querySelector(".slide-overlay");
            if (img) {
              inAnimations.push(
                img.animate(
                  [
                    {
                      opacity: 0.18,
                      transform: `translate3d(${shiftIn}px, 0, 0) scale(0.985)`,
                    },
                    { opacity: 1, transform: "translate3d(0, 0, 0) scale(1)" },
                  ],
                  {
                    duration: 380,
                    easing: "cubic-bezier(0.22, 0.61, 0.36, 1)",
                    fill: "both",
                  },
                ).finished,
              );
            }
            if (overlay) {
              overlay.animate([{ opacity: 0.25 }, { opacity: 1 }], {
                duration: 380,
                easing: "cubic-bezier(0.22, 0.61, 0.36, 1)",
                fill: "both",
              });
            }
          });

          Promise.all(inAnimations)
            .catch(() => {})
            .finally(() => {
              slides.forEach((slide) => {
                const img = slide.querySelector("img");
                const overlay = slide.querySelector(".slide-overlay");
                if (img) {
                  img.getAnimations().forEach((a) => a.cancel());
                }
                if (overlay) {
                  overlay.getAnimations().forEach((a) => a.cancel());
                }
              });
              isAnimating = false;
            });
        });
    }

    function nextSlide() {
      transitionContent(1);
    }

    function previousSlide() {
      transitionContent(-1);
    }

    // =====================================
    // NAVIGATION BUTTONS
    // =====================================

    nextBtn.addEventListener("click", nextSlide);
    prevBtn.addEventListener("click", previousSlide);

    // =====================================
    // MOUSE DRAG & TOUCH SWIPE
    // =====================================

    container.addEventListener("pointerdown", (e) => {
      if (e.target.closest("button") || isAnimating) return;
      startX = e.clientX;
      dragging = true;
    });

    window.addEventListener("pointerup", (e) => {
      if (!dragging) return;
      const difference = e.clientX - startX;
      dragging = false;

      if (Math.abs(difference) > 40 && !isAnimating) {
        if (difference < 0) {
          nextSlide();
        } else {
          previousSlide();
        }
      }
    });

    container.addEventListener("pointercancel", () => {
      dragging = false;
    });

    track.addEventListener("dragstart", (e) => {
      e.preventDefault();
    });

    // =====================================
    // RESPONSIVE RESIZE
    // =====================================

    window.addEventListener("resize", applyGridLayout);

    // =====================================
    // INITIALIZE CAROUSEL
    // =====================================

    applyGridLayout();
    updateImageContent();
  }

  // =====================================
  // SCROLL REVEAL ANIMATION
  // ABOUT US + APPLICATION HEADING
  // =====================================

  const revealElements = document.querySelectorAll(".reveal");

  if (
    typeof IntersectionObserver === "undefined" ||
    (window.matchMedia &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches)
  ) {
    revealElements.forEach((el) => el.classList.add("visible"));
    return;
  }

  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (
          entry.isIntersecting ||
          entry.boundingClientRect.top < window.innerHeight
        ) {
          entry.target.classList.add("visible");
          revealObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.1 },
  );

  revealElements.forEach((element) => {
    const rect = element.getBoundingClientRect();
    if (rect.top < window.innerHeight * 0.95) {
      element.classList.add("visible");
    } else {
      revealObserver.observe(element);
    }
  });

  function triggerHorizontalJerk() {
    const wrapper = document.getElementById("sliderMotionWrapper");

    if (!wrapper) return;

    wrapper.classList.remove("jerk");

    // Restart animation
    void wrapper.offsetWidth;

    wrapper.classList.add("jerk");
  }
});
