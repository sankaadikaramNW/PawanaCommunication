/* Pawana Communication — Public Frontend & GSAP/Swiper Controller */
(function () {
  'use strict';

  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const cfg = window.PAWANA_CONFIG || { baseUrl: '/', apiProductsUrl: '/api/products.php', whatsappNumber: '94771234567' };

  function initLucide() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
  }

  /* --------------------------------------------------------------------------
   * 1. Brand Intro Animation (Three.js / Canvas Particle 3D Logo Reveal)
   * ------------------------------------------------------------------------ */
  let heroEntranceCallback = null;

  function initBrandIntro() {
    const overlay = document.getElementById('pawana-intro-overlay');
    if (!overlay) return false;

    const markSeen = () => {
      try { sessionStorage.setItem('pawana_intro_seen', '1'); } catch (e) {}
    };

    if (prefersReduced) {
      overlay.style.display = 'none';
      markSeen();
      return false;
    }

    let seen = false;
    try { seen = sessionStorage.getItem('pawana_intro_seen') === '1'; } catch (e) {}
    const forceReplay = window.location.search.indexOf('replay_intro=1') !== -1;
    if (seen && !forceReplay) {
      overlay.style.display = 'none';
      return false;
    }

    let dismissed = false;
    let particleCtrl = null;
    let safetyTimer = 0;

    const onEsc = (e) => {
      if (e.key === 'Escape' && !dismissed && overlay.style.display !== 'none') {
        dismiss();
      }
    };

    const dismiss = () => {
      if (dismissed) return;
      dismissed = true;
      clearTimeout(safetyTimer);
      document.removeEventListener('keydown', onEsc);
      markSeen();

      if (typeof heroEntranceCallback === 'function') {
        heroEntranceCallback();
        heroEntranceCallback = null;
      }

      const cleanupAndHide = () => {
        if (particleCtrl && typeof particleCtrl.destroy === 'function') {
          particleCtrl.destroy();
          particleCtrl = null;
        }
        overlay.style.display = 'none';
      };

      if (window.gsap) {
        window.gsap.to(overlay, {
          opacity: 0,
          scale: 1.03,
          duration: 0.55,
          ease: 'power2.inOut',
          onComplete: cleanupAndHide
        });
      } else {
        cleanupAndHide();
      }
    };

    document.getElementById('skip-intro-btn')?.addEventListener('click', dismiss);
    document.addEventListener('keydown', onEsc);

    // Safety fallback so initial website rendering is never blocked
    safetyTimer = setTimeout(dismiss, 6800);

    if (window.PawanaParticleIntro && typeof window.PawanaParticleIntro.start === 'function' && window.gsap) {
      particleCtrl = window.PawanaParticleIntro.start({
        overlay: overlay,
        onComplete: dismiss
      });
    } else if (window.gsap) {
      const logoImg = document.getElementById('intro-logo-img');
      const tl = window.gsap.timeline({ onComplete: dismiss });
      if (logoImg) {
        tl.fromTo(logoImg, { opacity: 0, scale: 0.92 }, { opacity: 1, scale: 1, duration: 1.1, ease: 'power2.out' })
          .to({}, { duration: 1.0 });
      } else {
        setTimeout(dismiss, 1400);
      }
    } else {
      setTimeout(dismiss, 1400);
    }

    return true;
  }

  /* --------------------------------------------------------------------------
   * 2. Hero Split-Layout Showcase: GSAP 3 Entrance, Ambient Motion & Swiper
   * ------------------------------------------------------------------------ */
  function playHeroSlideEntrance(slideEl) {
    if (!slideEl || !window.gsap || prefersReduced) return;
    const gsap = window.gsap;

    const eyebrow = slideEl.querySelector('.hero-eyebrow');
    const lineInners = slideEl.querySelectorAll('.hero-line-inner');
    const highlightBars = slideEl.querySelectorAll('.hero-highlight-bar');
    const desc = slideEl.querySelector('.hero-desc');
    const ctas = slideEl.querySelectorAll('.hero-cta-btn');
    const visualCard = slideEl.querySelector('.hero-image-card');
    const decos = slideEl.querySelectorAll('.hero-deco-ring, .hero-deco-ring-2');
    const floatBadges = slideEl.querySelectorAll('.hero-float-badge, .hero-float-badge-alt');

    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });

    if (eyebrow) {
      tl.fromTo(eyebrow, { y: 14, opacity: 0 }, { y: 0, opacity: 1, duration: 0.48, clearProps: 'transform,opacity' }, 0);
    }
    if (lineInners.length) {
      tl.fromTo(lineInners, { yPercent: 105, opacity: 0 }, { yPercent: 0, opacity: 1, duration: 0.65, stagger: 0.12, clearProps: 'transform,opacity' }, 0.08);
    }
    if (highlightBars.length) {
      tl.fromTo(highlightBars, { scaleX: 0 }, { scaleX: 1, duration: 0.55, ease: 'power2.out', clearProps: 'transform' }, 0.42);
    }
    if (desc) {
      tl.fromTo(desc, { y: 18, opacity: 0 }, { y: 0, opacity: 1, duration: 0.55, clearProps: 'transform,opacity' }, 0.28);
    }
    if (ctas.length) {
      tl.fromTo(ctas, { y: 14, scale: 0.94, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.45, stagger: 0.09, ease: 'back.out(1.4)', clearProps: 'transform,opacity' }, 0.38);
    }
    if (visualCard) {
      tl.fromTo(visualCard, { x: 40, scale: 0.96, opacity: 0 }, { x: 0, scale: 1, opacity: 1, duration: 0.72, clearProps: 'opacity' }, 0.15);
    }
    if (decos.length) {
      tl.fromTo(decos, { scale: 0.85, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.6, stagger: 0.1, clearProps: 'opacity' }, 0.25);
    }
    if (floatBadges.length) {
      tl.fromTo(floatBadges, { y: 16, scale: 0.92, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.5, stagger: 0.12, ease: 'back.out(1.5)', clearProps: 'opacity' }, 0.5);
    }
  }

  function initHeroAmbientMotion() {
    if (!window.gsap || prefersReduced) return;
    const gsap = window.gsap;

    // Gentle floating motion on the hero image card and decorative chips
    gsap.to('.hero-image-card', {
      y: -7,
      duration: 3.6,
      ease: 'sine.inOut',
      yoyo: true,
      repeat: -1,
    });

    gsap.to('.hero-float-badge', {
      y: -6,
      duration: 2.9,
      ease: 'sine.inOut',
      yoyo: true,
      repeat: -1,
      delay: 0.4,
    });

    gsap.to('.hero-float-badge-alt', {
      y: 6,
      duration: 3.3,
      ease: 'sine.inOut',
      yoyo: true,
      repeat: -1,
      delay: 0.8,
    });

    // Slow ambient background lighting and decorative movement
    gsap.to('.hero-ambient-glow', {
      x: 18,
      y: 14,
      scale: 1.06,
      duration: 7,
      ease: 'sine.inOut',
      yoyo: true,
      repeat: -1,
    });

    gsap.to('.hero-ambient-glow-alt', {
      x: -14,
      y: -12,
      scale: 1.05,
      duration: 8.5,
      ease: 'sine.inOut',
      yoyo: true,
      repeat: -1,
    });

    gsap.to('.hero-deco-ring', {
      rotation: -2,
      y: -5,
      duration: 5,
      ease: 'sine.inOut',
      yoyo: true,
      repeat: -1,
    });

    // Subtle ScrollTrigger parallax for the hero visual column
    if (window.ScrollTrigger) {
      gsap.registerPlugin(window.ScrollTrigger);
      const heroSec = document.getElementById('hero-section');
      const visualWrap = document.querySelector('.hero-visual-wrap');
      if (heroSec && visualWrap) {
        gsap.to(visualWrap, {
          yPercent: -6,
          ease: 'none',
          scrollTrigger: {
            trigger: heroSec,
            start: 'top top',
            end: 'bottom top',
            scrub: 0.8,
          }
        });
      }
    }
  }

  function initHeroSlider(waitForIntro) {
    const container = document.querySelector('.pawana-hero-swiper');
    if (!container) return;

    const slides = container.querySelectorAll('.swiper-slide');
    const hasMultiple = slides.length > 1;

    const triggerInitialEntrance = (activeSlide) => {
      if (waitForIntro) {
        heroEntranceCallback = () => playHeroSlideEntrance(activeSlide);
      } else {
        playHeroSlideEntrance(activeSlide);
      }
    };

    if (typeof window.Swiper === 'undefined' || !hasMultiple) {
      triggerInitialEntrance(slides[0]);
      initHeroAmbientMotion();
      return;
    }

    let isPaused = false;
    const pauseBtn = document.getElementById('hero-pause');

    const swiper = new window.Swiper(container, {
      loop: true,
      speed: 650,
      autoplay: {
        delay: 7000,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      navigation: {
        nextEl: '#hero-next',
        prevEl: '#hero-prev',
      },
      pagination: {
        el: '#hero-pagination',
        clickable: true,
      },
      on: {
        init(sw) {
          triggerInitialEntrance(sw.slides[sw.activeIndex]);
        },
        slideChangeTransitionStart(sw) {
          playHeroSlideEntrance(sw.slides[sw.activeIndex]);
        }
      }
    });

    initHeroAmbientMotion();

    if (pauseBtn && swiper.autoplay) {
      pauseBtn.addEventListener('click', () => {
        isPaused = !isPaused;
        if (isPaused) {
          swiper.autoplay.stop();
          pauseBtn.setAttribute('aria-label', 'Resume automatic slider');
          pauseBtn.innerHTML = '<i data-lucide="play" class="w-3.5 h-3.5"></i>';
        } else {
          swiper.autoplay.start();
          pauseBtn.setAttribute('aria-label', 'Pause automatic slider');
          pauseBtn.innerHTML = '<i data-lucide="pause" class="w-3.5 h-3.5"></i>';
        }
        initLucide();
      });
    }

    document.addEventListener('visibilitychange', () => {
      if (!swiper.autoplay || isPaused) return;
      if (document.hidden) {
        swiper.autoplay.stop();
      } else {
        swiper.autoplay.start();
      }
    });
  }

  /* --------------------------------------------------------------------------
   * 3. GSAP ScrollTrigger Section, Benefits & Card Animations
   * ------------------------------------------------------------------------ */
  function initScrollAnimations() {
    if (!window.gsap || !window.ScrollTrigger || prefersReduced) return;
    const gsap = window.gsap;
    gsap.registerPlugin(window.ScrollTrigger);

    // Reveal bottom hero trust indicators when entering viewport
    const heroBenefits = gsap.utils.toArray('.hero-benefit-item');
    const benefitsWrap = document.getElementById('hero-benefits-strip');
    if (heroBenefits.length && benefitsWrap) {
      gsap.from(heroBenefits, {
        y: 18,
        opacity: 0,
        duration: 0.5,
        stagger: 0.1,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: { trigger: benefitsWrap, start: 'top 92%', once: true }
      });
    }

    gsap.utils.toArray('.reveal-section').forEach((sec) => {
      gsap.from(sec, {
        y: 22,
        opacity: 0,
        duration: 0.5,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: { trigger: sec, start: 'top 88%', once: true }
      });
    });

    const catCards = gsap.utils.toArray('.category-card-anim');
    if (catCards.length) {
      gsap.from(catCards, {
        y: 16,
        opacity: 0,
        duration: 0.4,
        stagger: 0.045,
        ease: 'power2.out',
        clearProps: 'transform,opacity',
        scrollTrigger: { trigger: '#categories-section', start: 'top 85%', once: true }
      });
    }
  }

  /* --------------------------------------------------------------------------
   * 4. Product Quick View Modal (AJAX Fetch from MySQL Backend)
   * ------------------------------------------------------------------------ */
  const modalEl = document.getElementById('product-modal');

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str == null ? '' : String(str);
    return div.innerHTML;
  }

  async function openQuickView(productId) {
    if (!modalEl || !productId) return;
    try {
      const res = await fetch(`${cfg.apiProductsUrl}?id=${encodeURIComponent(productId)}`, {
        headers: { 'Accept': 'application/json' }
      });
      if (!res.ok) return;
      const data = await res.json();
      if (!data || !data.product) return;
      const p = data.product;

      document.getElementById('modal-product-cat').textContent = p.category_name || '';
      document.getElementById('modal-product-title').textContent = p.name || '';

      const img = document.getElementById('modal-product-img');
      img.src = p.image_url || '';
      img.alt = p.name || '';

      document.getElementById('modal-product-price').textContent = p.price_formatted || '';

      const oldPriceEl = document.getElementById('modal-product-old-price');
      if (p.old_price_formatted) {
        oldPriceEl.textContent = p.old_price_formatted;
        oldPriceEl.classList.remove('hidden');
      } else {
        oldPriceEl.classList.add('hidden');
      }

      const brandEl = document.getElementById('modal-product-brand');
      if (p.brand) {
        brandEl.textContent = `Brand: ${p.brand}`;
        brandEl.classList.remove('hidden');
      } else {
        brandEl.classList.add('hidden');
      }

      const stockEl = document.getElementById('modal-product-stock');
      stockEl.textContent = p.stock_label || 'In Stock';
      stockEl.className = `${p.stock_class || 'bg-success-tint text-on-success-tint'} px-3 py-1 rounded-full font-label text-label-sm`;

      document.getElementById('modal-product-desc').textContent = p.description || p.short_description || '';

      const specsList = document.getElementById('modal-product-specs');
      const specs = Array.isArray(p.specifications_list) ? p.specifications_list : [];
      specsList.innerHTML = specs.length
        ? specs.map((s) => `<li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-primary shrink-0"></span><span>${escapeHtml(s)}</span></li>`).join('')
        : '<li class="text-secondary-text">Visit our store or inquire on WhatsApp for detailed specifications.</li>';

      document.getElementById('modal-detail-page-link').href = p.detail_url || '#';
      document.getElementById('modal-whatsapp-link').href = p.whatsapp_url || '#';

      modalEl.showModal();
      initLucide();
    } catch (err) {
      // Fallback: silent fail without breaking UX
    }
  }

  function bindQuickViewButtons(scope = document) {
    scope.querySelectorAll('.quick-view-btn').forEach((btn) => {
      if (btn.dataset.bound === '1') return;
      btn.dataset.bound = '1';
      btn.addEventListener('click', () => openQuickView(btn.getAttribute('data-product-id')));
    });
  }

  /* --------------------------------------------------------------------------
   * 5. Homepage Live Category Filter Pills (AJAX)
   * ------------------------------------------------------------------------ */
  function initHomepageFilters() {
    const gridEl = document.getElementById('products-grid');
    const pillsWrap = document.getElementById('product-filter-pills');
    const noMsg = document.getElementById('no-products-msg');
    if (!gridEl || !pillsWrap) return;

    let activeGroup = 'all';

    async function loadFiltered(filterType, filterValue) {
      gridEl.style.opacity = '0.55';
      const params = new URLSearchParams({ limit: '10' });
      if (filterType === 'group' && filterValue !== 'all') {
        params.set('group', filterValue);
      } else if (filterType === 'category' && filterValue !== 'all') {
        params.set('category', filterValue);
      }

      try {
        const res = await fetch(`${cfg.apiProductsUrl}?${params.toString()}`, {
          headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) return;
        const data = await res.json();
        const items = data.products || [];

        gridEl.innerHTML = '';
        if (items.length === 0) {
          noMsg?.classList.remove('hidden');
        } else {
          noMsg?.classList.add('hidden');
          items.forEach((p) => {
            const card = document.createElement('article');
            card.className = 'product-card bg-surface border border-border rounded-md p-3.5 shadow-sm hover:shadow-md transition-all duration-state-change hover:-translate-y-0.5 flex flex-col justify-between gap-3';
            card.innerHTML = `
              <div>
                <a href="${escapeHtml(p.detail_url)}" class="relative bg-background rounded-sm p-3 flex items-center justify-center aspect-square overflow-hidden mb-3 block group">
                  <span class="absolute top-2 left-2 ${escapeHtml(p.stock_class)} px-2 py-0.5 rounded-full font-label text-label-sm z-10">${escapeHtml(p.stock_label)}</span>
                  ${p.is_new_arrival ? '<span class="absolute top-2 right-2 bg-primary text-on-primary px-2 py-0.5 rounded-full font-label text-label-sm z-10">New</span>' : (p.old_price_formatted ? '<span class="absolute top-2 right-2 bg-promo-tint text-on-promo-tint px-2 py-0.5 rounded-full font-label text-label-sm z-10">Offer</span>' : '')}
                  <img src="${escapeHtml(p.image_url)}" alt="${escapeHtml(p.name)}" loading="lazy" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-surface-enter">
                </a>
                <span class="block font-label text-label-sm text-secondary-text">${escapeHtml(p.category_name)}${p.brand ? ' &middot; ' + escapeHtml(p.brand) : ''}</span>
                <h3 class="font-title text-title-sm text-on-surface mt-0.5 line-clamp-2"><a href="${escapeHtml(p.detail_url)}" class="hover:text-primary transition-colors">${escapeHtml(p.name)}</a></h3>
                <div class="flex flex-wrap items-baseline gap-2 mt-1">
                  <p class="font-title text-title-md text-primary tabular-nums">${escapeHtml(p.price_formatted)}</p>
                  ${p.old_price_formatted ? `<span class="font-body text-body-sm text-secondary-text line-through tabular-nums">${escapeHtml(p.old_price_formatted)}</span>` : ''}
                </div>
              </div>
              <footer class="flex items-center gap-2 pt-2.5 border-t border-border">
                <button type="button" data-product-id="${Number(p.id)}" class="quick-view-btn flex-1 inline-flex items-center justify-center bg-primary-light hover:bg-primary text-primary hover:text-on-primary px-3 py-2 rounded-sm font-label text-label-md transition-colors duration-state-change">
                  <span>Quick View</span>
                </button>
                <a href="${escapeHtml(p.detail_url)}" aria-label="View full details for ${escapeHtml(p.name)}" class="inline-flex items-center justify-center w-9 h-9 rounded-sm border border-border text-secondary-text hover:text-primary hover:border-primary transition-colors duration-state-change shrink-0">
                  <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
                <a href="${escapeHtml(p.whatsapp_url)}" target="_blank" rel="noopener noreferrer" aria-label="Inquire about ${escapeHtml(p.name)} on WhatsApp" class="inline-flex items-center justify-center w-9 h-9 rounded-sm bg-success-tint text-on-success-tint hover:bg-whatsapp hover:text-on-whatsapp transition-colors duration-state-change shrink-0">
                  <i data-lucide="message-circle" class="w-4 h-4"></i>
                </a>
              </footer>
            `;
            gridEl.appendChild(card);
          });
          initLucide();
          bindQuickViewButtons(gridEl);
          if (window.gsap && !prefersReduced) {
            window.gsap.fromTo(gridEl.children, { y: 12, opacity: 0 }, { y: 0, opacity: 1, duration: 0.32, stagger: 0.03, ease: 'power2.out' });
          }
        }
      } finally {
        gridEl.style.opacity = '1';
      }
    }

    function updatePills(groupVal) {
      activeGroup = groupVal;
      pillsWrap.querySelectorAll('.filter-pill').forEach((pill) => {
        const match = pill.getAttribute('data-filter') === groupVal;
        pill.className = match
          ? 'filter-pill px-3.5 py-1.5 rounded-full font-label text-label-md bg-primary text-on-primary transition-colors duration-state-change'
          : 'filter-pill px-3.5 py-1.5 rounded-full font-label text-label-md bg-surface border border-border text-on-surface hover:border-primary transition-colors duration-state-change';
      });
    }

    pillsWrap.querySelectorAll('.filter-pill').forEach((pill) => {
      pill.addEventListener('click', () => {
        const val = pill.getAttribute('data-filter') || 'all';
        updatePills(val);
        loadFiltered('group', val);
      });
    });

    document.querySelectorAll('[data-filter-group]').forEach((link) => {
      link.addEventListener('click', () => {
        const g = link.getAttribute('data-filter-group');
        if (g) {
          updatePills(g);
          loadFiltered('group', g);
        }
      });
    });
  }

  /* --------------------------------------------------------------------------
   * 6. Sticky Header, Search Modal, Animated Mobile Drawer, Modals & Back-to-Top
   * ------------------------------------------------------------------------ */
  function initUIControls() {
    const headerEl = document.getElementById('site-header');
    const drawerEl = document.getElementById('mobile-drawer');
    const drawerPanel = document.getElementById('mobile-drawer-panel');
    const menuOpenBtn = document.getElementById('mobile-menu-open-btn');
    const searchModal = document.getElementById('search-modal');
    const searchPanel = document.getElementById('search-modal-panel');
    const searchInput = document.getElementById('quick-search-input');

    // Sticky header elevation state
    if (headerEl) {
      const updateHeaderScroll = () => {
        if (window.scrollY > 16) {
          headerEl.classList.add('is-scrolled');
        } else {
          headerEl.classList.remove('is-scrolled');
        }
      };
      updateHeaderScroll();
      window.addEventListener('scroll', updateHeaderScroll, { passive: true });
    }

    // Quick View product modal
    document.getElementById('modal-close-btn')?.addEventListener('click', () => modalEl?.close());
    document.getElementById('modal-cancel-btn')?.addEventListener('click', () => modalEl?.close());
    modalEl?.addEventListener('click', (e) => { if (e.target === modalEl) modalEl.close(); });

    // Quick Search dialog
    const openSearchModal = () => {
      if (!searchModal) return;
      searchModal.showModal();
      if (window.gsap && searchPanel && !prefersReduced) {
        window.gsap.fromTo(searchPanel, { y: -12, scale: 0.97, opacity: 0 }, { y: 0, scale: 1, opacity: 1, duration: 0.24, ease: 'power2.out' });
      }
      setTimeout(() => searchInput?.focus(), 40);
    };
    document.getElementById('search-modal-open-btn')?.addEventListener('click', openSearchModal);
    document.getElementById('search-modal-close-btn')?.addEventListener('click', () => searchModal?.close());
    searchModal?.addEventListener('click', (e) => { if (e.target === searchModal) searchModal.close(); });

    // Animated Mobile Drawer
    const openDrawer = () => {
      if (!drawerEl) return;
      drawerEl.showModal();
      menuOpenBtn?.setAttribute('aria-expanded', 'true');
      if (window.gsap && drawerPanel && !prefersReduced) {
        window.gsap.fromTo(drawerPanel, { xPercent: 100 }, { xPercent: 0, duration: 0.32, ease: 'power3.out' });
        const items = drawerPanel.querySelectorAll('.drawer-anim-item');
        if (items.length) {
          window.gsap.fromTo(items, { x: 14, opacity: 0 }, { x: 0, opacity: 1, duration: 0.28, stagger: 0.025, delay: 0.08, ease: 'power2.out', clearProps: 'transform,opacity' });
        }
      }
    };

    const closeDrawer = () => {
      if (!drawerEl || !drawerEl.open) return;
      menuOpenBtn?.setAttribute('aria-expanded', 'false');
      if (window.gsap && drawerPanel && !prefersReduced) {
        window.gsap.to(drawerPanel, {
          xPercent: 100,
          duration: 0.24,
          ease: 'power2.in',
          onComplete: () => {
            drawerEl.close();
            window.gsap.set(drawerPanel, { clearProps: 'transform' });
          }
        });
      } else {
        drawerEl.close();
      }
    };

    menuOpenBtn?.addEventListener('click', openDrawer);
    document.getElementById('mobile-category-open-btn')?.addEventListener('click', openDrawer);
    document.getElementById('drawer-close-btn')?.addEventListener('click', closeDrawer);
    drawerEl?.addEventListener('click', (e) => { if (e.target === drawerEl) closeDrawer(); });
    drawerEl?.addEventListener('cancel', (e) => {
      if (window.gsap && drawerPanel && !prefersReduced) {
        e.preventDefault();
        closeDrawer();
      }
    });
    document.querySelectorAll('.drawer-link').forEach((link) => {
      link.addEventListener('click', () => closeDrawer());
    });

    // Back to top
    const btt = document.getElementById('back-to-top-btn');
    if (btt) {
      window.addEventListener('scroll', () => {
        if (window.scrollY > 420) {
          btt.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-3');
        } else {
          btt.classList.add('opacity-0', 'pointer-events-none', 'translate-y-3');
        }
      }, { passive: true });
      btt.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
      });
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    initLucide();
    const waitForIntro = initBrandIntro();
    initHeroSlider(waitForIntro);
    initScrollAnimations();
    initHomepageFilters();
    bindQuickViewButtons();
    initUIControls();
  });
})();
