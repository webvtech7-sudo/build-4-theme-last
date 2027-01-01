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

(() => {
  'use strict';

  const gsap = window.gsap;
  if (gsap && window.ScrollTrigger) gsap.registerPlugin(window.ScrollTrigger);

  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isMobileFlow = () => window.matchMedia('(max-width: 760px)').matches;

  // Smooth scrolling via Lenis when available.
  const lenis = gsap && window.Lenis ? new window.Lenis({ duration: 1.1, smoothWheel: true }) : null;
  if (lenis) {
    lenis.on('scroll', () => window.ScrollTrigger?.update());
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
    new MutationObserver(() => {
      if (document.body.classList.contains('drawer-open') || document.body.classList.contains('modal-open')) lenis.stop();
      else lenis.start();
    }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
    $$('a[href^="#"]').forEach((link) =>
      link.addEventListener('click', (event) => {
        const href = link.getAttribute('href');
        const target = href && href.length > 1 ? $(href) : null;
        if (target && href !== '#contact') {
          event.preventDefault();
          lenis.scrollTo(target, { offset: -72, duration: 1.15 });
        }
      })
    );
  }

  const zone = $('#commandZone');
  const wrap = $('#diagramWrap');
  const desktopStage = $('#diagram');
  const mobileStage = $('#diagramMobile');
  const tip = $('#diagramTip');
  const mobileDock = $('#heroFlowMobileDock');

  // Entrance animations.
  if (gsap && !reducedMotion) {
    gsap.from('[data-hero]', { y: 28, opacity: 0, duration: 0.58, ease: 'power3.out', stagger: 0.08, delay: 0.08 });
    if (zone) gsap.from(zone, { y: 36, opacity: 0, duration: 0.62, ease: 'power3.out', delay: 0.32 });
  }

  // Count-up stats if present on page.
  if (gsap) {
    $$('[data-count]').forEach((el) => {
      const end = Number.parseFloat(el.dataset.count) || 0;
      const value = { n: 0 };
      gsap.to(value, {
        n: end,
        duration: 1.2,
        ease: 'power2.out',
        onUpdate: () => {
          el.textContent = `${el.dataset.prefix || ''}${Math.round(value.n)}${el.dataset.suffix || ''}`;
        },
        onComplete: () => {
          if (el.dataset.final) el.textContent = el.dataset.final;
        }
      });
    });
  }

  // Continuous living energy pulses along all 6 directional connectors (Desktop & Mobile).
  if (gsap && !reducedMotion) {
    $$('.b4u-hf-pulse[data-hf-path]').forEach((dot, index) => {
      const path = document.getElementById(dot.dataset.hfPath);
      if (!path || typeof path.getTotalLength !== 'function') return;

      const placeAt = (ratio) => {
        try {
          const length = path.getTotalLength();
          if (!length) return;
          const pt = path.getPointAtLength(Math.max(0, Math.min(1, ratio)) * length);
          dot.setAttribute('cx', pt.x.toFixed(2));
          dot.setAttribute('cy', pt.y.toFixed(2));
        } catch (_err) {
          // Ignore measurement errors when an SVG container is hidden.
        }
      };

      placeAt(0);
      const progress = { t: 0 };
      gsap.to(progress, {
        t: 1,
        duration: 2.1 + (index % 3) * 0.32,
        repeat: -1,
        delay: (index % 6) * 0.34,
        ease: 'power1.inOut',
        onUpdate: () => placeAt(progress.t)
      });
    });
  }

  // Render node information into either Desktop Hover Popover or Mobile Detail Dock.
  const populateInfoCard = (container, node) => {
    if (!container || !node) return;
    container.dataset.theme = node.dataset.hfTheme || 'blue';

    const badgeEl = $('[data-hf-out-badge]', container);
    const metricEl = $('[data-hf-out-metric]', container);
    const titleEl = $('[data-hf-out-title]', container);
    const copyEl = $('[data-hf-out-copy]', container);
    const tagsEl = $('[data-hf-out-tags]', container);
    const linkEl = $('[data-hf-out-link]', container);
    const ctaEl = $('[data-hf-out-cta]', container);

    if (badgeEl) badgeEl.textContent = node.dataset.hfBadge || 'BUILD4U SOLUTION';
    if (metricEl) metricEl.textContent = node.dataset.hfMetric || 'Connected';
    if (titleEl) titleEl.textContent = node.dataset.hfTitle || 'Build4U';
    if (copyEl) copyEl.textContent = node.dataset.hfDetail || '';
    if (tagsEl) {
      const tags = (node.dataset.hfTags || '')
        .split('|')
        .map((item) => item.trim())
        .filter(Boolean);
      tagsEl.innerHTML = '';
      tags.forEach((tag) => {
        const span = document.createElement('span');
        span.textContent = tag;
        tagsEl.appendChild(span);
      });
    }
    if (linkEl) {
      linkEl.setAttribute('href', node.dataset.hfLink || '#pillars-title');
    }
    if (ctaEl) {
      ctaEl.textContent = node.dataset.hfCta || 'Explore solution';
    }
  };

  // Highlight active flow wires & connected cards inside a stage.
  const setStageFocus = (stage, activeNode) => {
    if (!stage) return;
    const nodes = $$('.b4u-hf-node', stage);
    const wires = $$('.b4u-hf-wire', stage);
    const dots = $$('.b4u-hf-pulse', stage);

    if (!activeNode) {
      stage.classList.remove('has-hf-focus');
      nodes.forEach((n) => n.classList.remove('is-hf-active', 'is-hf-primary'));
      wires.forEach((w) => w.classList.remove('is-hf-active'));
      dots.forEach((d) => d.classList.remove('is-hf-active'));
      return;
    }

    const key = activeNode.dataset.hfNode;
    const showAll = key === 'hub' || key === 'suite';
    stage.classList.add('has-hf-focus');

    nodes.forEach((n) => {
      const nKey = n.dataset.hfNode;
      const isPrimary = n === activeNode;
      const isActive = showAll || isPrimary || nKey === 'hub';
      n.classList.toggle('is-hf-primary', isPrimary);
      n.classList.toggle('is-hf-active', isActive);
    });

    wires.forEach((w) => {
      const wKey = w.dataset.hfWire;
      w.classList.toggle('is-hf-active', showAll || wKey === key);
    });

    dots.forEach((d) => {
      const dKey = d.dataset.hfWireDot;
      d.classList.toggle('is-hf-active', showAll || dKey === key);
    });
  };

  // Smart non-overlapping placement for Desktop Hover Popover.
  const positionDesktopTip = (node) => {
    if (!tip || !wrap || !node) return;

    const wrapRect = wrap.getBoundingClientRect();
    const surface = $('.b4u-hf-card-surface, .b4u-hf-hub-surface', node) || node;
    const nodeRect = surface.getBoundingClientRect();

    // Measure popover dimensions cleanly.
    const tipW = tip.offsetWidth || 316;
    const tipH = tip.offsetHeight || 206;
    const pad = 12;
    const key = node.dataset.hfNode;

    let left = 0;
    let top = 0;

    const relLeft = nodeRect.left - wrapRect.left;
    const relRight = nodeRect.right - wrapRect.left;
    const relTop = nodeRect.top - wrapRect.top;
    const relBottom = nodeRect.bottom - wrapRect.top;
    const relCenterX = relLeft + nodeRect.width / 2;

    if (key === 'web') {
      // Open into the airy top-right space beside Website4U so neither Website4U nor YOUR BUSINESS is covered.
      if (wrapRect.width - relRight >= tipW + 20) {
        left = relRight + 14;
        top = relTop;
      } else {
        left = relCenterX - tipW / 2;
        top = relBottom + 10;
      }
    } else if (key === 'suite') {
      // Open into the airy bottom-right space beside 5 IN 1 SOLUTION.
      if (wrapRect.width - relRight >= tipW + 20) {
        left = relRight + 14;
        top = relBottom - tipH;
      } else {
        left = relCenterX - tipW / 2;
        top = relTop - tipH - 10;
      }
    } else if (key === 'seo' || key === 'mkt') {
      // Upper-left / Upper-right: place directly below the card in its own side column.
      left = relCenterX - tipW / 2;
      top = relBottom + 10;
    } else if (key === 'smo' || key === 'wa') {
      // Lower-left / Lower-right: place directly above the card in its own side column.
      left = relCenterX - tipW / 2;
      top = relTop - tipH - 10;
    } else {
      // Center hub (YOUR BUSINESS): place to the right if room permits, otherwise right below.
      if (wrapRect.width - relRight >= tipW + 20) {
        left = relRight + 14;
        top = relTop + (nodeRect.height - tipH) / 2;
      } else {
        left = relCenterX - tipW / 2;
        top = relBottom + 10;
      }
    }

    const clampedLeft = Math.min(Math.max(left, pad), Math.max(pad, wrapRect.width - tipW - pad));
    const clampedTop = Math.min(Math.max(top, pad), Math.max(pad, wrapRect.height - tipH - pad));

    tip.style.left = `${Math.round(clampedLeft)}px`;
    tip.style.top = `${Math.round(clampedTop)}px`;
  };

  // Navigate or trigger modal/smooth-scroll when a card or CTA link is activated.
  const followLink = (href, triggerEl) => {
    if (!href) return;
    if (href === '#contact') {
      const modal = $('.modal-bg#contact') || $('.modal-bg');
      if (modal && typeof modal._b4uOpen === 'function') {
        modal._b4uOpen(triggerEl);
        return;
      }
    }
    if (href.startsWith('#')) {
      const target = href.length > 1 ? $(href) : null;
      if (target) {
        if (lenis) lenis.scrollTo(target, { offset: -72, duration: 1.1 });
        else target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        return;
      }
    }
    window.location.href = href;
  };

  // Wire up Desktop Hover & Keyboard Focus interactions.
  if (desktopStage) {
    let hideTimer = 0;
    let activeDesktopNode = null;

    const cancelHide = () => window.clearTimeout(hideTimer);

    const scheduleHide = () => {
      cancelHide();
      hideTimer = window.setTimeout(() => {
        if (tip && (tip.matches(':hover') || tip.contains(document.activeElement))) return;
        if (activeDesktopNode && (activeDesktopNode.matches(':hover') || activeDesktopNode === document.activeElement)) return;
        activeDesktopNode = null;
        setStageFocus(desktopStage, null);
        if (tip) {
          tip.classList.remove('show');
          tip.setAttribute('aria-hidden', 'true');
        }
      }, 190);
    };

    const showDesktopNode = (node) => {
      if (isMobileFlow()) return;
      cancelHide();
      activeDesktopNode = node;
      setStageFocus(desktopStage, node);
      if (tip) {
        populateInfoCard(tip, node);
        tip.classList.add('show');
        tip.setAttribute('aria-hidden', 'false');
        positionDesktopTip(node);
      }
    };

    if (tip) {
      tip.addEventListener('mouseenter', cancelHide);
      tip.addEventListener('mouseleave', scheduleHide);
      tip.addEventListener('focusin', cancelHide);
      tip.addEventListener('focusout', scheduleHide);

      const tipLink = $('[data-hf-out-link]', tip);
      tipLink?.addEventListener('click', (event) => {
        const href = tipLink.getAttribute('href') || '';
        if (href.startsWith('#')) {
          event.preventDefault();
          followLink(href, activeDesktopNode || tipLink);
        }
      });
    }

    $$('.b4u-hf-node', desktopStage).forEach((node) => {
      node.addEventListener('mouseenter', () => showDesktopNode(node));
      node.addEventListener('mouseleave', scheduleHide);
      node.addEventListener('focus', () => showDesktopNode(node));
      node.addEventListener('blur', scheduleHide);

      node.addEventListener('click', (event) => {
        if (isMobileFlow()) return;
        event.preventDefault();
        followLink(node.dataset.hfLink, node);
      });

      node.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          followLink(node.dataset.hfLink, node);
        }
      });
    });

    window.addEventListener(
      'resize',
      () => {
        if (activeDesktopNode && tip?.classList.contains('show') && !isMobileFlow()) {
          positionDesktopTip(activeDesktopNode);
        }
      },
      { passive: true }
    );
  }

  // Wire up Mobile Tap-to-Inspect interactions.
  if (mobileStage && mobileDock) {
    const mobileNodes = $$('.b4u-hf-node', mobileStage);
    const mobileLink = $('[data-hf-out-link]', mobileDock);

    const selectMobileNode = (node) => {
      setStageFocus(mobileStage, node);
      populateInfoCard(mobileDock, node);
    };

    mobileNodes.forEach((node) => {
      node.addEventListener('click', (event) => {
        event.preventDefault();
        selectMobileNode(node);
      });
      node.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') {
          event.preventDefault();
          selectMobileNode(node);
        }
      });
    });

    mobileLink?.addEventListener('click', (event) => {
      const href = mobileLink.getAttribute('href') || '';
      if (href.startsWith('#')) {
        event.preventDefault();
        followLink(href, mobileLink);
      }
    });
  }
})();
