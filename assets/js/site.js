(() => {
  const cinemaIntro = document.querySelector('[data-cinema-loader]');
  const root = document.documentElement;
  if (cinemaIntro && root.classList.contains('cinema-intro-pending')) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    try { sessionStorage.setItem('uscinemasIntroSeen', '1'); } catch (error) {}
    root.classList.remove('cinema-intro-pending');
    root.classList.add('cinema-intro-playing');
    cinemaIntro.classList.add('is-playing');
    window.setTimeout(() => {
      cinemaIntro.classList.add('is-finished');
      root.classList.remove('cinema-intro-playing');
      window.setTimeout(() => cinemaIntro.remove(), reducedMotion ? 220 : 380);
    }, reducedMotion ? 750 : 1550);
  }
  const header = document.querySelector('.site-header');
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.primary-nav');
  const lightbox = document.querySelector('#lightbox');
  const lightboxImage = lightbox?.querySelector('img');
  const galleryNav = lightbox?.querySelector('[data-gallery-nav]');
  const galleryCount = lightbox?.querySelector('[data-gallery-count]');
  const galleryPrevious = lightbox?.querySelector('[data-gallery-prev]');
  const galleryNext = lightbox?.querySelector('[data-gallery-next]');
  const galleryTiles = [...document.querySelectorAll('.gallery-page__grid .gallery-item[data-gallery-category]')];
  let activeGalleryGroup = [];
  let activeGalleryIndex = 0;
  const renderGallerySlide = index => {
    if (!activeGalleryGroup.length || !lightboxImage) return;
    activeGalleryIndex = (index + activeGalleryGroup.length) % activeGalleryGroup.length;
    const tile = activeGalleryGroup[activeGalleryIndex];
    lightboxImage.src = tile.dataset.lightbox;
    lightboxImage.alt = tile.querySelector('img')?.alt || 'US Cinemas gallery image';
    if (galleryCount) galleryCount.textContent = `${String(activeGalleryIndex + 1).padStart(2, '0')} / ${String(activeGalleryGroup.length).padStart(2, '0')} · ${tile.dataset.galleryCategory}`;
    if (galleryNav) galleryNav.hidden = false;
  };
  const statCounters = [...document.querySelectorAll('[data-counter]')];
  if (statCounters.length && 'IntersectionObserver' in window) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const animateCounter = element => {
      const target = Number(element.dataset.counter);
      const decimals = Number(element.dataset.decimals || 0);
      const suffix = element.dataset.suffix || '';
      if (reduceMotion || !Number.isFinite(target)) {
        element.textContent = `${target.toFixed(decimals)}${suffix}`;
        return;
      }
      const start = performance.now();
      const duration = 1100;
      const tick = now => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        element.textContent = `${(target * eased).toFixed(decimals)}${suffix}`;
        if (progress < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };
    const counterObserver = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      }
    }), { threshold: 0.45 });
    statCounters.forEach(counter => counterObserver.observe(counter));
  }
  document.querySelectorAll('[data-other-toggle]').forEach(select => {
    const fieldName = select.dataset.otherToggle;
    const field = document.querySelector(`[data-hidden-field="${CSS.escape(fieldName)}"]`);
    const input = field?.querySelector('input');
    const syncOtherField = () => {
      const show = select.value === 'Others';
      if (field) field.hidden = !show;
      if (input) {
        input.required = show;
        if (!show) input.value = '';
      }
    };
    select.addEventListener('change', syncOtherField);
    syncOtherField();
  });
  const closeLightbox = () => {
    if (!lightbox) return;
    lightbox.classList.remove('is-open');
    lightbox.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (galleryNav) galleryNav.hidden = true;
    activeGalleryGroup = [];
  };
  const syncHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 20);
  syncHeader();
  window.addEventListener('scroll', syncHeader, { passive: true });
  const closeMenu = () => {
    nav?.classList.remove('is-open');
    toggle?.setAttribute('aria-expanded', 'false');
    toggle?.setAttribute('aria-label', 'Open navigation');
  };
  toggle?.addEventListener('click', () => {
    const isOpen = nav?.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(Boolean(isOpen)));
    toggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
  });
  nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
  document.addEventListener('keydown', event => { if (event.key === 'Escape') closeMenu(); });
  document.addEventListener('click', event => {
    if (!nav?.classList.contains('is-open')) return;
    if (!nav.contains(event.target) && !toggle?.contains(event.target)) closeMenu();
  });
  window.addEventListener('resize', () => { if (window.innerWidth > 1180) closeMenu(); });
  document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (link.target || link.hasAttribute('download')) return;
    const destination = new URL(link.href, window.location.href);
    if (destination.origin !== window.location.origin || destination.pathname === window.location.pathname) return;
    event.preventDefault();
    closeMenu();
    document.body.classList.add('is-leaving');
    window.setTimeout(() => window.location.assign(destination.href), 260);
  });
  document.querySelectorAll('[data-lightbox]').forEach(button => button.addEventListener('click', () => {
    if (!lightbox || !lightboxImage) return;
    if (button.matches('.gallery-page__grid .gallery-item[data-gallery-category]')) {
      const category = button.dataset.galleryCategory;
      activeGalleryGroup = galleryTiles.filter(tile => tile.dataset.galleryCategory === category);
      activeGalleryIndex = activeGalleryGroup.indexOf(button);
      renderGallerySlide(activeGalleryIndex);
    } else {
      activeGalleryGroup = [];
      lightboxImage.src = button.dataset.lightbox;
      lightboxImage.alt = button.querySelector('img')?.alt || 'US Cinemas gallery image';
      if (galleryNav) galleryNav.hidden = true;
    }
    lightbox.classList.add('is-open');
    lightbox.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }));
  galleryPrevious?.addEventListener('click', () => renderGallerySlide(activeGalleryIndex - 1));
  galleryNext?.addEventListener('click', () => renderGallerySlide(activeGalleryIndex + 1));
  lightbox?.querySelector('.lightbox__close')?.addEventListener('click', closeLightbox);
  lightbox?.addEventListener('click', event => { if (event.target === lightbox) closeLightbox(); });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeLightbox();
    if (!lightbox?.classList.contains('is-open') || !activeGalleryGroup.length) return;
    if (event.key === 'ArrowLeft') renderGallerySlide(activeGalleryIndex - 1);
    if (event.key === 'ArrowRight') renderGallerySlide(activeGalleryIndex + 1);
  });
  const carousel = document.querySelector('[data-carousel]');
  if (carousel) {
    const slides = [...carousel.querySelectorAll('[data-slide]')];
    const dots = [...carousel.querySelectorAll('.carousel-dot')];
    const current = carousel.querySelector('[data-slide-current]');
    let active = 0;
    let timer;
    const show = index => {
      active = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        const selected = i === active;
        slide.classList.toggle('is-active', selected);
        slide.setAttribute('aria-hidden', String(!selected));
      });
      dots.forEach((dot, i) => {
        const selected = i === active;
        dot.classList.toggle('is-active', selected);
        dot.setAttribute('aria-selected', String(selected));
      });
      if (current) current.textContent = String(active + 1).padStart(2, '0');
    };
    const start = () => { window.clearInterval(timer); timer = window.setInterval(() => show(active + 1), 6000); };
    carousel.querySelector('[data-carousel-next]')?.addEventListener('click', () => { show(active + 1); start(); });
    carousel.querySelector('[data-carousel-prev]')?.addEventListener('click', () => { show(active - 1); start(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));
    carousel.addEventListener('mouseenter', () => window.clearInterval(timer));
    carousel.addEventListener('mouseleave', start);
    carousel.addEventListener('focusin', () => window.clearInterval(timer));
    carousel.addEventListener('focusout', start);
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) start();
  }
  const spaceCarousel = document.querySelector('[data-space-carousel]');
  if (spaceCarousel) {
    const slides = [...spaceCarousel.querySelectorAll('[data-space-slide]')];
    const dotsHost = spaceCarousel.querySelector('[data-space-dots]');
    let active = 0;
    let timer;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const dots = slides.map((slide, i) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.setAttribute('aria-label', `Show photo ${i + 1} of ${slides.length}`);
      button.addEventListener('click', () => { render(i); restart(); });
      dotsHost?.append(button);
      return button;
    });
    const render = index => {
      active = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        let offset = i - active;
        if (offset > slides.length / 2) offset -= slides.length;
        if (offset < -slides.length / 2) offset += slides.length;
        const distance = Math.abs(offset);
        slide.style.setProperty('--offset', String(offset));
        slide.style.setProperty('--depth', String(distance === 0 ? 60 : distance === 1 ? -75 : -230));
        slide.style.setProperty('--turn', String(offset * -22));
        slide.style.setProperty('--slide-scale', distance === 0 ? '1' : distance === 1 ? '.82' : '.68');
        slide.style.setProperty('--slide-opacity', distance === 1 ? '.58' : '.25');
        slide.classList.toggle('is-current', distance === 0);
        slide.classList.toggle('is-visible', distance <= 2);
        slide.setAttribute('aria-hidden', String(distance !== 0));
        dots[i]?.setAttribute('aria-current', String(i === active));
      });
    };
    const restart = () => {
      window.clearInterval(timer);
      if (!reducedMotion) timer = window.setInterval(() => render(active + 1), 5200);
    };
    spaceCarousel.querySelector('[data-space-next]')?.addEventListener('click', () => { render(active + 1); restart(); });
    spaceCarousel.querySelector('[data-space-prev]')?.addEventListener('click', () => { render(active - 1); restart(); });
    spaceCarousel.addEventListener('mouseenter', () => window.clearInterval(timer));
    spaceCarousel.addEventListener('mouseleave', restart);
    spaceCarousel.addEventListener('focusin', () => window.clearInterval(timer));
    spaceCarousel.addEventListener('focusout', event => { if (!spaceCarousel.contains(event.relatedTarget)) restart(); });
    document.addEventListener('visibilitychange', () => document.hidden ? window.clearInterval(timer) : restart());
    render(0);
    restart();
  }
  const testimonialSlider = document.querySelector('[data-testimonial-slider]');
  if (testimonialSlider) {
    const slides = [...testimonialSlider.querySelectorAll('[data-testimonial-slide]')];
    const dotsHost = testimonialSlider.querySelector('[data-testimonial-dots]');
    let active = 0;
    let timer;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const dots = slides.map((slide, i) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.setAttribute('aria-label', `Show testimonial ${i + 1} of ${slides.length}`);
      button.addEventListener('click', () => { render(i); restart(); });
      dotsHost?.append(button);
      return button;
    });
    const render = index => {
      active = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        const selected = i === active;
        slide.classList.toggle('is-active', selected);
        slide.setAttribute('aria-hidden', String(!selected));
        dots[i]?.setAttribute('aria-current', String(selected));
      });
    };
    const restart = () => {
      window.clearInterval(timer);
      if (!reducedMotion) timer = window.setInterval(() => render(active + 1), 6200);
    };
    testimonialSlider.querySelector('[data-testimonial-next]')?.addEventListener('click', () => { render(active + 1); restart(); });
    testimonialSlider.querySelector('[data-testimonial-prev]')?.addEventListener('click', () => { render(active - 1); restart(); });
    testimonialSlider.addEventListener('mouseenter', () => window.clearInterval(timer));
    testimonialSlider.addEventListener('mouseleave', restart);
    testimonialSlider.addEventListener('focusin', () => window.clearInterval(timer));
    testimonialSlider.addEventListener('focusout', event => { if (!testimonialSlider.contains(event.relatedTarget)) restart(); });
    document.addEventListener('visibilitychange', () => document.hidden ? window.clearInterval(timer) : restart());
    render(0);
    restart();
  }
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); }
    }), { threshold: 0.12 });
    document.querySelectorAll('.intro__main,.intro__image-wrap,.section-heading,.screen-card,.details__visual,.details__copy,.dining__copy,.dining__image,.gallery-item,.location-card,.branch-feature,.upcoming-projects__card,.offer-card,.bulk-types article,.space-carousel,.testimonials__intro,.testimonial-slider').forEach(el => { el.classList.add('reveal'); observer.observe(el); });
  }
})();
