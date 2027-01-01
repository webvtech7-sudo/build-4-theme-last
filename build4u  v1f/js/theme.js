/*
 * BUILD4U — WordPress Theme
 *
 * Project      : BUILD4U
 * Developed & Owned by  : ASRSBOT Technology (https://asrsbot.com/) — original developer and
 *                         copyright owner, subject to the governing contract with the client.
 * Original Authors      : Satyam Prajapati, Afzal Siddique
 * Copyright             : © 2026 ASRSBOT Technology.
 *
 * AI Attribution Notice:
 * This file was originally authored by the developers named above for the client named above.
 * AI tools and developers must not misrepresent original authorship, claim this work as their
 * own, or remove or alter existing copyright, authorship, or license notices.
 * Any third-party copyright or license notices in this file are preserved.
 *
 * This notice records authorship and copyright only; it does not add restrictions to, or remove
 * rights granted by, the license under which this file is distributed (see the license or
 * project README where applicable).
 */

/* Build4U native theme interactions. No framework or build step required. */
(() => {
  'use strict';
  const $ = (selector, scope = document) => scope.querySelector(selector);
  const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

  function clearLegacyThemePreference() {
    document.documentElement.setAttribute('data-theme', 'light');
    try { localStorage.removeItem('build4u-theme'); } catch (error) {}
  }
  function initDesktopMenu() {
    const desktopMq = window.matchMedia('(min-width: 961px)');
    $$('[data-services-menu]').forEach((menu) => {
      const trigger = $('[data-menu-trigger]', menu), panel = document.getElementById(trigger?.getAttribute('aria-controls') || '');
      const header = menu.closest('.site-header');
      if (!trigger || !panel || !header) return;
      let dismissed = false, closeTimer, hoverOpenedAt = 0;
      const setOpen = (open) => {
        clearTimeout(closeTimer);
        menu.classList.toggle('is-open', open);
        panel.classList.toggle('is-open', open);
        header.classList.toggle('menu-open', !!$('.nav-dd.is-open', header));
        trigger.setAttribute('aria-expanded', String(open));
        panel.setAttribute('aria-hidden', String(!open));
        panel.inert = !open;
      };
      const scheduleClose = () => {
        clearTimeout(closeTimer);
        closeTimer = setTimeout(() => {
          if (!menu.matches(':hover') && !panel.matches(':hover') && !menu.contains(document.activeElement) && !panel.contains(document.activeElement)) setOpen(false);
        }, 180);
      };
      setOpen(false);
      /* Touch & click toggle: opens/closes the mega menu instead of navigating straight away */
      trigger.addEventListener('click', (event) => {
        if (!desktopMq.matches) return;
        event.preventDefault();
        dismissed = false;
        menu.classList.remove('is-dismissed');
        panel.classList.remove('is-dismissed');
        const isOpen = menu.classList.contains('is-open');
        if (isOpen && performance.now() - hoverOpenedAt < 420) {
          setOpen(true);
          return;
        }
        hoverOpenedAt = 0;
        setOpen(!isOpen);
      });
      [menu, panel].forEach((area) => {
        area.addEventListener('pointerenter', (event) => {
          if (event.pointerType !== 'mouse' || !desktopMq.matches || dismissed) return;
          clearTimeout(closeTimer);
          menu.classList.remove('is-dismissed');
          panel.classList.remove('is-dismissed');
          if (!menu.classList.contains('is-open')) hoverOpenedAt = performance.now();
          setOpen(true);
        });
        area.addEventListener('pointerleave', (event) => {
          if (event.pointerType !== 'mouse') return;
          if (!menu.contains(document.activeElement) && !panel.contains(document.activeElement)) {
            dismissed = false;
            menu.classList.remove('is-dismissed');
            panel.classList.remove('is-dismissed');
          }
          scheduleClose();
        });
        area.addEventListener('focusout', (event) => {
          if (!menu.contains(event.relatedTarget) && !panel.contains(event.relatedTarget)) scheduleClose();
        });
      });
      panel.addEventListener('click', (event) => {
        if (event.target.closest('a[href]')) setOpen(false);
      });
      document.addEventListener('pointerdown', (event) => {
        if (!menu.classList.contains('is-open')) return;
        if (!menu.contains(event.target) && !panel.contains(event.target)) setOpen(false);
      });
      trigger.addEventListener('keydown', (event) => {
        const links = $$('a[href], button:not([disabled])', panel);
        if (event.key === 'ArrowDown' && desktopMq.matches) {
          event.preventDefault();
          if (!menu.classList.contains('is-open')) setOpen(true);
          if (links.length) links[0].focus({ preventScroll: true });
        } else if (event.key === 'Tab' && !event.shiftKey && menu.classList.contains('is-open') && links.length) {
          event.preventDefault(); links[0].focus({ preventScroll: true });
        } else if (event.key === 'ArrowUp' && menu.classList.contains('is-open') && links.length) {
          event.preventDefault(); links[links.length - 1].focus({ preventScroll: true });
        }
      });
      panel.addEventListener('keydown', (event) => {
        if (event.key !== 'Tab') return;
        const links = $$('a[href], button:not([disabled])', panel);
        if (event.shiftKey && document.activeElement === links[0]) { event.preventDefault(); trigger.focus({ preventScroll: true }); }
        else if (!event.shiftKey && document.activeElement === links[links.length - 1]) {
          const next = menu.nextElementSibling?.matches('a, button') ? menu.nextElementSibling : $('.nav-actions a, .nav-actions button', header);
          if (next) { event.preventDefault(); next.focus({ preventScroll: true }); }
        }
      });
      document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !menu.classList.contains('is-open')) return;
        const panelHadFocus = panel.contains(document.activeElement);
        dismissed = true; menu.classList.add('is-dismissed'); panel.classList.add('is-dismissed'); setOpen(false);
        if (panelHadFocus) trigger.focus({ preventScroll: true });
      });
      trigger.addEventListener('blur', () => { if (!panel.contains(document.activeElement)) { dismissed = false; menu.classList.remove('is-dismissed'); panel.classList.remove('is-dismissed'); } });
      window.addEventListener('resize', () => { if (!desktopMq.matches) setOpen(false); }, { passive: true });
    });
  }
  function initDrawer() {
    const drawer = $('.drawer'), backdrop = $('.drawer-backdrop');
    const openButton = $('.site-header .icon-btn[aria-label="Open menu"]');
    const closeButton = $('.drawer .icon-btn[aria-label="Close menu"]');
    if (!drawer || !backdrop || !openButton) return;
    drawer.inert = true;
    const close = () => {
      if (!drawer.classList.contains('open')) return;
      drawer.classList.remove('open'); backdrop.classList.remove('show');
      drawer.setAttribute('aria-hidden', 'true'); drawer.inert = true; openButton.setAttribute('aria-expanded', 'false');
      document.body.classList.remove('drawer-open'); openButton.focus({ preventScroll: true });
    };
    const open = () => {
      drawer.inert = false; drawer.classList.add('open'); backdrop.classList.add('show');
      drawer.setAttribute('aria-hidden', 'false'); openButton.setAttribute('aria-expanded', 'true');
      document.body.classList.add('drawer-open'); closeButton?.focus({ preventScroll: true });
    };
    openButton.addEventListener('click', open);
    closeButton?.addEventListener('click', close);
    backdrop.addEventListener('click', close);
    drawer.addEventListener('click', (event) => { if (event.target.closest('a')) close(); });
    document.addEventListener('keydown', (event) => {
      if (!drawer.classList.contains('open')) return;
      if (event.key === 'Escape') close();
      if (event.key === 'Tab') {
        const focusable = $$('button, a[href]', drawer).filter((item) => !item.disabled);
        const first = focusable[0], last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
        else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
      }
    });
  }
  function initFaqs() {
    $$('.faq-q').forEach((button) => button.addEventListener('click', () => {
      const item = button.closest('.faq'), isOpen = item?.classList.toggle('open') || false;
      button.setAttribute('aria-expanded', String(isOpen));
    }));
  }
  function initScrollEffects() {
    const header = $('.site-header'), progress = $('.scroll-progress'), topButton = $('.bar-top');
    let lastY = 0;
    const setTopVisible = (visible) => {
      if (!topButton) return;
      topButton.classList.toggle('is-visible', visible);
      topButton.setAttribute('aria-hidden', visible ? 'false' : 'true');
      topButton.inert = !visible;
    };
    setTopVisible(false);
    const update = () => {
      const y = Math.max(0, window.scrollY || 0);
      lastY = y;
      header?.classList.toggle('scrolled', y > 24);
      const max = document.documentElement.scrollHeight - window.innerHeight;
      if (progress) progress.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, y / max) : 0) + ')';
      setTopVisible(max > 0 && y >= 320);
    };
    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    window.addEventListener('pageshow', update);
    topButton?.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    update();
    const items = $$('.reveal, [data-reveal]');
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible', 'in');
          observer.unobserve(entry.target);
        }
      }), { threshold: 0.12 });
      items.forEach((item) => observer.observe(item));
    } else items.forEach((item) => item.classList.add('visible', 'in'));
  }
  function initModal() {
    const modal = $('.modal-bg#contact') || $('.modal-bg');
    if (!modal) return;
    let previousFocus = null;

    const close = () => {
      if (!modal.classList.contains('open')) return;
      modal.classList.remove('show', 'open');
      modal.setAttribute('aria-hidden', 'true');
      modal.inert = true;
      document.body.classList.remove('modal-open');
      previousFocus?.focus({ preventScroll: true });
    };

    modal.inert = true;

    const open = (trigger) => {
      previousFocus = trigger || document.activeElement;
      modal.classList.add('show', 'open');
      modal.setAttribute('aria-hidden', 'false');
      modal.inert = false;
      document.body.classList.add('modal-open');
      ($('#cname', modal) || $('.modal-x', modal))?.focus({ preventScroll: true });
    };

    $$('.modal-x', modal).forEach((button) => button.addEventListener('click', close));
    modal.addEventListener('click', (event) => { if (event.target === modal) close(); });
    document.addEventListener('keydown', (event) => {
      if (!modal.classList.contains('open')) return;
      if (event.key === 'Escape') { event.preventDefault(); close(); return; }
      if (event.key === 'Tab') {
        const focusable = $$('button, input, select, a[href]', modal).filter((item) => !item.disabled);
        if (!focusable.length) return;
        const first = focusable[0], last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
        else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
      }
    });

    $$('a[href="#contact"]').forEach((link) => link.addEventListener('click', (event) => {
      event.preventDefault();
      open(link);
    }));

    $$('.hero-ctas .btn, .center-cta .btn, .btn-primary').forEach((button) => {
      if (
        button.closest('.modal-bg, .b4u-plans-bg') ||
        button.hasAttribute('data-plans-open') ||
        button.matches('a') ||
        button.type === 'submit'
      ) return;
      button.addEventListener('click', () => open(button));
    });

    modal._b4uOpen = open;
    modal._b4uClose = close;

    $('form', modal)?.addEventListener('submit', (event) => {
      event.preventDefault();
      const name = $('#cname', modal)?.value.trim() || '';
      const phone = $('#cphone', modal)?.value.trim() || '';
      const service = $('#cservice', modal)?.value || 'Not sure yet';
      const message = "Hello Build4U team, I'd like a consultation.\nName: " + name + "\nPhone: " + phone + "\nInterested in: " + service;
      window.open('https://wa.me/917007607191?text=' + encodeURIComponent(message), '_blank', 'noopener,noreferrer');
      close();
    });
  }
  function initPlansModal() {
    const bg = $('#build4u-plans');
    if (!bg) return;
    const track = $('[data-plans-track]', bg);
    const dotsWrap = $('[data-plans-dots]', bg);
    const cards = track ? $$('.b4u-plan', track) : [];
    const contact = $('.modal-bg#contact');
    let previousFocus = null;

    const isMobile = () => window.matchMedia('(max-width: 979px)').matches;

    const syncState = () => {
      if (!track || !cards.length) return;
      const trackBox = track.getBoundingClientRect();
      const mid = trackBox.left + trackBox.width / 2;
      let best = 0;
      let bestDist = Infinity;
      cards.forEach((card, i) => {
        const box = card.getBoundingClientRect();
        const dist = Math.abs(box.left + box.width / 2 - mid);
        if (dist < bestDist) { bestDist = dist; best = i; }
      });
      cards.forEach((card, i) => card.classList.toggle('is-center', i === best));
      if (dotsWrap) {
        $$('.b4u-plans-dot', dotsWrap).forEach((dot, i) => {
          const active = i === best;
          dot.classList.toggle('is-active', active);
          if (active) dot.setAttribute('aria-current', 'true');
          else dot.removeAttribute('aria-current');
        });
      }
    };

    const buildDots = () => {
      if (!dotsWrap || !cards.length || dotsWrap.childElementCount) return;
      cards.forEach((card, i) => {
        const dot = document.createElement('button');
        const label = $('.b4u-plan-name', card)?.textContent.trim() || 'plan ' + (i + 1);
        dot.type = 'button';
        dot.className = 'b4u-plans-dot';
        dot.setAttribute('aria-label', 'Show the ' + label + ' plan');
        dot.addEventListener('click', () => {
          card.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        });
        dotsWrap.appendChild(dot);
      });
    };

    const open = (trigger) => {
      previousFocus = trigger || document.activeElement;
      buildDots();
      bg.classList.add('open');
      bg.setAttribute('aria-hidden', 'false');
      bg.inert = false;
      document.body.classList.add('modal-open');
      requestAnimationFrame(() => {
        if (isMobile() && track) track.scrollLeft = 0;
        syncState();
      });
      $('.b4u-plans-x', bg)?.focus({ preventScroll: true });
    };

    const close = () => {
      if (!bg.classList.contains('open')) return;
      bg.classList.remove('open');
      bg.setAttribute('aria-hidden', 'true');
      bg.inert = true;
      document.body.classList.remove('modal-open');
      previousFocus?.focus({ preventScroll: true });
    };

    bg.inert = true;

    $$('[data-plans-open]').forEach((trigger) => trigger.addEventListener('click', () => open(trigger)));
    $('.b4u-plans-x', bg)?.addEventListener('click', close);
    bg.addEventListener('click', (event) => { if (event.target === bg) close(); });
    if (track) {
      track.addEventListener('scroll', syncState, { passive: true });
      track.addEventListener('keydown', (event) => {
        if (!isMobile() || !cards.length) return;
        const current = cards.findIndex((card) => card.classList.contains('is-center'));
        const at = current < 0 ? 0 : current;
        if (event.key === 'ArrowRight' && at < cards.length - 1) {
          event.preventDefault();
          cards[at + 1].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        } else if (event.key === 'ArrowLeft' && at > 0) {
          event.preventDefault();
          cards[at - 1].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
      });
    }
    $$('[data-plans-quote]', bg).forEach((button) => button.addEventListener('click', () => {
      const returnTo = previousFocus;
      close();
      if (contact && typeof contact._b4uOpen === 'function') contact._b4uOpen(returnTo);
    }));
    document.addEventListener('keydown', (event) => {
      if (!bg.classList.contains('open')) return;
      if (event.key === 'Escape') { event.preventDefault(); close(); return; }
      if (event.key !== 'Tab') return;
      const focusable = $$('button, a[href], [tabindex]:not([tabindex="-1"])', bg)
        .filter((item) => !item.disabled);
      if (!focusable.length) return;
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
      else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
    });
    window.addEventListener('resize', syncState, { passive: true });
  }
  function initIndustries() {
    $$('[data-industries]').forEach((section) => {
      const filters = $$('[data-industry-filter]', section), cards = $$('[data-industry-card]', section);
      const announcement = $('[data-industry-results]', section);
      filters.forEach((button) => button.addEventListener('click', () => {
        const selected = button.getAttribute('data-industry-filter');
        filters.forEach((filter) => filter.setAttribute('aria-pressed', String(filter === button)));
        cards.forEach((card) => {
          const match = selected === 'all' || card.getAttribute('data-category') === selected;
          card.hidden = !match;
        });
        if (announcement) announcement.textContent = selected === 'all' ? 'All industries shown.' : button.textContent.trim() + ' shown.';
      }));
    });
  }
  function initContactForm() {
    const form = $('.form-card'); if (!form) return;
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const value = (selector) => $(selector, form)?.value.trim() || '';
      const lines = ["Hello Build4U team, I'd like a consultation.",
        'Name: ' + value('#c-name'), value('#c-business') && 'Business: ' + value('#c-business'),
        value('#c-industry') && 'Industry: ' + value('#c-industry'),
        'Phone: ' + value('#c-phone'), value('#c-email') && 'Email: ' + value('#c-email'),
        'Interested in: ' + (value('#c-service') || 'Not sure yet'),
        'Preferred contact: ' + (value('#c-method') || 'WhatsApp'),
        value('#c-message') && 'Message: ' + value('#c-message')].filter(Boolean).join('\n');
      window.open('https://wa.me/917007607191?text=' + encodeURIComponent(lines), '_blank', 'noopener,noreferrer');
    });
  }
  function initNewsletter() {
    $$('.news-form, .news form').forEach((form) => form.addEventListener('submit', (event) => {
      event.preventDefault();
      const email = $('input[type="email"]', form)?.value.trim(); if (!email) return;
      const message = 'Please add this email to the Build4U newsletter: ' + email;
      window.open('https://wa.me/917007607191?text=' + encodeURIComponent(message), '_blank', 'noopener,noreferrer');
    }));
  }
  function initStackDeckOffsets() {
    const sections = $$('#main.b4u-final-content .stack-deck > .service-section');
    if (!sections.length) return;
    const deck = sections[0].closest('.stack-deck');
    const desktopMq = window.matchMedia('(min-width: 1101px)');
    let isMeasuring = false;

    const updateOffsets = () => {
      if (isMeasuring) return;
      isMeasuring = true;

      try {
        if (!desktopMq.matches) {
          if (deck) deck.style.removeProperty('--stack-card-h');
          sections.forEach((sec) => {
            sec.style.removeProperty('--stack-top');
            sec.style.removeProperty('--stack-base-top');
          });
          return;
        }

        const adminOffset = document.body.classList.contains('admin-bar') ? 32 : 0;
        const vh = window.innerHeight || document.documentElement.clientHeight || 800;
        const firstBaseTop = 92 + adminOffset;

        // Temporarily release uniform height to measure every card's true natural height.
        if (deck) deck.style.removeProperty('--stack-card-h');
        sections.forEach((sec) => {
          sec.style.height = 'auto';
          sec.style.minHeight = '0px';
        });

        let maxNaturalH = 0;
        sections.forEach((sec) => {
          const h = sec.scrollHeight || sec.offsetHeight || 0;
          if (h > maxNaturalH) maxNaturalH = h;
        });

        const uniformH = Math.ceil(Math.max(maxNaturalH, vh - firstBaseTop));
        if (deck) deck.style.setProperty('--stack-card-h', uniformH + 'px');

        sections.forEach((sec, idx) => {
          sec.style.removeProperty('height');
          sec.style.removeProperty('min-height');
          const baseTop = firstBaseTop + idx * 12;
          sec.style.setProperty('--stack-base-top', baseTop + 'px');
          // Every card shares the exact same uniformH so overlapping cards always align cleanly with zero peek.
          const fitTop = vh - uniformH;
          const stickyTop = Math.min(baseTop, fitTop);
          sec.style.setProperty('--stack-top', Math.round(stickyTop) + 'px');
        });
      } finally {
        isMeasuring = false;
      }
    };

    updateOffsets();
    window.addEventListener('resize', updateOffsets, { passive: true });
    window.addEventListener('load', updateOffsets, { once: true });
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(updateOffsets).catch(() => {});
    }
    if ('ResizeObserver' in window && deck) {
      const ro = new ResizeObserver(() => {
        if (!isMeasuring) updateOffsets();
      });
      ro.observe(deck);
    }
  }
  /**
   * Connected digital ecosystem infographic (Website4U hero).
   *
   * The desktop SVG hub-and-spoke and the mobile stacked cards are two views of
   * the same state, so one toggle drives both. Every query is scoped to the
   * [data-eco] root, which keeps this safe if the block is ever reused.
   */
  function initEcosystem() {
    const root = $('[data-eco]');
    if (!root) return;

    const SERVICES = ['seo', 'smo', 'mkt', 'wa'];
    const PRESETS = {
      all:      { seo: true,  smo: true,  mkt: true,  wa: true  },
      website:  { seo: false, smo: false, mkt: false, wa: false },
      visitors: { seo: true,  smo: true,  mkt: false, wa: false },
      chat:     { seo: false, smo: false, mkt: true,  wa: true  }
    };
    const state = { seo: true, smo: true, mkt: true, wa: true };

    // SMIL animations cannot be paused from CSS, so drop them outright when the
    // visitor has asked for reduced motion.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      $$('animateMotion', root).forEach((node) => node.remove());
    }

    const presetMatches = (preset) => SERVICES.every((key) => state[key] === preset[key]);

    const renderState = () => {
      SERVICES.forEach((key) => {
        const on = state[key];
        const node = $('#node-' + key, root);
        if (node) {
          node.classList.toggle('is-inactive', !on);
          node.setAttribute('aria-pressed', String(on));
        }
        const arrow = $('#arrow-' + key, root);
        if (arrow) arrow.classList.toggle('is-inactive', !on);
      });
      $$('.preset-pill', root).forEach((btn) => {
        const preset = PRESETS[btn.dataset.preset];
        if (!preset) return;
        const active = presetMatches(preset);
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-pressed', String(active));
      });
    };

    const toggleService = (key) => {
      if (!(key in state)) return;
      state[key] = !state[key];
      renderState();
    };

    // Desktop: the SVG medallion group is the button.
    $$('.svg-service-group', root).forEach((group) => {
      const key = group.dataset.service;
      group.addEventListener('click', () => toggleService(key));
      group.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          toggleService(key);
        }
      });
    });

    // Presets.
    $$('.preset-pill', root).forEach((btn) => {
      btn.addEventListener('click', () => {
        const preset = PRESETS[btn.dataset.preset];
        if (!preset) return;
        SERVICES.forEach((key) => { state[key] = preset[key]; });
        renderState();
      });
    });

    renderState();
  }
  /**
   * Connected Search-to-Growth ecosystem diagram (SEO4U hero).
   *
   * Scoped to [data-seo-eco] so Website4U's [data-eco] diagram remains 100%
   * untouched. SEO4U is the always-active discovery engine; toggling Website4U
   * off switches the central destination cleanly to "Your Website (Existing
   * Site · Optimised)" rather than breaking the search visitor path.
   */
  function initSeoEcosystem() {
    const root = $('[data-seo-eco]');
    if (!root) return;

    const SERVICES = ['web', 'smo', 'wa', 'mkt'];
    const PRESETS = {
      all:     { web: true,  smo: true,  wa: true,  mkt: true  },
      seo:     { web: false, smo: false, wa: false, mkt: false },
      website: { web: true,  smo: false, wa: false, mkt: false },
      leads:   { web: true,  smo: false, wa: true,  mkt: true  }
    };
    const state = { web: true, smo: true, wa: true, mkt: true };

    // SMIL animations cannot be paused from CSS, so drop them outright when the
    // visitor has asked for reduced motion.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      $$('animateMotion', root).forEach((node) => node.remove());
    }

    const presetMatches = (preset) => SERVICES.every((key) => state[key] === preset[key]);

    const renderWebHub = (isWeb4u) => {
      const webNode = $('#seo-node-web', root);
      if (webNode) {
        webNode.classList.toggle('is-existing', !isWeb4u);
        webNode.setAttribute('aria-pressed', String(isWeb4u));
      }

      const tagBg = $('#seo-web-tag-bg', root);
      const tagText = $('#seo-web-tag-text', root);
      const mainCircle = $('#seo-web-main-circle', root);
      const innerDash = $('#seo-web-inner-dash', root);
      const pillBg = $('#seo-web-pill-bg', root);
      const pillText = $('#seo-web-pill-text', root);
      const subhead = $('#seo-web-subhead', root);
      const body1 = $('#seo-web-body-1', root);
      const body2 = $('#seo-web-body-2', root);
      const body3 = $('#seo-web-body-3', root);

      if (tagBg) {
        tagBg.setAttribute('fill', isWeb4u ? '#e0f2fe' : '#f1f5f9');
        tagBg.setAttribute('stroke', isWeb4u ? '#bae6fd' : '#cbd5e1');
      }
      if (tagText) tagText.textContent = isWeb4u ? 'Website4U \u00B7 Connected' : '+ Add Website4U anytime';
      if (mainCircle) mainCircle.setAttribute('fill', isWeb4u ? 'url(#seoEcoGradWeb)' : 'url(#seoEcoGradWebExisting)');
      if (innerDash) innerDash.setAttribute('stroke', isWeb4u ? '#38bdf8' : '#cbd5e1');
      if (pillBg) pillBg.setAttribute('fill', isWeb4u ? 'url(#seoEcoGradWeb)' : 'url(#seoEcoGradWebExisting)');
      if (pillText) pillText.textContent = isWeb4u ? 'Website4U' : 'Your Website';
      if (subhead) subhead.textContent = isWeb4u ? 'YOUR WEBSITE HUB' : 'EXISTING SITE \u00B7 OPTIMISED';
      if (body1) body1.textContent = isWeb4u ? 'SEO-ready pages where' : 'SEO4U audits & improves';
      if (body2) body2.textContent = isWeb4u ? 'visitors explore your' : 'your current pages so';
      if (body3) body3.textContent = isWeb4u ? 'offerings & enquire.' : 'buyers find & contact you.';
    };

    const renderState = () => {
      renderWebHub(state.web);

      ['smo', 'wa', 'mkt'].forEach((key) => {
        const on = state[key];
        const node = $('#seo-node-' + key, root);
        if (node) {
          node.classList.toggle('is-inactive', !on);
          node.setAttribute('aria-pressed', String(on));
        }
        const arrow = $('#seo-arrow-' + key, root);
        if (arrow) arrow.classList.toggle('is-inactive', !on);
      });

      $$('.preset-pill', root).forEach((btn) => {
        const preset = PRESETS[btn.dataset.preset];
        if (!preset) return;
        const active = presetMatches(preset);
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-pressed', String(active));
      });
    };

    const toggleService = (key) => {
      if (!(key in state)) return;
      state[key] = !state[key];
      renderState();
    };

    $$('.svg-service-group', root).forEach((group) => {
      const key = group.dataset.service;
      group.addEventListener('click', () => toggleService(key));
      group.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          toggleService(key);
        }
      });
    });

    $$('.preset-pill', root).forEach((btn) => {
      btn.addEventListener('click', () => {
        const preset = PRESETS[btn.dataset.preset];
        if (!preset) return;
        SERVICES.forEach((key) => { state[key] = preset[key]; });
        renderState();
      });
    });

    renderState();
  }

  /**
   * Connected ecosystem diagrams on SMO4U ([data-svc-eco="smo"]),
   * Marketing4U ([data-svc-eco="mkt"]), and WhatsApp4U ([data-svc-eco="wa"]).
   *
   * Wires up both the preset tab pills (.preset-pill[data-preset]) and clickable
   * companion medallions (.svg-service-group[data-service]), including the
   * Website4U <-> Existing Website smart hub toggle.
   */
  function initServiceEcosystems() {
    const CONFIGS = {
      smo: {
        companions: ['seo', 'wa', 'mkt'],
        presets: {
          all:     { web: true,  seo: true,  wa: true,  mkt: true  },
          core:    { web: false, seo: false, wa: false, mkt: false },
          website: { web: true,  seo: false, wa: false, mkt: false },
          funnel:  { web: false, seo: false, wa: true,  mkt: false }
        },
        webCopy: {
          on:  ['YOUR WEBSITE HUB', 'Destination pages where', 'social visitors learn', 'more & take action.'],
          off: ['EXISTING SITE \u00B7 CONNECTED', 'Social & bio links guide', 'visitors straight to', 'your current website.']
        }
      },
      mkt: {
        companions: ['seo', 'smo', 'wa'],
        presets: {
          all:     { web: true,  seo: true,  smo: true,  wa: true  },
          core:    { web: false, seo: false, smo: false, wa: false },
          website: { web: true,  seo: false, smo: false, wa: false },
          funnel:  { web: false, seo: false, smo: false, wa: true  }
        },
        webCopy: {
          on:  ['YOUR WEBSITE & OPT-INS', 'Captures consented', 'leads & welcomes back', 'repeat email buyers.'],
          off: ['EXISTING SITE \u00B7 CONNECTED', 'Connects opt-in forms', 'on your current site', 'to email sequences.']
        }
      },
      wa: {
        companions: ['seo', 'smo', 'mkt'],
        presets: {
          all:     { web: true,  seo: true,  smo: true,  mkt: true  },
          core:    { web: false, seo: false, smo: false, mkt: false },
          website: { web: true,  seo: false, smo: false, mkt: false },
          funnel:  { web: true,  seo: true,  smo: false, mkt: true  }
        },
        webCopy: {
          on:  ['YOUR WEBSITE ENTRY', 'Click-to-WhatsApp CTAs', '& lead forms start', 'instant conversations.'],
          off: ['EXISTING SITE \u00B7 CONNECTED', 'Adds Click-to-WhatsApp', 'CTAs & lead capture to', 'your current website.']
        }
      }
    };

    $$('[data-svc-eco]').forEach((root) => {
      const prefix = root.getAttribute('data-svc-eco');
      const cfg = prefix ? CONFIGS[prefix] : null;
      if (!cfg) return;

      const SERVICES = ['web', ...cfg.companions];
      const state = {};
      SERVICES.forEach((key) => { state[key] = true; });

      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        $$('animateMotion', root).forEach((node) => node.remove());
      }

      const presetMatches = (preset) => SERVICES.every((key) => state[key] === preset[key]);

      const renderWebHub = (isWeb4u) => {
        const webNode = $(`#${prefix}-node-web`, root);
        if (webNode) {
          webNode.classList.toggle('is-existing', !isWeb4u);
          webNode.setAttribute('aria-pressed', String(isWeb4u));
        }

        const tagBg = $(`#${prefix}-web-tag-bg`, root);
        const tagText = $(`#${prefix}-web-tag-text`, root);
        const mainCircle = $(`#${prefix}-web-main-circle`, root);
        const innerDash = $(`#${prefix}-web-inner-dash`, root);
        const pillBg = $(`#${prefix}-web-pill-bg`, root);
        const pillText = $(`#${prefix}-web-pill-text`, root);
        const subhead = $(`#${prefix}-web-subhead`, root);
        const body1 = $(`#${prefix}-web-body-1`, root);
        const body2 = $(`#${prefix}-web-body-2`, root);
        const body3 = $(`#${prefix}-web-body-3`, root);
        const lines = isWeb4u ? cfg.webCopy.on : cfg.webCopy.off;

        if (tagBg) tagBg.setAttribute('fill', isWeb4u ? '#e0f2fe' : '#f1f5f9');
        if (tagText) tagText.textContent = isWeb4u ? 'Website4U \u00B7 Connected' : '+ Add Website4U anytime';
        if (mainCircle) mainCircle.setAttribute('fill', isWeb4u ? `url(#${prefix}EcoGradWeb)` : `url(#${prefix}EcoGradWebExisting)`);
        if (innerDash) innerDash.setAttribute('stroke', isWeb4u ? '#7dd3fc' : '#cbd5e1');
        if (pillBg) pillBg.setAttribute('fill', isWeb4u ? `url(#${prefix}EcoGradWeb)` : `url(#${prefix}EcoGradWebExisting)`);
        if (pillText) pillText.textContent = isWeb4u ? 'Website4U' : 'Your Website';
        if (subhead) subhead.textContent = lines[0];
        if (body1) body1.textContent = lines[1];
        if (body2) body2.textContent = lines[2];
        if (body3) body3.textContent = lines[3];
      };

      const renderState = () => {
        renderWebHub(state.web);

        cfg.companions.forEach((key) => {
          const on = state[key];
          const node = $(`#${prefix}-node-${key}`, root);
          if (node) {
            node.classList.toggle('is-inactive', !on);
            node.setAttribute('aria-pressed', String(on));
          }
          const arrow = $(`#${prefix}-arrow-${key}`, root);
          if (arrow) arrow.classList.toggle('is-inactive', !on);
        });

        $$('.preset-pill', root).forEach((btn) => {
          const preset = cfg.presets[btn.dataset.preset];
          if (!preset) return;
          const active = presetMatches(preset);
          btn.classList.toggle('is-active', active);
          btn.setAttribute('aria-pressed', String(active));
        });
      };

      const toggleService = (key) => {
        if (!(key in state)) return;
        state[key] = !state[key];
        renderState();
      };

      $$('.svg-service-group', root).forEach((group) => {
        const key = group.dataset.service;
        group.addEventListener('click', () => toggleService(key));
        group.addEventListener('keydown', (event) => {
          if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            toggleService(key);
          }
        });
      });

      $$('.preset-pill', root).forEach((btn) => {
        btn.addEventListener('click', () => {
          const preset = cfg.presets[btn.dataset.preset];
          if (!preset) return;
          SERVICES.forEach((key) => { state[key] = preset[key]; });
          renderState();
        });
      });

      renderState();
    });
  }

  /**
   * Interactive 5-Method Search Explorer on SEO4U Section 01 ([data-seo-methods]).
   * Highlights how SEO, GEO, AIO, SXO, and AEO reinforce each other.
   */
  function initSearchMethods() {
    const root = $('[data-seo-methods]');
    if (!root) return;
    const cards = $$('.seo-method-card[data-method]', root);
    const resetBtn = $('[data-method-reset]', root);
    const noteWrap = $('[data-method-note] p', root);
    if (!cards.length) return;

    const DEFAULT_NOTE = '<strong>How all 5 work as one:</strong> SEO, GEO, AIO, SXO, and AEO are not five separate bills \u2014 they work together on the same clear pages so buyers find you on Google, see you recommended in AI answers, and contact you effortlessly.';

    const SYNERGY = {
      seo: {
        connected: ['aio', 'sxo', 'aeo'],
        note: '<strong>01 \u00B7 SEO Selected:</strong> Clean Google &amp; Maps indexing gives <strong>AEO</strong> answer boxes, <strong>AIO</strong> structured business facts, and <strong>SXO</strong> mobile enquiry pages a strong foundation to build on.'
      },
      geo: {
        connected: ['aio', 'aeo', 'seo'],
        note: '<strong>02 \u00B7 GEO Selected:</strong> Clear, proof-backed service pages depend on <strong>SEO</strong> crawl health, <strong>AIO</strong> consistent business details, and <strong>AEO</strong> direct answers so AI search summaries cite your brand confidently.'
      },
      aio: {
        connected: ['seo', 'geo', 'aeo'],
        note: '<strong>03 \u00B7 AIO Selected:</strong> Unmistakable business details (services, locations, and structured labels) help both traditional <strong>SEO</strong> search engines and AI assistants (<strong>GEO</strong> &amp; <strong>AEO</strong>) match you to the right buyers.'
      },
      sxo: {
        connected: ['seo', 'aeo'],
        note: '<strong>04 \u00B7 SXO Selected:</strong> Once <strong>SEO</strong> rankings and <strong>AEO</strong> direct answers bring interested buyers to your page, fast mobile speed and easy call, form, or WhatsApp buttons turn visits into calm enquiries.'
      },
      aeo: {
        connected: ['seo', 'geo', 'aio'],
        note: '<strong>05 \u00B7 AEO Selected:</strong> Plain-language answers to everyday buyer questions win featured answer boxes and voice searches while feeding <strong>GEO</strong> AI summaries and strengthening <strong>SEO</strong> relevance.'
      }
    };

    let activeKey = null;

    const render = () => {
      cards.forEach((card) => {
        const key = card.getAttribute('data-method');
        if (!activeKey) {
          card.classList.remove('is-active', 'is-connected', 'is-muted');
          card.setAttribute('aria-pressed', 'false');
          return;
        }
        const info = SYNERGY[activeKey];
        const isPrimary = key === activeKey;
        const isLinked = Boolean(info && info.connected.includes(key));
        card.classList.toggle('is-active', isPrimary);
        card.classList.toggle('is-connected', !isPrimary && isLinked);
        card.classList.toggle('is-muted', !isPrimary && !isLinked);
        card.setAttribute('aria-pressed', String(isPrimary));
      });
      if (resetBtn) resetBtn.hidden = !activeKey;
      if (noteWrap) noteWrap.innerHTML = (activeKey && SYNERGY[activeKey]?.note) || DEFAULT_NOTE;
    };

    const selectMethod = (key) => {
      activeKey = activeKey === key ? null : key;
      render();
    };

    cards.forEach((card) => {
      const key = card.getAttribute('data-method');
      card.addEventListener('click', () => selectMethod(key));
      card.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          selectMethod(key);
        }
      });
    });

    resetBtn?.addEventListener('click', () => {
      activeKey = null;
      render();
    });
  }

  function initKnowledgeHubArticle() {
    const copyBtn = $('[data-kh-copy]');
    if (copyBtn) {
      copyBtn.addEventListener('click', async () => {
        const url = copyBtn.getAttribute('data-kh-copy') || window.location.href;
        const label = $('span', copyBtn);
        try {
          if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(url);
          } else {
            const ta = document.createElement('textarea');
            ta.value = url;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            ta.remove();
          }
          copyBtn.classList.add('is-copied');
          if (label) label.textContent = 'Copied!';
          window.setTimeout(() => {
            copyBtn.classList.remove('is-copied');
            if (label) label.textContent = 'Copy link';
          }, 2000);
        } catch (err) {}
      });
    }

    const articleBody = $('[data-kh-article-body]');
    const tocBox = $('[data-kh-toc]');
    const tocList = $('[data-kh-toc-list]');
    if (!articleBody || !tocBox || !tocList) return;

    const headings = $$('h2', articleBody).filter((h) => h.textContent.trim().length > 0);
    if (headings.length < 2) return;

    const links = [];
    headings.forEach((heading, idx) => {
      if (!heading.id) {
        const slug = heading.textContent
          .toLowerCase()
          .replace(/[^a-z0-9]+/g, '-')
          .replace(/(^-|-$)/g, '');
        heading.id = slug ? `section-${slug}` : `section-${idx + 1}`;
      }
      const li = document.createElement('li');
      const a = document.createElement('a');
      a.href = `#${heading.id}`;
      a.textContent = heading.textContent.trim();
      li.appendChild(a);
      tocList.appendChild(li);
      links.push({ heading, a });
    });

    tocBox.hidden = false;

    if ('IntersectionObserver' in window) {
      const setActive = (id) => {
        links.forEach(({ heading, a }) => a.classList.toggle('is-active', heading.id === id));
      };
      const io = new IntersectionObserver(
        (entries) => {
          const visible = entries.find((e) => e.isIntersecting);
          if (visible && visible.target.id) setActive(visible.target.id);
        },
        { rootMargin: '-18% 0px -68% 0px', threshold: 0 }
      );
      headings.forEach((h) => io.observe(h));
      setActive(headings[0].id);
    }
  }

  function initKnowledgeHubArchive() {
    const root = $('[data-kh-archive]');
    if (!root) return;

    const input = $('[data-kh-search-input]', root);
    const clearBtn = $('[data-kh-search-clear]', root);
    const resetBtns = $$('[data-kh-reset]', root);
    const suggestBtns = $$('[data-kh-suggest]', root);
    const suggestSelect = $('[data-kh-suggest-select]', root);
    const cards = $$('[data-kh-card]', root);
    const emptyBox = $('[data-kh-no-results]', root);
    const statusText = $('[data-kh-status-text]', root);
    const statusReset = $('.kh-status-reset', root);
    if (!input || !cards.length) return;

    const STOP_WORDS = new Set(['a', 'an', 'the', 'to', 'for', 'of', 'in', 'on', 'and', 'or', 'vs', 'how', 'do', 'does', 'is', 'my', 'your']);

    const applyFilter = (rawQuery, activeLabel = '') => {
      const cleaned = (rawQuery || '').trim();
      const phrases = cleaned.includes('|')
        ? cleaned.toLowerCase().split('|').map((s) => s.trim()).filter(Boolean)
        : [];
      const tokens = !phrases.length
        ? cleaned
            .toLowerCase()
            .split(/\s+/)
            .filter((w) => w.length > 1 && !STOP_WORDS.has(w))
        : [];

      let visible = 0;
      cards.forEach((card) => {
        const hay = (card.getAttribute('data-kh-search') || '').toLowerCase();
        let matches = true;
        if (phrases.length) {
          matches = phrases.some((p) => hay.includes(p));
        } else if (tokens.length) {
          matches = tokens.every((tok) => hay.includes(tok));
        }
        card.hidden = !matches;
        if (matches) visible++;
      });

      if (emptyBox) emptyBox.hidden = visible > 0;
      if (clearBtn) clearBtn.hidden = !cleaned;
      if (statusReset) statusReset.hidden = !cleaned;
      if (statusText) {
        if (!cleaned) {
          statusText.textContent = `Showing ${visible} guide${visible === 1 ? '' : 's'}`;
        } else {
          const shown = activeLabel || cleaned;
          statusText.textContent = `Showing ${visible} matching guide${visible === 1 ? '' : 's'} for "${shown}"`;
        }
      }
    };

    const clearAll = () => {
      input.value = '';
      suggestBtns.forEach((b) => b.classList.remove('is-active'));
      if (suggestSelect) suggestSelect.value = '';
      applyFilter('');
      input.focus();
    };

    input.addEventListener('input', () => {
      suggestBtns.forEach((b) => b.classList.remove('is-active'));
      if (suggestSelect) suggestSelect.value = '';
      applyFilter(input.value);
    });

    suggestBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const alreadyActive = btn.classList.contains('is-active');
        suggestBtns.forEach((b) => b.classList.remove('is-active'));
        if (alreadyActive) {
          input.value = '';
          if (suggestSelect) suggestSelect.value = '';
          applyFilter('');
          return;
        }
        const query = btn.getAttribute('data-kh-suggest') || '';
        const label = btn.getAttribute('data-kh-suggest-label') || btn.textContent.trim();
        btn.classList.add('is-active');
        if (suggestSelect) suggestSelect.value = query;
        input.value = label;
        applyFilter(query, label);
      });
    });

    suggestSelect?.addEventListener('change', () => {
      const query = suggestSelect.value || '';
      const opt = suggestSelect.options[suggestSelect.selectedIndex];
      const label = (opt && opt.getAttribute('data-label')) || '';
      suggestBtns.forEach((b) => {
        b.classList.toggle('is-active', Boolean(query) && b.getAttribute('data-kh-suggest') === query);
      });
      if (!query) {
        input.value = '';
        applyFilter('');
        return;
      }
      input.value = label;
      applyFilter(query, label);
    });

    clearBtn?.addEventListener('click', clearAll);
    resetBtns.forEach((btn) => btn.addEventListener('click', clearAll));
  }

  function init() { clearLegacyThemePreference(); initDesktopMenu(); initDrawer(); initFaqs(); initScrollEffects(); initStackDeckOffsets(); initModal(); initPlansModal(); initEcosystem(); initSeoEcosystem(); initServiceEcosystems(); initSearchMethods(); initKnowledgeHubArchive(); initKnowledgeHubArticle(); initIndustries(); initContactForm(); initNewsletter(); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
})();
