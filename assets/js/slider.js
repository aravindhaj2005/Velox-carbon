document.addEventListener("DOMContentLoaded", function () {
  const imageSlides = document.querySelectorAll(".hero-slide-layer");
  const textSlides = document.querySelectorAll(".hero-text-slide");
  const cardSlides = document.querySelectorAll(".hero-product-card");
  const productItems = document.querySelectorAll(".selector-item");
  const prevButton = document.getElementById("prevProduct");
  const nextButton = document.getElementById("nextProduct");

  if (
    imageSlides.length === 0 ||
    textSlides.length === 0 ||
    cardSlides.length === 0 ||
    productItems.length === 0 ||
    !prevButton ||
    !nextButton
  ) {
    return;
  }

  // Preload all hero backdrop and product card images
  [
    "assets/images/hero/granular-carbon.jpg",
    "assets/images/hero/powdered-carbon.png",
    "assets/images/hero/extruded-pellets.png",
    "assets/images/products/hero-granular.png",
    "assets/images/products/hero-powdered.png",
    "assets/images/products/hero-pellets.png",
  ].forEach(function (src) {
    const img = new Image();
    img.src = src;
  });

  const TRANSITION_MS = 500;
  let currentSlide = 0;
  let isTransitioning = false;
  let autoSlide = null;
  let transitionTimer = null;

  function clearSlideClasses(el) {
    el.classList.remove(
      "is-active",
      "is-enter-next",
      "is-enter-prev",
      "is-exit-next",
      "is-exit-prev"
    );
  }

  function applyDirectionalTransition(slides, prevIndex, nextIndex, dir) {
    const enterClass = dir === "next" ? "is-enter-next" : "is-enter-prev";
    const exitClass = dir === "next" ? "is-exit-next" : "is-exit-prev";

    slides.forEach(function (el, idx) {
      clearSlideClasses(el);
      if (idx === prevIndex) {
        el.classList.add(exitClass);
      } else if (idx === nextIndex) {
        void el.offsetWidth;
        el.classList.add("is-active", enterClass);
      }
    });
  }

  function showSlide(targetIndex, direction) {
    const nextIndex = (targetIndex + textSlides.length) % textSlides.length;
    if (nextIndex === currentSlide || isTransitioning) {
      return;
    }

    isTransitioning = true;
    const prevIndex = currentSlide;
    const dir = direction === "prev" ? "prev" : "next";
    currentSlide = nextIndex;
    clearTimeout(transitionTimer);

    // 1 & 2. Animate left-side text and right-side product card simultaneously
    //        with the exact same direction, duration (500ms), and easing.
    applyDirectionalTransition(textSlides, prevIndex, currentSlide, dir);
    applyDirectionalTransition(cardSlides, prevIndex, currentSlide, dir);

    // 3. Update subtle backdrop layer
    imageSlides.forEach(function (layer, idx) {
      layer.classList.toggle("is-active", idx === currentSlide);
    });

    // 4. Update active slider pill indicator
    productItems.forEach(function (item, idx) {
      const active = idx === currentSlide;
      item.classList.toggle("is-active", active);
      item.setAttribute("aria-selected", String(active));
    });

    transitionTimer = setTimeout(function () {
      [textSlides, cardSlides].forEach(function (group) {
        group.forEach(function (el, idx) {
          if (idx === currentSlide) {
            el.classList.remove("is-enter-next", "is-enter-prev");
          } else {
            clearSlideClasses(el);
          }
        });
      });
      isTransitioning = false;
    }, TRANSITION_MS);
  }

  function nextSlide() {
    showSlide(currentSlide + 1, "next");
  }

  function prevSlide() {
    showSlide(currentSlide - 1, "prev");
  }

  function startAutoSlide() {
    clearInterval(autoSlide);
    autoSlide = setInterval(nextSlide, 6000);
  }

  productItems.forEach(function (item, idx) {
    item.addEventListener("click", function () {
      const index =
        item.dataset.index !== undefined ? Number(item.dataset.index) : idx;
      const dir = index >= currentSlide ? "next" : "prev";
      showSlide(index, dir);
      startAutoSlide();
    });
  });

  nextButton.addEventListener("click", function () {
    nextSlide();
    startAutoSlide();
  });

  prevButton.addEventListener("click", function () {
    prevSlide();
    startAutoSlide();
  });

  startAutoSlide();
});
