/**
 * Oryx.AI — Main JavaScript
 * Vanilla JS only: slider, counters, filter, mobile menu, language switcher
 *
 * @package Oryx_AI
 */
(function () {
  'use strict';

  /* ===== DOM Ready ===== */
  document.addEventListener('DOMContentLoaded', init);

  function init() {
    initHeader();
    initMobileMenu();
    initHeroSlider();
    initStatsCounter();
    initPortfolioFilter();
    initTestimonialsSlider();
    initPricingToggle();
    initLanguageSwitcher();
    initSmoothScroll();
  }

  /* ===== Sticky Header ===== */
  function initHeader() {
    const header = document.querySelector('.oryx-header');
    if (!header) return;
    const onScroll = () => {
      header.classList.toggle('oryx-header--scrolled', window.scrollY > 50);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ===== Mobile Menu ===== */
  function initMobileMenu() {
    const hamburger = document.querySelector('.oryx-hamburger');
    const mobileMenu = document.querySelector('.oryx-mobile-menu');
    if (!hamburger || !mobileMenu) return;

    hamburger.addEventListener('click', () => {
      const isOpen = mobileMenu.classList.toggle('oryx-mobile-menu--open');
      hamburger.classList.toggle('oryx-hamburger--open', isOpen);
      hamburger.setAttribute('aria-expanded', isOpen);
      document.body.style.overflow = isOpen ? 'hidden' : '';
    });

    mobileMenu.querySelectorAll('.oryx-mobile-menu__link').forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.remove('oryx-mobile-menu--open');
        hamburger.classList.remove('oryx-hamburger--open');
        hamburger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      });
    });
  }

  /* ===== Hero Slider ===== */
  function initHeroSlider() {
    const slides = document.querySelectorAll('.oryx-hero__slide');
    const dots = document.querySelectorAll('.oryx-hero__dot');
    if (slides.length === 0) return;

    let current = 0;
    let interval;

    function goTo(index) {
      slides[current].classList.remove('oryx-hero__slide--active');
      if (dots[current]) dots[current].classList.remove('oryx-hero__dot--active');
      current = (index + slides.length) % slides.length;
      slides[current].classList.add('oryx-hero__slide--active');
      if (dots[current]) dots[current].classList.add('oryx-hero__dot--active');
    }

    function startAuto() {
      interval = setInterval(() => goTo(current + 1), 6000);
    }

    function resetAuto() {
      clearInterval(interval);
      startAuto();
    }

    dots.forEach((dot, i) => {
      dot.addEventListener('click', () => { goTo(i); resetAuto(); });
    });

    startAuto();
  }

  /* ===== Stats Counter (Intersection Observer) ===== */
  function initStatsCounter() {
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length === 0) return;

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
  }

  function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-count'), 10);
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 2000;
    const start = performance.now();

    function update(now) {
      const elapsed = now - start;
      const progress = Math.min(elapsed / duration, 1);
      const ease = 1 - Math.pow(1 - progress, 4); // ease-out quart
      const value = Math.floor(ease * target);
      el.innerHTML = '<span>' + value + suffix + '</span>';
      if (progress < 1) requestAnimationFrame(update);
    }

    requestAnimationFrame(update);
  }

  /* ===== Portfolio Filter ===== */
  function initPortfolioFilter() {
    const filters = document.querySelectorAll('.oryx-portfolio__filter');
    const cards = document.querySelectorAll('.oryx-portfolio-card');
    if (filters.length === 0) return;

    filters.forEach(btn => {
      btn.addEventListener('click', () => {
        const category = btn.getAttribute('data-filter');

        filters.forEach(f => f.classList.remove('oryx-portfolio__filter--active'));
        btn.classList.add('oryx-portfolio__filter--active');

        cards.forEach(card => {
          const cat = card.getAttribute('data-category');
          if (category === 'all' || cat === category) {
            card.style.display = '';
            card.style.animation = 'fadeIn 0.4s ease';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });
  }

  /* ===== Testimonials Auto-Rotate ===== */
  function initTestimonialsSlider() {
    const cards = document.querySelectorAll('.oryx-testimonial-card');
    if (cards.length === 0) return;

    let current = 0;

    function next() {
      cards[current].classList.remove('oryx-testimonial-card--active');
      current = (current + 1) % cards.length;
      cards[current].classList.add('oryx-testimonial-card--active');
    }

    setInterval(next, 5000);
  }

  /* ===== Pricing Toggle ===== */
  function initPricingToggle() {
    const toggle = document.querySelector('.oryx-pricing__switch');
    if (!toggle) return;

    const monthlyLabel = document.querySelector('.oryx-pricing__toggle-label--monthly');
    const annualLabel = document.querySelector('.oryx-pricing__toggle-label--annual');
    const monthlyPrices = document.querySelectorAll('[data-price-monthly]');
    const annualPrices = document.querySelectorAll('[data-price-annual]');

    let isAnnual = false;

    toggle.addEventListener('click', () => {
      isAnnual = !isAnnual;
      toggle.classList.toggle('oryx-pricing__switch--annual', isAnnual);

      if (monthlyLabel) monthlyLabel.classList.toggle('oryx-pricing__toggle-label--active', !isAnnual);
      if (annualLabel) annualLabel.classList.toggle('oryx-pricing__toggle-label--active', isAnnual);

      monthlyPrices.forEach(el => { el.style.display = isAnnual ? 'none' : ''; });
      annualPrices.forEach(el => { el.style.display = isAnnual ? '' : 'none'; });
    });
  }

  /* ===== Language Switcher ===== */
  function initLanguageSwitcher() {
    const buttons = document.querySelectorAll('.oryx-lang-switch__btn');
    if (buttons.length === 0) return;

    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        const lang = btn.getAttribute('data-lang');

        buttons.forEach(b => b.classList.remove('oryx-lang-switch__btn--active'));
        btn.classList.add('oryx-lang-switch__btn--active');

        // Toggle text direction
        if (lang === 'ar') {
          document.documentElement.setAttribute('dir', 'rtl');
          document.documentElement.setAttribute('lang', 'ar');
          document.body.style.fontFamily = "var(--oryx-font-ar)";
        } else {
          document.documentElement.setAttribute('dir', 'ltr');
          document.documentElement.setAttribute('lang', 'en');
          document.body.style.fontFamily = "var(--oryx-font-en)";
        }

        // Show/hide lang-tagged content
        document.querySelectorAll('[data-lang-content]').forEach(el => {
          const elLang = el.getAttribute('data-lang-content');
          el.style.display = (elLang === lang) ? '' : 'none';
        });
      });
    });
  }

  /* ===== Smooth Scroll ===== */
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(link => {
      link.addEventListener('click', (e) => {
        const target = document.querySelector(link.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  }

})();
