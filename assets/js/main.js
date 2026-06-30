/**
 * ProServe Theme — main.js
 */
(function () {
  'use strict';

  /* ── Mobile Menu ── */
  const toggle   = document.querySelector('.menu-toggle');
  const overlay  = document.getElementById('mobile-menu');

  if (toggle && overlay) {
    toggle.addEventListener('click', function () {
      const expanded = this.getAttribute('aria-expanded') === 'true';
      this.setAttribute('aria-expanded', !expanded);
      overlay.classList.toggle('is-open');
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
      if (!toggle.contains(e.target) && !overlay.contains(e.target)) {
        toggle.setAttribute('aria-expanded', 'false');
        overlay.classList.remove('is-open');
      }
    });

    // Close on ESC
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        toggle.setAttribute('aria-expanded', 'false');
        overlay.classList.remove('is-open');
        toggle.focus();
      }
    });
  }

  /* ── Header Scroll State ── */
  const header = document.querySelector('.site-header');
  if (header) {
    function updateHeader() {
      header.classList.toggle('scrolled', window.scrollY > 20);
    }
    window.addEventListener('scroll', updateHeader, { passive: true });
    updateHeader();
  }

  /* ── Contact form success message ── */
  const params = new URLSearchParams(window.location.search);
  if (params.get('sent') === '1') {
    const banner = document.createElement('div');
    banner.setAttribute('role', 'alert');
    banner.style.cssText = 'position:fixed;top:80px;right:24px;z-index:9999;background:#059669;color:white;padding:16px 24px;border-radius:8px;font-weight:600;font-size:14px;box-shadow:0 8px 32px rgba(0,0,0,0.2);';
    banner.textContent = 'Message sent! We\'ll be in touch within one business day.';
    document.body.appendChild(banner);
    setTimeout(function () { banner.remove(); }, 5000);
  }

  /* ── Smooth scroll for anchor links ── */
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ── Scroll-reveal for cards ── */
  if ('IntersectionObserver' in window) {
    const revealStyle = document.createElement('style');
    revealStyle.textContent = '.reveal{opacity:0;transform:translateY(20px);transition:opacity .5s ease,transform .5s ease;}.reveal.is-visible{opacity:1;transform:none;}';
    document.head.appendChild(revealStyle);

    const targets = document.querySelectorAll('.card, .blog-card, .location-card, .review-card, .team-card, .service-item');
    const observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });

    targets.forEach(function (el) {
      el.classList.add('reveal');
      observer.observe(el);
    });
  }

})();
