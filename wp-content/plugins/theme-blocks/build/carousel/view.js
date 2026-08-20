/******/ (() => { // webpackBootstrap
/*!******************************!*\
  !*** ./src/carousel/view.js ***!
  \******************************/
document.addEventListener('DOMContentLoaded', () => {
  const carousels = document.querySelectorAll('.carousel');
  carousels.forEach(carousel => {
    const track = carousel.querySelector('.carousel-track');
    if (!track) return;
    const viewport = carousel.querySelector('.carousel-viewport');
    const slides = Array.from(track.children);
    if (!slides.length) return;
    const prevBtn = carousel.querySelector('.carousel-btn.prev');
    const nextBtn = carousel.querySelector('.carousel-btn.next');
    const dotsNav = carousel.querySelector('.carousel-dots');
    const isAutoplay = carousel.dataset.autoplay === 'true';

    // 1. Set viewport width based on navigation presence
    if (viewport) {
      const hasNavigation = Boolean(prevBtn || nextBtn);
      viewport.style.width = hasNavigation ? '75%' : '100%';
    }

    // Base items to show configured via block attribute
    const baseItemsToShow = parseInt(carousel.dataset.itemsToShow, 10) || 1;
    let currentIndex = 0;
    const autoplayDelay = 3000;
    let autoplayTimer = null;

    // 2. Calculate items to show based on screen width
    function getEffectiveItems() {
      if (baseItemsToShow <= 1) {
        return 1;
      }
      const width = window.innerWidth;
      if (width < 600) {
        return 1;
      }
      if (width < 1024) {
        return Math.min(2, slides.length);
      }
      return Math.min(baseItemsToShow, slides.length);
    }
    let effectiveItems = getEffectiveItems();
    let maxIndex = Math.max(0, slides.length - effectiveItems);

    // 3. Re-render indicator dots based on maxIndex
    function renderDots() {
      if (!dotsNav) return;
      dotsNav.innerHTML = '';
      const dotCount = maxIndex + 1;
      for (let i = 0; i < dotCount; i++) {
        const dot = document.createElement('button');
        dot.classList.add('dot');
        dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
        if (i === currentIndex) dot.classList.add('active');
        dotsNav.appendChild(dot);
      }
    }

    // 4. Core function to transition slides
    function updateCarousel(index) {
      effectiveItems = getEffectiveItems();
      maxIndex = Math.max(0, slides.length - effectiveItems);

      // Clamp index within bounds
      if (index < 0) {
        currentIndex = maxIndex;
      } else if (index > maxIndex) {
        currentIndex = 0;
      } else {
        currentIndex = index;
      }
      const gap = effectiveItems > 1 ? '20px' : '0px';

      // Update CSS Custom Properties on track
      track.style.setProperty('--items-to-show', effectiveItems);
      track.style.setProperty('gap', gap);

      // Translate track considering gap width
      if (effectiveItems > 1) {
        track.style.transform = `translateX(calc(-${currentIndex} * (100% + ${gap}) / ${effectiveItems}))`;
      } else {
        track.style.transform = `translateX(-${currentIndex * 100}%)`;
      }

      // Sync dot state
      if (dotsNav) {
        const dots = Array.from(dotsNav.children);
        dots.forEach((dot, idx) => {
          dot.classList.toggle('active', idx === currentIndex);
        });
      }
    }

    // 5. Navigation click handlers
    if (nextBtn) {
      nextBtn.addEventListener('click', () => updateCarousel(currentIndex + 1));
    }
    if (prevBtn) {
      prevBtn.addEventListener('click', () => updateCarousel(currentIndex - 1));
    }
    if (dotsNav) {
      dotsNav.addEventListener('click', e => {
        const targetDot = e.target.closest('.dot');
        if (!targetDot) return;
        const dots = Array.from(dotsNav.children);
        const targetIndex = dots.indexOf(targetDot);
        if (targetIndex !== -1) {
          updateCarousel(targetIndex);
        }
      });
    }

    // 6. Screen resize handler (only attached if baseItemsToShow > 1)
    if (baseItemsToShow > 1) {
      let resizeTimer;
      window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
          effectiveItems = getEffectiveItems();
          maxIndex = Math.max(0, slides.length - effectiveItems);

          // Prevent index from exceeding max bounds after resize
          if (currentIndex > maxIndex) {
            currentIndex = maxIndex;
          }
          renderDots();
          updateCarousel(currentIndex);
        }, 100);
      });
    }

    // 7. Autoplay logic
    function startAutoplay() {
      if (!isAutoplay) return;
      stopAutoplay();
      autoplayTimer = setInterval(() => {
        updateCarousel(currentIndex + 1);
      }, autoplayDelay);
    }
    function stopAutoplay() {
      if (autoplayTimer) {
        clearInterval(autoplayTimer);
        autoplayTimer = null;
      }
    }
    carousel.addEventListener('mouseenter', stopAutoplay);
    carousel.addEventListener('mouseleave', startAutoplay);

    // Initial setup
    renderDots();
    updateCarousel(0);
    startAutoplay();
  });
});
/******/ })()
;
//# sourceMappingURL=view.js.map