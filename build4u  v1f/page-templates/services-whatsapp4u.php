<?php
/**
 * Template Name: Build4U Service: WhatsApp4U
 * Template Post Type: page
 */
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
defined( 'ABSPATH' ) || exit;
build4u_use_page( 'services-whatsapp4u' );
get_header();
?>
<main id="main" class="b4u-final-content">
<svg class="svg-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><defs><symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
  <symbol id="i-close" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-web" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/></symbol>
  <symbol id="i-seo" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5M8 12l2-3 2 2 3-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-social" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-email" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 4v16h16M8 15l3-4 3 2 5-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h.5a5.5 5.5 0 0 1 5.5 5.5V20M16 5.2a3.2 3.2 0 0 1 0 6.1M17 13a5.5 5.5 0 0 1 3.5 5.1V20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-spark" viewBox="0 0 24 24"><path d="m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2L12 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.7 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3Z" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="m12 3 8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.3 2.3 4.7-4.7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-cursor" viewBox="0 0 24 24"><path d="m5 3 14 10-7 1-3 7L5 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><path d="M7.2 3.5 4.8 5c-1.2.8-1.5 2.4-1 3.7 2.2 6.1 5.4 9.3 11.5 11.5 1.3.5 2.9.2 3.7-1l1.5-2.4c.3-.5.2-1.1-.3-1.4l-3.5-2c-.5-.3-1.1-.2-1.4.2l-1.2 1.5a12.2 12.2 0 0 1-5.4-5.4L9.2 8c.4-.4.5-.9.2-1.4l-2-3.5c-.3-.5-.9-.6-1.4-.3l1.2.7Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><path d="m8 5 11 7-11 7V5Z" fill="currentColor"/></symbol>
  <symbol id="i-pause" viewBox="0 0 24 24"><path d="M7 5h4v14H7zM14 5h4v14h-4z" fill="currentColor"/></symbol>
  <symbol id="i-code" viewBox="0 0 24 24"><path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-layers" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-bolt" viewBox="0 0 24 24"><path d="m13 2-9 12h7l-1 8 10-13h-7l1-7Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></symbol>
  <symbol id="i-heart" viewBox="0 0 24 24"><path d="M20.8 5.8a5.2 5.2 0 0 0-7.4 0L12 7.2l-1.4-1.4a5.2 5.2 0 0 0-7.4 7.4L12 22l8.8-8.8a5.2 5.2 0 0 0 0-7.4Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-message" viewBox="0 0 24 24"><path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 10h8M8 14h5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-instagram" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></symbol>
  <symbol id="i-linkedin" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 10v7M7.5 7v.01M11.5 17v-7M11.5 13a3 3 0 0 1 6 0v4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
  <symbol id="i-facebook" viewBox="0 0 24 24"><path d="M14 21v-8h3l.5-4H14V7c0-1.2.4-2 2-2h2V1.5c-.4-.1-1.7-.2-3-.2-3 0-5 1.8-5 5.2V9H7v4h3v8h4Z" fill="currentColor"/></symbol></defs></svg>
<!-- ==========================================================================
     HERO BANNER: WhatsApp4U Hero & Connected Conversation Ecosystem (.tech-hero)
     ========================================================================== -->
<section class="tech-hero tech-hero--eco" aria-labelledby="tech-title">
  <div class="container tech-hero-inner">
    <div class="tech-hero-split">
      <div class="tech-hero-copy">
        <span class="eyebrow reveal">WHATSAPP4U &middot; PART OF THE 5-IN-1 ECOSYSTEM</span>
        <h1 class="tech-hero-sub reveal" id="tech-title" style="--delay:60ms">Keep Every Customer Chat Organised on Official WhatsApp.</h1>
        <p class="tech-hero-lede reveal" style="--delay:120ms">Your customers already love messaging you on WhatsApp, yet running enquiries from one personal phone quickly leads to missed replies and lost context. WhatsApp4U sets up the official WhatsApp Business Platform for your team with a shared inbox, polite instant acknowledgements, and approved updates. Start with WhatsApp4U on its own today — even without changing your current website — and connect Website4U, SEO4U, SMO4U, or Marketing4U whenever you grow.</p>
        <p class="tech-hero-lede tech-hero-lede--tagline reveal" style="--delay:150ms"><b>Start with what you need today. Add the rest whenever you grow.</b></p>

        <div class="tech-hero-actions reveal" style="--delay:180ms">
          <a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
          <a class="btn btn-outline-light" href="#connected">See How Setup Works <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
        </div>
      </div>

      <div class="tech-stage tech-stage--eco reveal" style="--delay:140ms" data-svc-eco="wa">
        <div class="eco-section" aria-label="WhatsApp4U connected digital ecosystem">
          <div class="controls-bar" role="region" aria-label="Interactive WhatsApp4U ecosystem controls">
            <span class="controls-hint">
              <span class="controls-hint-dot" aria-hidden="true"></span>
              Tap or click any connected solution to toggle on/off
            </span>
            <div class="preset-pills" role="group" aria-label="Quick ecosystem presets">
              <button type="button" class="preset-pill is-active" data-preset="all" aria-pressed="true">All Solutions</button>
              <button type="button" class="preset-pill" data-preset="core" aria-pressed="false">WhatsApp4U Only</button>
              <button type="button" class="preset-pill" data-preset="website" aria-pressed="false">Website + WhatsApp</button>
              <button type="button" class="preset-pill" data-preset="funnel" aria-pressed="false">Full Lead Funnel</button>
            </div>
          </div>

          <div class="desktop-diagram-wrap">
            <svg class="ecosystem-svg" viewBox="20 34 1108 568" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Directed ecosystem diagram showing SEO4U and SMO4U driving visitors to Website4U, which triggers instant conversations in WhatsApp4U Core Solution alongside Marketing4U email follow-ups">
              <defs>
                <filter id="waEcoShadowSoft" x="-20%" y="-20%" width="140%" height="140%">
                  <feDropShadow dx="0" dy="8" stdDeviation="10" flood-color="#0b1626" flood-opacity="0.12" />
                </filter>
                <filter id="waEcoCoreBadgeGlow" x="-35%" y="-45%" width="170%" height="190%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#128c7e" flood-opacity="0.40" />
                </filter>
                <filter id="waEcoHeroGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="16" flood-color="#128c7e" flood-opacity="0.34" />
                </filter>
                <filter id="waEcoWebGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="12" flood-color="#0077b6" flood-opacity="0.25" />
                </filter>
                <filter id="waEcoNodeGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#0b1626" flood-opacity="0.14" />
                </filter>

                <linearGradient id="waEcoGradCorePill" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0b6e5f" />
                  <stop offset="55%" stop-color="#128c7e" />
                  <stop offset="100%" stop-color="#25d366" />
                </linearGradient>
                <linearGradient id="waEcoGradHero" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0b6e5f" />
                  <stop offset="55%" stop-color="#128c7e" />
                  <stop offset="100%" stop-color="#25d366" />
                </linearGradient>
                <linearGradient id="waEcoGradWeb" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0b3fa0" />
                  <stop offset="55%" stop-color="#0077b6" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="waEcoGradWebExisting" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#475569" />
                  <stop offset="100%" stop-color="#334155" />
                </linearGradient>
                <linearGradient id="waEcoGradSeo" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0096c7" />
                  <stop offset="100%" stop-color="#155eea" />
                </linearGradient>
                <linearGradient id="waEcoGradSmo" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#8b5cf6" />
                  <stop offset="100%" stop-color="#6d4aff" />
                </linearGradient>
                <linearGradient id="waEcoGradMkt" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#fb923c" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>

                <linearGradient id="waEcoArrowSeo" x1="364" y1="166" x2="502" y2="244" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#38bdf8" />
                  <stop offset="100%" stop-color="#155eea" />
                </linearGradient>
                <linearGradient id="waEcoArrowSmo" x1="364" y1="466" x2="502" y2="368" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#a78bfa" />
                  <stop offset="100%" stop-color="#6d4aff" />
                </linearGradient>
                <linearGradient id="waEcoArrowCoreOut" x1="654" y1="252" x2="774" y2="178" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#0096c7" />
                  <stop offset="50%" stop-color="#128c7e" />
                  <stop offset="100%" stop-color="#25d366" />
                </linearGradient>
                <linearGradient id="waEcoArrowCoreIn" x1="852" y1="274" x2="676" y2="294" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#25d366" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="waEcoArrowMktOut" x1="652" y1="368" x2="786" y2="474" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#fb923c" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>
                <linearGradient id="waEcoArrowMktIn" x1="842" y1="410" x2="676" y2="338" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#fdba74" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>

                <marker id="waEcoHeadSeo" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#155eea" />
                </marker>
                <marker id="waEcoHeadSmo" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#6d4aff" />
                </marker>
                <marker id="waEcoHeadGreen" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#128c7e" />
                </marker>
                <marker id="waEcoHeadTeal" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#0096c7" />
                </marker>
                <marker id="waEcoHeadMkt" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#ea580c" />
                </marker>
                <marker id="waEcoHeadGray" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="5" markerHeight="5" orient="auto">
                  <path d="M1,1 L9,5 L1,9 Z" fill="#94a3b8" />
                </marker>
              </defs>

              <!-- STAGE HEADERS -->
              <g class="svg-stage-headers" aria-hidden="true">
                <rect x="190" y="38" width="212" height="26" rx="13" fill="#eff6ff" />
                <text x="296" y="56" text-anchor="middle" class="svg-zone-pill svg-zone-pill--seo">01 &middot; DISCOVERY</text>

                <rect x="476" y="38" width="208" height="26" rx="13" fill="#e0f2fe" />
                <text x="580" y="56" text-anchor="middle" class="svg-zone-pill svg-zone-pill--web">02 &middot; WEBSITE ENTRY</text>

                <rect x="742" y="38" width="236" height="26" rx="13" fill="#ecfdf5" />
                <text x="860" y="56" text-anchor="middle" class="svg-zone-pill svg-zone-pill--wa">03 &middot; WHATSAPP &amp; RETAIN</text>
              </g>

              <!-- CONNECTOR 1: SEO4U -> Website -->
              <g class="svg-arrow-group" id="wa-arrow-seo">
                <path id="wa-path-seo" class="arrow-stroke" d="M 364 166 L 418 166 Q 454 166 474 198 L 502 242" stroke="url(#waEcoArrowSeo)" stroke-width="10" stroke-linecap="round" marker-end="url(#waEcoHeadSeo)" />
                <circle class="flow-dot" r="4" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.5s" repeatCount="indefinite">
                    <mpath href="#wa-path-seo" />
                  </animateMotion>
                </circle>
                <text x="434" y="132" text-anchor="middle" class="svg-arrow-label">Brings search</text>
                <text x="434" y="150" text-anchor="middle" class="svg-arrow-label">visitors</text>
              </g>

              <!-- CONNECTOR 2: SMO4U -> Website -->
              <g class="svg-arrow-group" id="wa-arrow-smo">
                <path id="wa-path-smo" class="arrow-stroke" d="M 364 466 L 418 466 Q 454 466 474 426 L 502 368" stroke="url(#waEcoArrowSmo)" stroke-width="10" stroke-linecap="round" marker-end="url(#waEcoHeadSmo)" />
                <circle class="flow-dot" r="4" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.7s" repeatCount="indefinite">
                    <mpath href="#wa-path-smo" />
                  </animateMotion>
                </circle>
                <text x="432" y="494" text-anchor="middle" class="svg-arrow-label">Social &amp; bio</text>
                <text x="432" y="512" text-anchor="middle" class="svg-arrow-label">click-to-chat</text>
              </g>

              <!-- CONNECTOR 3 (ALWAYS ACTIVE CORE FLOW): Website <-> WhatsApp4U Core Solution -->
              <g class="svg-arrow-group" id="wa-arrow-core">
                <path id="wa-path-core-out" class="arrow-stroke" d="M 652 246 L 684 198 Q 704 170 738 170 L 768 170" stroke="url(#waEcoArrowCoreOut)" stroke-width="11" stroke-linecap="round" marker-end="url(#waEcoHeadGreen)" />
                <path id="wa-path-core-in" class="arrow-stroke" d="M 856 274 L 856 286 Q 856 296 824 296 L 678 296" stroke="url(#waEcoArrowCoreIn)" stroke-width="10" stroke-linecap="round" marker-end="url(#waEcoHeadTeal)" />
                <circle class="flow-dot" r="4.3" fill="#ffffff" opacity="0.97">
                  <animateMotion dur="2.2s" repeatCount="indefinite">
                    <mpath href="#wa-path-core-out" />
                  </animateMotion>
                </circle>
                <circle class="flow-dot" r="3.8" fill="#d1fae5" opacity="0.94">
                  <animateMotion dur="2.4s" begin="1.1s" repeatCount="indefinite">
                    <mpath href="#wa-path-core-in" />
                  </animateMotion>
                </circle>
                <text x="720" y="130" text-anchor="middle" class="svg-arrow-label">Click-to-WhatsApp</text>
                <text x="720" y="148" text-anchor="middle" class="svg-arrow-label">&amp; form leads</text>
                <text x="756" y="256" text-anchor="middle" class="svg-arrow-sublabel">Quotes &amp; booking links</text>
              </g>

              <!-- CONNECTOR 4: Website <-> Marketing4U + Coordinated Follow-Up with WhatsApp4U -->
              <g class="svg-arrow-group" id="wa-arrow-mkt">
                <path d="M 860 286 L 860 404" stroke="#128c7e" stroke-width="2.2" stroke-dasharray="5 5" stroke-linecap="round" fill="none" />
                <rect x="786" y="340" width="148" height="24" rx="12" fill="#ecfdf5" />
                <text x="860" y="356.5" text-anchor="middle" class="svg-micro-tag svg-micro-tag--wa">Chat + Email synergy</text>

                <path id="wa-path-mkt-in" class="arrow-stroke" d="M 840 412 L 840 364 Q 840 338 810 338 L 676 338" stroke="url(#waEcoArrowMktIn)" stroke-width="10" stroke-linecap="round" marker-end="url(#waEcoHeadMkt)" />
                <path id="wa-path-mkt-out" class="arrow-stroke" d="M 652 368 L 688 434 Q 706 474 742 474 L 788 474" stroke="url(#waEcoArrowMktOut)" stroke-width="10" stroke-linecap="round" marker-end="url(#waEcoHeadMkt)" />
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.8s" repeatCount="indefinite">
                    <mpath href="#wa-path-mkt-out" />
                  </animateMotion>
                </circle>
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.8s" begin="1.4s" repeatCount="indefinite">
                    <mpath href="#wa-path-mkt-in" />
                  </animateMotion>
                </circle>
                <text x="746" y="396" text-anchor="middle" class="svg-arrow-label">Email nurture</text>
                <text x="746" y="414" text-anchor="middle" class="svg-arrow-label">&amp; repeat sales</text>
              </g>

              <!-- NODE 1 (TOP-LEFT): SEO4U -->
              <g class="svg-service-group" id="wa-node-seo" data-service="seo" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle SEO4U">
                <path d="M 186 78 Q 234 78 252 104" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#waEcoHeadGray)" />
                <circle cx="80" cy="78" r="8.5" fill="#64748b" />
                <path d="M 80 74 V 82 M 76 78 H 84" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="94" y="83" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="296" cy="166" r="64" fill="#ffffff" stroke="url(#waEcoGradSeo)" stroke-width="4" filter="url(#waEcoNodeGlow)" />
                  <circle cx="296" cy="166" r="55" fill="#eff6ff" stroke="#38bdf8" stroke-width="2" />
                  <g transform="translate(260, 134)">
                    <rect x="4" y="4" width="60" height="46" rx="5" fill="#ffffff" stroke="#0b3fa0" stroke-width="1.6" />
                    <rect x="4" y="4" width="60" height="11" rx="4" fill="#0096c7" />
                    <rect x="10" y="21" width="48" height="8" rx="3" fill="#f1f5f9" stroke="#155eea" stroke-width="1" />
                    <rect x="40" y="44" width="6" height="14" rx="1.5" fill="#f59e0b" />
                    <rect x="49" y="38" width="6" height="20" rx="1.5" fill="#22c55e" />
                    <rect x="58" y="31" width="6" height="27" rx="1.5" fill="#155eea" />
                    <path d="M 38 42 L 49 32 L 56 35 L 66 22" stroke="#0b3fa0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                    <circle cx="20" cy="39" r="11" fill="#dbeafe" fill-opacity="0.9" stroke="#0b3fa0" stroke-width="2.2" />
                    <line x1="12" y1="47" x2="3" y2="56" stroke="#0b3fa0" stroke-width="3.5" stroke-linecap="round" />
                  </g>
                </g>

                <rect x="116" y="108" width="100" height="32" rx="16" fill="url(#waEcoGradSeo)" />
                <text x="166" y="130" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">SEO4U</text>
                <text x="216" y="160" text-anchor="end" class="svg-subhead">GET FOUND ON</text>
                <text x="216" y="178" text-anchor="end" class="svg-subhead">GOOGLE</text>
                <text x="216" y="199" text-anchor="end" class="svg-body">Brings high-intent</text>
                <text x="216" y="217" text-anchor="end" class="svg-body">search &amp; Maps buyers</text>
                <text x="216" y="235" text-anchor="end" class="svg-body">to your website.</text>
              </g>

              <!-- NODE 2 (BOTTOM-LEFT): SMO4U -->
              <g class="svg-service-group" id="wa-node-smo" data-service="smo" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle SMO4U">
                <path d="M 186 384 Q 234 384 252 412" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#waEcoHeadGray)" />
                <circle cx="80" cy="384" r="8.5" fill="#64748b" />
                <path d="M 80 380 V 388 M 76 384 H 84" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="94" y="389" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="296" cy="474" r="64" fill="#ffffff" stroke="url(#waEcoGradSmo)" stroke-width="4" filter="url(#waEcoNodeGlow)" />
                  <circle cx="296" cy="474" r="55" fill="#f5f3ff" stroke="#a78bfa" stroke-width="2" />
                  <g transform="translate(256, 436)">
                    <rect x="6" y="10" width="18" height="15" rx="4" fill="#0096c7" />
                    <path d="M12 18 L15 21 L20 14" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    <rect x="31" y="2" width="18" height="15" rx="4" fill="#f43f5e" />
                    <circle cx="40" cy="9.5" r="3" fill="#ffffff" />
                    <rect x="56" y="10" width="18" height="15" rx="4" fill="#6d4aff" />
                    <path d="M61 17 H69" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <path d="M24 38 L52 26 V50 L24 42 Z" fill="#ffffff" stroke="#4c1d95" stroke-width="1.8" stroke-linejoin="round" />
                    <rect x="28" y="42" width="6" height="11" rx="2" fill="#6d4aff" />
                    <circle cx="24" cy="60" r="6" fill="#a78bfa" />
                    <circle cx="40" cy="58" r="7" fill="#6d4aff" />
                    <circle cx="56" cy="60" r="6" fill="#a78bfa" />
                    <path d="M15 73 Q24 65 33 73" fill="#a78bfa" />
                    <path d="M30 74 Q40 65 50 74" fill="#6d4aff" />
                    <path d="M47 73 Q56 65 65 73" fill="#a78bfa" />
                  </g>
                </g>

                <rect x="114" y="412" width="102" height="32" rx="16" fill="url(#waEcoGradSmo)" />
                <text x="165" y="434" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">SMO4U</text>
                <text x="216" y="464" text-anchor="end" class="svg-subhead">GROW ON SOCIAL</text>
                <text x="216" y="482" text-anchor="end" class="svg-subhead">MEDIA</text>
                <text x="216" y="503" text-anchor="end" class="svg-body">Sends social profile</text>
                <text x="216" y="521" text-anchor="end" class="svg-body">visitors &amp; direct bio</text>
                <text x="216" y="539" text-anchor="end" class="svg-body">click-to-chat leads.</text>
              </g>

              <!-- NODE 3 (CENTER ENTRY HUB): Website4U <-> Existing Website Smart Toggle -->
              <g class="svg-service-group svg-web-hub-group" id="wa-node-web" data-service="web" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle Website4U or connect your existing website">
                <rect id="wa-web-tag-bg" x="492" y="174" width="176" height="24" rx="12" fill="#e0f2fe" />
                <text id="wa-web-tag-text" x="580" y="191" text-anchor="middle" class="svg-micro-tag">Website4U &middot; Connected</text>

                <g class="svg-medallion-lift">
                  <circle cx="580" cy="304" r="94" fill="none" stroke="#bae6fd" stroke-width="1.5" opacity="0.82" />
                  <circle id="wa-web-main-circle" cx="580" cy="304" r="82" fill="url(#waEcoGradWeb)" filter="url(#waEcoWebGlow)" />
                  <circle id="wa-web-inner-dash" cx="580" cy="304" r="73" fill="none" stroke="#7dd3fc" stroke-opacity="0.46" stroke-width="1.5" stroke-dasharray="12 7" />

                  <g transform="translate(522, 260)">
                    <rect x="0" y="0" width="116" height="88" rx="9" fill="#ffffff" stroke="#0b1626" stroke-width="1.5" />
                    <path d="M0 9 C0 4 4 0 9 0 H107 C112 0 116 4 116 9 V16 H0 Z" fill="#dbeafe" />
                    <circle cx="10" cy="8" r="2.5" fill="#ef4444" />
                    <circle cx="18" cy="8" r="2.5" fill="#f59e0b" />
                    <circle cx="26" cy="8" r="2.5" fill="#22c55e" />
                    <rect x="37" y="5" width="68" height="6" rx="3" fill="#ffffff" />
                    <rect x="9" y="22" width="98" height="31" rx="4.5" fill="#0b3fa0" />
                    <rect x="16" y="29" width="38" height="4.5" rx="2.2" fill="#38bdf8" />
                    <rect x="16" y="37" width="28" height="3" rx="1.5" fill="#bfdbfe" />
                    <rect x="16" y="43" width="22" height="3" rx="1.5" fill="#93c5fd" />
                    <rect x="65" y="27" width="35" height="21" rx="3.5" fill="#ecfdf5" />
                    <circle cx="82.5" cy="37.5" r="7" fill="#25d366" />
                    <path d="M79.5 37.5 L81.8 39.8 L86 35.5" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    <rect x="9" y="59" width="30" height="21" rx="3.5" fill="#eff6ff" />
                    <circle cx="24" cy="66.5" r="3.8" fill="#155eea" />
                    <rect x="14" y="73.5" width="20" height="2.6" rx="1.3" fill="#94a3b8" />
                    <rect x="43" y="59" width="30" height="21" rx="3.5" fill="#f5f3ff" />
                    <circle cx="58" cy="66.5" r="3.8" fill="#6d4aff" />
                    <rect x="48" y="73.5" width="20" height="2.6" rx="1.3" fill="#94a3b8" />
                    <rect x="77" y="59" width="30" height="21" rx="3.5" fill="#ecfdf5" />
                    <circle cx="92" cy="66.5" r="3.8" fill="#16a34a" />
                    <rect x="82" y="73.5" width="20" height="2.6" rx="1.3" fill="#94a3b8" />
                  </g>
                </g>

                <rect id="wa-web-pill-bg" x="504" y="408" width="152" height="36" rx="18" fill="url(#waEcoGradWeb)" filter="url(#waEcoShadowSoft)" />
                <text id="wa-web-pill-text" x="580" y="432" text-anchor="middle" class="svg-pill-text">Website4U</text>

                <text id="wa-web-subhead" x="580" y="464" text-anchor="middle" class="svg-subhead">YOUR WEBSITE ENTRY</text>
                <text id="wa-web-body-1" x="580" y="485" text-anchor="middle" class="svg-body">Click-to-WhatsApp CTAs</text>
                <text id="wa-web-body-2" x="580" y="503" text-anchor="middle" class="svg-body">&amp; lead forms start</text>
                <text id="wa-web-body-3" x="580" y="521" text-anchor="middle" class="svg-body">instant conversations.</text>
              </g>

              <!-- NODE 4 (CORE HERO): WhatsApp4U — Official WhatsApp Business Platform -->
              <g id="wa-hub-core">
                <circle cx="860" cy="188" r="98" fill="none" stroke="#6ee7b7" stroke-width="1.8" opacity="0.9" />
                <circle class="hub-pulse-ring" cx="860" cy="188" r="88" fill="#d1fae5" fill-opacity="0.52" stroke="#128c7e" stroke-opacity="0.32" stroke-width="1.8" />

                <g filter="url(#waEcoCoreBadgeGlow)">
                  <rect x="764" y="72" width="192" height="32" rx="16" fill="url(#waEcoGradCorePill)" />
                  <text x="860" y="93" text-anchor="middle" class="svg-core-pill-text">CORE SOLUTION</text>
                </g>

                <circle cx="860" cy="188" r="76" fill="url(#waEcoGradHero)" filter="url(#waEcoHeroGlow)" />
                <circle cx="860" cy="188" r="67" fill="none" stroke="#a7f3d0" stroke-opacity="0.58" stroke-width="1.5" stroke-dasharray="12 7" />
                <circle cx="793" cy="188" r="3.4" fill="#a7f3d0" />
                <circle cx="927" cy="188" r="3.4" fill="#a7f3d0" />

                <!-- Verified WhatsApp Business Inbox UI inside Hero Medallion -->
                <g transform="translate(810, 148)">
                  <rect x="0" y="0" width="100" height="80" rx="9" fill="#ffffff" stroke="#064e3b" stroke-width="1.5" />
                  <path d="M0 9 C0 4 4 0 9 0 H91 C96 0 100 4 100 9 V19 H0 Z" fill="#075e54" />
                  <circle cx="12" cy="9.5" r="4.5" fill="#25d366" />
                  <rect x="21" y="7" width="42" height="4.5" rx="2.25" fill="#ffffff" />
                  <circle cx="88" cy="9.5" r="4.5" fill="#34d399" />
                  <path d="M85.8 9.5 L87.4 11.1 L90.5 8" stroke="#064e3b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />

                  <!-- Customer enquiry bubble -->
                  <rect x="8" y="25" width="56" height="15" rx="6" fill="#f1f5f9" />
                  <rect x="14" y="30.5" width="42" height="4" rx="2" fill="#475569" />

                  <!-- Official automated reply bubble with double ticks -->
                  <rect x="28" y="45" width="64" height="17" rx="6" fill="#dcfce7" stroke="#86efac" stroke-width="1" />
                  <rect x="34" y="51.5" width="38" height="4" rx="2" fill="#065f46" />
                  <path d="M77 53.5 L79.5 56 L84 51 M81 53.5 L83.5 56 L88 51" stroke="#0284c7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />

                  <!-- Quick-reply pills -->
                  <rect x="8" y="66" width="40" height="9" rx="4.5" fill="#ecfdf5" />
                  <rect x="15" y="69.2" width="26" height="2.6" rx="1.3" fill="#128c7e" />
                  <rect x="52" y="66" width="40" height="9" rx="4.5" fill="#ecfdf5" />
                  <rect x="59" y="69.2" width="26" height="2.6" rx="1.3" fill="#128c7e" />
                </g>

                <rect x="948" y="112" width="144" height="34" rx="17" fill="url(#waEcoGradHero)" filter="url(#waEcoShadowSoft)" />
                <text x="1020" y="135" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">WhatsApp4U</text>

                <text x="948" y="165" text-anchor="start" class="svg-subhead">TURN CHATS INTO</text>
                <text x="948" y="183" text-anchor="start" class="svg-subhead">BUSINESS</text>
                <text x="948" y="204" text-anchor="start" class="svg-body">Shared team inbox,</text>
                <text x="948" y="222" text-anchor="start" class="svg-body">automated templates</text>
                <text x="948" y="240" text-anchor="start" class="svg-body">&amp; live customer chat.</text>

                <rect x="948" y="252" width="154" height="24" rx="12" fill="#ecfdf5" />
                <text x="1025" y="268.5" text-anchor="middle" class="svg-micro-tag svg-micro-tag--wa">Official Meta API</text>
              </g>

              <!-- NODE 5 (BOTTOM-RIGHT): Marketing4U -->
              <g class="svg-service-group" id="wa-node-mkt" data-service="mkt" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle Marketing4U">
                <path d="M 974 386 Q 928 386 906 414" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#waEcoHeadGray)" />
                <circle cx="990" cy="386" r="8.5" fill="#64748b" />
                <path d="M 990 382 V 390 M 986 386 H 994" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="1004" y="391" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="860" cy="476" r="64" fill="#ffffff" stroke="url(#waEcoGradMkt)" stroke-width="4" filter="url(#waEcoNodeGlow)" />
                  <circle cx="860" cy="476" r="55" fill="#fff7ed" stroke="#fb923c" stroke-width="2" />
                  <g transform="translate(822, 438)">
                    <path d="M8 22 H40 L29 40 V54 L19 50 V40 Z" fill="#ea580c" stroke="#7c2d12" stroke-width="1.6" stroke-linejoin="round" />
                    <circle cx="24" cy="62" r="7.5" fill="#fbbf24" stroke="#7c2d12" stroke-width="1.4" />
                    <path d="M20.8 62 L23.1 64.3 L27.5 59.8" stroke="#7c2d12" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                    <rect x="44" y="14" width="24" height="17" rx="3" fill="#ffffff" stroke="#7c2d12" stroke-width="1.5" />
                    <path d="M45 16 L56 24 L67 16" stroke="#ea580c" stroke-width="1.6" fill="none" />
                    <circle cx="56" cy="52" r="13" fill="#ffffff" stroke="#ea580c" stroke-width="2" />
                    <path d="M51 50 A6 6 0 0 1 61 49 M61 54 A6 6 0 0 1 51 55" stroke="#ea580c" stroke-width="2" stroke-linecap="round" fill="none" />
                  </g>
                </g>

                <rect x="944" y="414" width="140" height="32" rx="16" fill="url(#waEcoGradMkt)" />
                <text x="1014" y="436" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">Marketing4U</text>
                <text x="944" y="466" text-anchor="start" class="svg-subhead">BRING CUSTOMERS</text>
                <text x="944" y="484" text-anchor="start" class="svg-subhead">BACK</text>
                <text x="944" y="505" text-anchor="start" class="svg-body">Coordinates email</text>
                <text x="944" y="523" text-anchor="start" class="svg-body">proposals, offers &amp;</text>
                <text x="944" y="541" text-anchor="start" class="svg-body">repeat-buyer nurture.</text>
              </g>
            </svg>
          </div>

          <!-- ================================================================
               MOBILE CONVERSATION ECOSYSTEM ILLUSTRATION (<= 820px)
               ================================================================ -->
          <div class="w4u-meco-card" aria-label="WhatsApp4U Conversation Ecosystem — Official WhatsApp Business Platform">
            <div class="w4u-meco-head">
              <strong class="w4u-meco-title">WHATSAPP4U &bull; CONVERSATION ECOSYSTEM</strong>
              <span class="w4u-meco-sub">OFFICIAL WHATSAPP BUSINESS PLATFORM</span>
            </div>

            <div class="w4u-meco-stage">
              <svg class="w4u-meco-svg" viewBox="0 0 540 980" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Vertical WhatsApp4U Conversation Ecosystem diagram showing SEO4U and SMO4U sending visitors to Website4U, triggering WhatsApp4U Core Solution conversations alongside Marketing4U email follow-ups">
                <defs>
                  <filter id="wamShadowSoft" x="-20%" y="-20%" width="140%" height="140%">
                    <feDropShadow dx="0" dy="6" stdDeviation="8" flood-color="#0b1626" flood-opacity="0.14" />
                  </filter>
                  <filter id="wamCoreGlow" x="-25%" y="-35%" width="150%" height="170%">
                    <feDropShadow dx="0" dy="5" stdDeviation="9" flood-color="#128c7e" flood-opacity="0.36" />
                  </filter>
                  <filter id="wamHeroGlow" x="-25%" y="-25%" width="150%" height="150%">
                    <feDropShadow dx="0" dy="8" stdDeviation="14" flood-color="#128c7e" flood-opacity="0.32" />
                  </filter>
                  <filter id="wamNodeShadow" x="-25%" y="-25%" width="150%" height="150%">
                    <feDropShadow dx="0" dy="6" stdDeviation="9" flood-color="#0b1626" flood-opacity="0.11" />
                  </filter>

                  <linearGradient id="wamGradCore" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0b6e5f" />
                    <stop offset="55%" stop-color="#128c7e" />
                    <stop offset="100%" stop-color="#25d366" />
                  </linearGradient>
                  <linearGradient id="wamGradWeb" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0b3fa0" />
                    <stop offset="100%" stop-color="#0096c7" />
                  </linearGradient>
                  <linearGradient id="wamGradSeo" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#1d8cd8" />
                    <stop offset="100%" stop-color="#155eea" />
                  </linearGradient>
                  <linearGradient id="wamGradSmo" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#8b5cf6" />
                    <stop offset="100%" stop-color="#6d4aff" />
                  </linearGradient>
                  <linearGradient id="wamGradMkt" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#fb923c" />
                    <stop offset="100%" stop-color="#ea580c" />
                  </linearGradient>

                  <linearGradient id="wamArrowSeo" x1="168" y1="124" x2="250" y2="270" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#38bdf8" />
                    <stop offset="100%" stop-color="#155eea" />
                  </linearGradient>
                  <linearGradient id="wamArrowSmo" x1="372" y1="124" x2="290" y2="270" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#a78bfa" />
                    <stop offset="100%" stop-color="#6d4aff" />
                  </linearGradient>
                  <linearGradient id="wamArrowCore" x1="248" y1="468" x2="248" y2="526" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#0096c7" />
                    <stop offset="100%" stop-color="#128c7e" />
                  </linearGradient>

                  <marker id="wamHeadSeo" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3" markerHeight="3" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#155eea" />
                  </marker>
                  <marker id="wamHeadSmo" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3" markerHeight="3" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#6d4aff" />
                  </marker>
                  <marker id="wamHeadGreen" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3" markerHeight="3" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#128c7e" />
                  </marker>
                  <marker id="wamHeadTeal" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3" markerHeight="3" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#0096c7" />
                  </marker>
                  <marker id="wamHeadMkt" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3" markerHeight="3" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#ea580c" />
                  </marker>
                </defs>

                <!-- ROW 1 -> ROW 2 ARROWS: SEO4U & SMO4U -> Website4U -->
                <g class="wm-arrow-group">
                  <path id="wamPathSeo" d="M 168 124 L 224 124 Q 248 124 248 148 L 248 262" stroke="url(#wamArrowSeo)" stroke-width="9" stroke-linecap="round" marker-end="url(#wamHeadSeo)" />
                  <circle class="wm-flow-dot" r="3.5" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.4s" repeatCount="indefinite"><mpath href="#wamPathSeo" /></animateMotion>
                  </circle>
                  <text x="208" y="162" text-anchor="middle" class="wm-arrow-label">Search</text>
                  <text x="208" y="178" text-anchor="middle" class="wm-arrow-label">visitors</text>
                </g>

                <g class="wm-arrow-group">
                  <path id="wamPathSmo" d="M 372 124 L 316 124 Q 292 124 292 148 L 292 262" stroke="url(#wamArrowSmo)" stroke-width="9" stroke-linecap="round" marker-end="url(#wamHeadSmo)" />
                  <circle class="wm-flow-dot" r="3.5" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.6s" repeatCount="indefinite"><mpath href="#wamPathSmo" /></animateMotion>
                  </circle>
                  <text x="332" y="162" text-anchor="middle" class="wm-arrow-label">Social &amp;</text>
                  <text x="332" y="178" text-anchor="middle" class="wm-arrow-label">bio clicks</text>
                </g>

                <!-- ROW 2 <-> ROW 3 ARROWS: Website4U <-> WhatsApp4U Core Solution -->
                <g class="wm-arrow-group">
                  <path id="wamPathCoreDown" d="M 248 470 L 248 518" stroke="url(#wamArrowCore)" stroke-width="10" stroke-linecap="round" marker-end="url(#wamHeadGreen)" />
                  <path id="wamPathCoreUp" d="M 292 528 L 292 480" stroke="#0096c7" stroke-width="9" stroke-linecap="round" marker-end="url(#wamHeadTeal)" />
                  <text x="150" y="495" text-anchor="middle" class="wm-arrow-label">Click-to-WhatsApp</text>
                  <text x="150" y="511" text-anchor="middle" class="wm-arrow-label">&amp; form leads</text>
                  <text x="390" y="495" text-anchor="middle" class="wm-arrow-label">Quotes, catalog</text>
                  <text x="390" y="511" text-anchor="middle" class="wm-arrow-label">&amp; booking links</text>
                </g>

                <!-- ROW 3 <-> ROW 4 ARROWS: WhatsApp4U <-> Marketing4U -->
                <g class="wm-arrow-group">
                  <path d="M 248 820 L 248 858" stroke="#ea580c" stroke-width="8.5" stroke-linecap="round" marker-end="url(#wamHeadMkt)" />
                  <path d="M 292 868 L 292 830" stroke="#128c7e" stroke-width="8.5" stroke-linecap="round" marker-end="url(#wamHeadGreen)" />
                  <text x="154" y="848" text-anchor="middle" class="wm-arrow-label">Email follow-up</text>
                  <text x="386" y="848" text-anchor="middle" class="wm-arrow-label">Chat replies</text>
                </g>

                <!-- ROW 1 LEFT: SEO4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>" aria-label="Explore SEO4U">
                  <g id="wam-node-seo">
                    <circle cx="42" cy="22" r="8.5" fill="#5b708b" />
                    <path d="M 42 18.5 V 25.5 M 38.5 22 H 45.5" stroke="#ffffff" stroke-width="1.7" stroke-linecap="round" />
                    <text x="56" y="27" class="wm-add-text">Add anytime</text>

                    <rect x="72" y="38" width="92" height="28" rx="14" fill="url(#wamGradSeo)" />
                    <text x="118" y="57" text-anchor="middle" class="wm-pill-text">SEO4U</text>

                    <g class="wm-medallion">
                      <circle cx="118" cy="124" r="50" fill="#ffffff" stroke="url(#wamGradSeo)" stroke-width="3.4" filter="url(#wamNodeShadow)" />
                      <circle cx="118" cy="124" r="42" fill="#eff6ff" stroke="#38bdf8" stroke-width="1.6" />
                      <g transform="translate(91, 100) scale(0.8)">
                        <rect x="4" y="4" width="58" height="44" rx="5" fill="#ffffff" stroke="#0b3fa0" stroke-width="1.6" />
                        <rect x="4" y="4" width="58" height="10.5" rx="4" fill="#0096c7" />
                        <rect x="38" y="42" width="6" height="13" rx="1.5" fill="#f59e0b" />
                        <rect x="47" y="36" width="6" height="19" rx="1.5" fill="#22c55e" />
                        <rect x="56" y="29" width="6" height="26" rx="1.5" fill="#155eea" />
                        <circle cx="20" cy="37" r="10.5" fill="#dbeafe" stroke="#0b3fa0" stroke-width="2.1" />
                        <line x1="12.5" y1="44.5" x2="4" y2="53" stroke="#0b3fa0" stroke-width="3.3" stroke-linecap="round" />
                      </g>
                    </g>

                    <text x="118" y="194" text-anchor="middle" class="wm-subhead">GET FOUND ON</text>
                    <text x="118" y="211" text-anchor="middle" class="wm-subhead">GOOGLE</text>
                    <text x="118" y="229" text-anchor="middle" class="wm-body">Brings search &amp;</text>
                    <text x="118" y="245" text-anchor="middle" class="wm-body">Maps visitors.</text>
                  </g>
                </a>

                <!-- ROW 1 RIGHT: SMO4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-smo4u' ) ); ?>" aria-label="Explore SMO4U">
                  <g id="wam-node-smo">
                    <circle cx="404" cy="22" r="8.5" fill="#5b708b" />
                    <path d="M 404 18.5 V 25.5 M 400.5 22 H 407.5" stroke="#ffffff" stroke-width="1.7" stroke-linecap="round" />
                    <text x="418" y="27" class="wm-add-text">Add anytime</text>

                    <rect x="375" y="38" width="94" height="28" rx="14" fill="url(#wamGradSmo)" />
                    <text x="422" y="57" text-anchor="middle" class="wm-pill-text">SMO4U</text>

                    <g class="wm-medallion">
                      <circle cx="422" cy="124" r="50" fill="#ffffff" stroke="url(#wamGradSmo)" stroke-width="3.4" filter="url(#wamNodeShadow)" />
                      <circle cx="422" cy="124" r="42" fill="#f5f3ff" stroke="#a78bfa" stroke-width="1.6" />
                      <g transform="translate(392, 94) scale(0.8)">
                        <rect x="6" y="10" width="17" height="14" rx="3.5" fill="#0096c7" />
                        <rect x="30" y="2" width="17" height="14" rx="3.5" fill="#f43f5e" />
                        <rect x="54" y="10" width="17" height="14" rx="3.5" fill="#6d4aff" />
                        <path d="M23 36 L50 25 V48 L23 40 Z" fill="#ffffff" stroke="#4c1d95" stroke-width="1.8" stroke-linejoin="round" />
                        <circle cx="23" cy="58" r="5.5" fill="#a78bfa" />
                        <circle cx="38.5" cy="56" r="6.5" fill="#6d4aff" />
                        <circle cx="54" cy="58" r="5.5" fill="#a78bfa" />
                      </g>
                    </g>

                    <text x="422" y="194" text-anchor="middle" class="wm-subhead">GROW ON</text>
                    <text x="422" y="211" text-anchor="middle" class="wm-subhead">SOCIAL MEDIA</text>
                    <text x="422" y="229" text-anchor="middle" class="wm-body">Sends social &amp;</text>
                    <text x="422" y="245" text-anchor="middle" class="wm-body">bio click-to-chat.</text>
                  </g>
                </a>

                <!-- ROW 2 MIDDLE ENTRY: Website4U (or Existing Website) -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-website4u' ) ); ?>" aria-label="Explore Website4U">
                  <g id="wam-node-web">
                    <rect x="172" y="276" width="196" height="24" rx="12" fill="#e0f2fe" />
                    <text x="270" y="292.5" text-anchor="middle" class="wm-micro-tag">Website4U &middot; Or Existing Site</text>

                    <g class="wm-medallion">
                      <circle cx="270" cy="364" r="56" fill="url(#wamGradWeb)" filter="url(#wamNodeShadow)" />
                      <circle cx="270" cy="364" r="48" fill="none" stroke="#7dd3fc" stroke-opacity="0.5" stroke-width="1.3" stroke-dasharray="9 5" />
                      <g transform="translate(232, 335)">
                        <rect x="0" y="0" width="76" height="58" rx="6" fill="#ffffff" stroke="#0b1626" stroke-width="1.3" />
                        <path d="M0 6 C0 2.7 2.7 0 6 0 H70 C73.3 0 76 2.7 76 6 V11 H0 Z" fill="#e2eefb" />
                        <circle cx="7" cy="5.5" r="1.8" fill="#ef4444" />
                        <circle cx="12.5" cy="5.5" r="1.8" fill="#f59e0b" />
                        <circle cx="18" cy="5.5" r="1.8" fill="#22c55e" />
                        <rect x="6" y="16" width="64" height="21" rx="3.5" fill="#0b3fa0" />
                        <rect x="11" y="21" width="26" height="3.2" rx="1.6" fill="#38bdf8" />
                        <rect x="11" y="27" width="19" height="2.4" rx="1.2" fill="#bfdbfe" />
                        <circle cx="57" cy="26.5" r="6" fill="#25d366" />
                        <path d="M54.5 26.5 L56.4 28.4 L60 24.8" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <rect x="6" y="41" width="19" height="12" rx="2.5" fill="#eff6ff" />
                        <rect x="28.5" y="41" width="19" height="12" rx="2.5" fill="#f5f3ff" />
                        <rect x="51" y="41" width="19" height="12" rx="2.5" fill="#ecfdf5" />
                      </g>
                    </g>

                    <rect x="206" y="410" width="128" height="30" rx="15" fill="url(#wamGradWeb)" filter="url(#wamShadowSoft)" />
                    <text x="270" y="430" text-anchor="middle" class="wm-pill-text">Website4U</text>
                    <text x="270" y="458" text-anchor="middle" class="wm-subhead">YOUR WEBSITE ENTRY</text>
                  </g>
                </a>

                <!-- ROW 3 HERO CENTERPIECE (CORE SOLUTION): WhatsApp4U -->
                <g id="wam-hub-core">
                  <circle cx="270" cy="650" r="90" fill="none" stroke="#6ee7b7" stroke-width="1.6" opacity="0.9" />
                  <circle cx="270" cy="650" r="82" fill="#d1fae5" fill-opacity="0.5" stroke="#128c7e" stroke-opacity="0.3" stroke-width="1.6" />

                  <g filter="url(#wamCoreGlow)">
                    <rect x="178" y="534" width="184" height="34" rx="17" fill="url(#wamGradCore)" />
                    <text x="270" y="556.5" text-anchor="middle" class="wm-core-pill-text">CORE SOLUTION</text>
                  </g>

                  <circle cx="270" cy="650" r="73" fill="url(#wamGradCore)" filter="url(#wamHeroGlow)" />
                  <circle cx="270" cy="650" r="64" fill="none" stroke="#a7f3d0" stroke-opacity="0.56" stroke-width="1.4" stroke-dasharray="10 6" />
                  <circle cx="206" cy="650" r="3.2" fill="#a7f3d0" />
                  <circle cx="334" cy="650" r="3.2" fill="#a7f3d0" />

                  <!-- Verified WhatsApp Business Team Inbox UI -->
                  <g transform="translate(220, 610)">
                    <rect x="0" y="0" width="100" height="80" rx="9" fill="#ffffff" stroke="#064e3b" stroke-width="1.4" />
                    <path d="M0 9 C0 4 4 0 9 0 H91 C96 0 100 4 100 9 V19 H0 Z" fill="#075e54" />
                    <circle cx="12" cy="9.5" r="4.5" fill="#25d366" />
                    <rect x="21" y="7" width="42" height="4.5" rx="2.25" fill="#ffffff" />
                    <circle cx="88" cy="9.5" r="4.5" fill="#34d399" />
                    <path d="M85.8 9.5 L87.4 11.1 L90.5 8" stroke="#064e3b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <rect x="8" y="25" width="56" height="15" rx="6" fill="#f1f5f9" />
                    <rect x="14" y="30.5" width="42" height="4" rx="2" fill="#475569" />
                    <rect x="28" y="45" width="64" height="17" rx="6" fill="#dcfce7" stroke="#86efac" stroke-width="1" />
                    <rect x="34" y="51.5" width="38" height="4" rx="2" fill="#065f46" />
                    <path d="M77 53.5 L79.5 56 L84 51 M81 53.5 L83.5 56 L88 51" stroke="#0284c7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <rect x="8" y="66" width="40" height="9" rx="4.5" fill="#ecfdf5" />
                    <rect x="15" y="69.2" width="26" height="2.6" rx="1.3" fill="#128c7e" />
                    <rect x="52" y="66" width="40" height="9" rx="4.5" fill="#ecfdf5" />
                    <rect x="59" y="69.2" width="26" height="2.6" rx="1.3" fill="#128c7e" />
                  </g>

                  <rect x="196" y="712" width="148" height="34" rx="17" fill="url(#wamGradCore)" filter="url(#wamShadowSoft)" />
                  <text x="270" y="734.5" text-anchor="middle" class="wm-pill-text wm-pill-text--lg">WhatsApp4U</text>

                  <text x="270" y="770" text-anchor="middle" class="wm-subhead">TURN CHATS INTO BUSINESS</text>
                  <text x="270" y="790" text-anchor="middle" class="wm-body">Shared team inbox, automated replies,</text>
                  <text x="270" y="807" text-anchor="middle" class="wm-body">order updates &amp; live WhatsApp support.</text>
                </g>

                <!-- ROW 4 COMPANION RETENTION: Marketing4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>" aria-label="Explore Marketing4U">
                  <g id="wam-node-mkt">
                    <rect x="36" y="874" width="468" height="92" rx="10" fill="#ffffff" filter="url(#wamNodeShadow)" />
                    <g class="wm-medallion">
                      <circle cx="96" cy="920" r="36" fill="#fff7ed" stroke="url(#wamGradMkt)" stroke-width="3" />
                      <g transform="translate(73, 897) scale(0.68)">
                        <path d="M8 21 H38 L27.5 38 V51 L18.5 47.5 V38 Z" fill="#ea580c" stroke="#7c2d12" stroke-width="1.6" stroke-linejoin="round" />
                        <rect x="42" y="13" width="23" height="16" rx="3" fill="#ffffff" stroke="#7c2d12" stroke-width="1.6" />
                        <path d="M43 15 L53.5 22.5 L64 15" stroke="#ea580c" stroke-width="1.6" fill="none" />
                        <circle cx="53.5" cy="49.5" r="12" fill="#ffffff" stroke="#ea580c" stroke-width="2" />
                      </g>
                    </g>

                    <rect x="148" y="886" width="124" height="26" rx="13" fill="url(#wamGradMkt)" />
                    <text x="210" y="903.5" text-anchor="middle" class="wm-pill-text" style="font-size:14.5px">Marketing4U</text>

                    <circle cx="388" cy="899" r="8" fill="#5b708b" />
                    <path d="M 388 895.5 V 902.5 M 384.5 899 H 391.5" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round" />
                    <text x="401" y="904" class="wm-add-text">Add anytime</text>

                    <text x="148" y="931" text-anchor="start" class="wm-subhead">BRING CUSTOMERS BACK</text>
                    <text x="148" y="950" text-anchor="start" class="wm-body">Pairs WhatsApp chat with email follow-ups &amp; offers.</text>
                  </g>
                </a>
              </svg>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 01: WHATSAPP BUSINESS PLATFORM FOR BUSINESSES — Split Showcase (#split-craft)
     ========================================================================== -->
<section class="w4u-section w4u-split" id="split-craft" aria-labelledby="split-craft-title">
  <div class="container w4u-split-grid">
    <figure class="w4u-split-figure reveal" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--left w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp4u-craft.jpg' ) ); ?>" width="960" height="720" alt="Small business support team managing customer enquiries calmly in a shared WhatsApp workspace." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>One Calm Team Inbox</strong><small>Shared Access · Clear Ownership</small></div>
      </figcaption>
    </figure>

    <div class="w4u-split-copy reveal" style="--delay:80ms">
      <span class="eyebrow">01 · END PERSONAL-PHONE CHAOS</span>
      <h2 class="section-title" id="split-craft-title">Warm, quick replies your customers trust, <span class="text-gradient">organised for your whole team.</span></h2>
      <p class="section-copy">In many Indian SMEs, clinics, and growing startups, customer chats live on two or three staff phones. When someone goes on leave or changes jobs, buyer history disappears. WhatsApp4U brings every enquiry, order question, and support chat into one official business number that your whole team can answer together — while staying completely standalone or connecting smoothly to the rest of <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'home' ) ); ?>">Build4U’s 5-in-1 ecosystem</a>.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Built for SMEs, startups &amp; service teams</strong><p>Whether two people handle sales or twenty people run branches, every chat gets assigned clearly so no customer sits waiting on “seen”.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Works with your existing channels today</strong><p>Start with WhatsApp4U alone using QR codes, shop cards, or your current website buttons — and add Website4U, SEO4U, SMO4U, or Marketing4U later if needed.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Get Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 02: End-to-End Flowchart (#connected)
     ========================================================================== -->
<section class="w4u-section w4u-flow-section" id="connected" aria-labelledby="connected-title" data-fc-default="&lt;strong&gt;Step-by-step WhatsApp4U journey:&lt;/strong&gt; Hover or tap any stage above to see how we connect your official business number, write polite approved templates, and train your team.">
  <div class="w4u-flow-ambient w4u-flow-ambient--tl" aria-hidden="true"></div>
  <div class="w4u-flow-ambient w4u-flow-ambient--br" aria-hidden="true"></div>
  <div class="container">
    <header class="w4u-flow-head reveal">
      <span class="eyebrow eyebrow--center">02 · HOW WE SET UP WHATSAPP4U</span>
      <h2 class="section-title" id="connected-title">From personal-phone juggling to <span class="text-gradient">an official, calm team workspace.</span></h2>
      <p class="section-copy">We handle the official Meta setup, consent-friendly message templates, and team permissions step by step so your staff feel comfortable from day one.</p>
    </header>

    <div class="w4u-fc-canvas reveal" style="--delay:80ms">
      <div class="w4u-fc-desktop">
        <svg viewBox="0 0 1360 420" role="img" aria-label="Step-by-step WhatsApp4U process: 01 Business Discovery leads to 02 WhatsApp Setup, then 03 Consent & Templates, then 04 Workflow Automation, then 05A Team Onboarding and 05B Performance Monitoring">
          <defs>
            <linearGradient id="waFcGrad" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#25D366"/>
              <stop offset="100%" stop-color="#128C7E"/>
            </linearGradient>
            <linearGradient id="waFcDiamondGrad" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#25D366"/>
              <stop offset="100%" stop-color="#0B6E5F"/>
            </linearGradient>
            <filter id="w4uFcOrbGlow" x="-200%" y="-200%" width="500%" height="500%">
              <feGaussianBlur stdDeviation="3.5" result="blur"/>
              <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
            </filter>
            <filter id="w4uFcHaloBlur" x="-25%" y="-25%" width="150%" height="150%"><feGaussianBlur stdDeviation="12"/></filter>
          </defs>

          <g class="w4u-fc-connectors" aria-hidden="true">
            <!-- Arrow: Setup -->
            <g class="w4u-fc-edge" data-fc-edge="0">
              <rect class="w4u-fc-edge-pill" x="225" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="253" y="191.5" text-anchor="middle">Setup</text>
              <path class="w4u-fc-wire-base" d="M 222 210 H 274"/>
              <path id="w4u-fc-wire-1" class="w4u-fc-wire-glow" d="M 222 210 H 274" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="272,204.5 283,210 272,215.5"/>
            </g>

            <!-- Arrow: Configure -->
            <g class="w4u-fc-edge" data-fc-edge="1">
              <rect class="w4u-fc-edge-pill" x="493" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="521" y="191.5" text-anchor="middle">Configure</text>
              <path class="w4u-fc-wire-base" d="M 490 210 H 542"/>
              <path id="w4u-fc-wire-2" class="w4u-fc-wire-glow" d="M 490 210 H 542" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="540,204.5 551,210 540,215.5"/>
            </g>

            <!-- Arrow: Automate -->
            <g class="w4u-fc-edge" data-fc-edge="2">
              <rect class="w4u-fc-edge-pill" x="761" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="789" y="191.5" text-anchor="middle">Automate</text>
              <path class="w4u-fc-wire-base" d="M 758 210 H 810"/>
              <path id="w4u-fc-wire-3" class="w4u-fc-wire-glow" d="M 758 210 H 810" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="808,204.5 819,210 808,215.5"/>
            </g>

            <!-- Decision Diamond & Orthogonal Fork -->
            <g class="w4u-fc-edge" data-fc-edge="3">
              <path class="w4u-fc-wire-base" d="M 1026 210 H 1060 V 118 Q 1060 104 1074 104 H 1090"/>
              <path class="w4u-fc-wire-base" d="M 1026 210 H 1060 V 302 Q 1060 316 1074 316 H 1090"/>
              <path id="w4u-fc-wire-4a" class="w4u-fc-wire-glow" d="M 1026 210 H 1060 V 118 Q 1060 104 1074 104 H 1090" opacity="0"/>
              <path id="w4u-fc-wire-4b" class="w4u-fc-wire-glow" d="M 1026 210 H 1060 V 302 Q 1060 316 1074 316 H 1090" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="1088,98.5 1099,104 1088,109.5"/>
              <polygon class="w4u-fc-arrow" points="1088,310.5 1099,316 1088,321.5"/>
            </g>

            <g id="w4uFcPacketA" class="w4u-fc-packet-group" opacity="0" transform="translate(222,210)">
              <circle r="9" fill="#128C7E" opacity=".24"/>
              <circle class="w4u-fc-packet" r="4.2"/>
            </g>
            <g id="w4uFcPacketB" class="w4u-fc-packet-group" opacity="0" transform="translate(1026,210)">
              <circle r="9" fill="#128C7E" opacity=".24"/>
              <circle class="w4u-fc-packet" r="4.2"/>
            </g>

            <g class="w4u-fc-diamond">
              <rect x="1044" y="194" width="32" height="32" rx="7" transform="rotate(45 1060 210)" fill="url(#waFcDiamondGrad)"/>
              <use href="#i-bolt" x="1051" y="201" width="18" height="18" class="w4u-fc-diamond-ico"/>
            </g>
          </g>

          <!-- STAGE 01: DISCOVERY -->
          <g class="w4u-fc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · Business Discovery:&lt;/strong&gt; Understand customer communication, team structure, and sales requirements." tabindex="0">
            <rect class="w4u-fc-halo" x="14" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="16" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="34" y="122">Step 01</text>
            <rect x="34" y="150" width="46" height="46" rx="14" fill="#E7F7EF"/>
            <use href="#i-search" x="45" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="34" y="222">Discovery</text>
            <text class="w4u-fc-desc" x="34" y="240">Understand customer</text>
            <text class="w4u-fc-desc" x="34" y="254">communication,</text>
            <text class="w4u-fc-desc" x="34" y="268">team structure, and</text>
            <text class="w4u-fc-desc" x="34" y="282">sales requirements.</text>
            
            <circle class="w4u-fc-port" cx="222" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 02: SETUP -->
          <g class="w4u-fc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · WhatsApp Setup:&lt;/strong&gt; Configure the required WhatsApp Business Platform connection." tabindex="0">
            <rect class="w4u-fc-halo" x="282" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="284" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="302" y="122">Step 02</text>
            <rect x="302" y="150" width="46" height="46" rx="14" fill="#E6F6FA"/>
            <use href="#i-whatsapp" x="313" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--cyan"/>
            <text class="w4u-fc-title" x="302" y="222">Setup</text>
            <text class="w4u-fc-desc" x="302" y="240">Configure the required</text>
            <text class="w4u-fc-desc" x="302" y="254">WhatsApp Business</text>
            <text class="w4u-fc-desc" x="302" y="268">Platform connection.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="284" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="490" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 03: CONFIGURE -->
          <g class="w4u-fc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · Consent &amp;amp; Templates:&lt;/strong&gt; Record opt-in and set up approved message templates." tabindex="0">
            <rect class="w4u-fc-halo" x="550" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="552" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="570" y="122">Step 03</text>
            <rect x="570" y="150" width="46" height="46" rx="14" fill="#E7F7EF"/>
            <use href="#i-layers" x="581" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="570" y="222">Configure</text>
            <text class="w4u-fc-desc" x="570" y="240">Organize customer</text>
            <text class="w4u-fc-desc" x="570" y="254">contacts, sales pipelines,</text>
            <text class="w4u-fc-desc" x="570" y="268">and team permissions.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="552" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="758" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 04: AUTOMATE -->
          <g class="w4u-fc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · Workflow Automation:&lt;/strong&gt; Configure supported message templates and customer communication workflows." tabindex="0">
            <rect class="w4u-fc-halo" x="818" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="820" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="838" y="122">Step 04</text>
            <rect x="838" y="150" width="46" height="46" rx="14" fill="#E6F6FA"/>
            <use href="#i-bolt" x="849" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--deep"/>
            <text class="w4u-fc-title" x="838" y="222">Automate</text>
            <text class="w4u-fc-desc" x="838" y="240">Configure supported message</text>
            <text class="w4u-fc-desc" x="838" y="254">templates and customer</text>
            <text class="w4u-fc-desc" x="838" y="268">communication workflows.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="820" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="1026" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 05A (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Team Onboarding:&lt;/strong&gt; Set up agent assignments and shared inbox collaboration." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="36" width="256" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="38" width="248" height="132" rx="20"/>
            <text class="w4u-fc-stepnum" x="1118" y="66">Step 05A</text>
            <rect x="1118" y="86" width="42" height="42" rx="13" fill="#E7F7EF"/>
            <use href="#i-users" x="1128" y="96" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--green"/>
            <text class="w4u-fc-title" x="1172" y="100">Onboard</text>
            <text class="w4u-fc-desc" x="1172" y="118">Set up agent assignments and</text>
            <text class="w4u-fc-desc" x="1172" y="131">shared inbox collaboration.</text>
            
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="104" r="3.4"/>
          </g>

          <!-- STAGE 05B (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · Performance Monitoring:&lt;/strong&gt; Review conversations, campaign activities, and sales pipeline performance." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="248" width="256" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="250" width="248" height="132" rx="20"/>
            <text class="w4u-fc-stepnum" x="1118" y="278">Step 05B</text>
            <rect x="1118" y="298" width="42" height="42" rx="13" fill="#E8F3FF"/>
            <use href="#i-chart" x="1128" y="308" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="1172" y="312">Monitor</text>
            <text class="w4u-fc-desc" x="1172" y="330">Review conversations,</text>
            <text class="w4u-fc-desc" x="1172" y="343">campaign activities, and</text>
            <text class="w4u-fc-desc" x="1172" y="356">sales pipeline performance.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="316" r="3.4"/>
          </g>
        </svg>
      </div>

      <!-- Tablet & Mobile Vertical Flowchart -->
      <div class="w4u-fc-mobile" aria-label="Step-by-step WhatsApp4U Business Platform setup process">
        <div class="w4u-mfc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · Business Discovery:&lt;/strong&gt; Understand customer communication, team structure, and sales requirements.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-search"/></svg></span>
            <div><strong>Discovery</strong><small>Understand customer communication, team structure, and sales requirements.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Setup</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · WhatsApp Setup:&lt;/strong&gt; Configure the required WhatsApp Business Platform connection.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--cyan"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
            <div><strong>Setup</strong><small>Configure the required WhatsApp Business Platform connection.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Configure</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · Consent &amp;amp; Templates:&lt;/strong&gt; Record opt-in and set up approved message templates.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
            <div><strong>Configure</strong><small>Organize customer contacts, sales pipelines, and team permissions.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Automate</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · Workflow Automation:&lt;/strong&gt; Configure supported message templates and customer communication workflows.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--deep"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
            <div><strong>Automate</strong><small>Configure supported message templates and customer communication workflows.</small></div>
          </div>
        </div>

        <div class="w4u-mfc-fork" aria-hidden="true">
          <span class="w4u-mfc-stem"></span>
          <div class="w4u-mfc-hub">
            <span class="w4u-mfc-diamond"><svg><use href="#i-bolt"/></svg></span>
            <span class="w4u-mfc-label">Final stages</span>
          </div>
          <svg class="w4u-mfc-strands" viewBox="0 0 360 58" fill="none">
            <defs>
              <linearGradient id="waMfcStrandL" x1="180" y1="0" x2="87" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#25D366"/><stop offset="100%" stop-color="#128C7E"/>
              </linearGradient>
              <linearGradient id="waMfcStrandR" x1="180" y1="0" x2="273" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#25D366"/><stop offset="100%" stop-color="#0B6E5F"/>
              </linearGradient>
            </defs>
            <path d="M 180 0 V 14 Q 180 26 168 26 H 99 Q 87 26 87 38 V 49" stroke="url(#waMfcStrandL)" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M 180 0 V 14 Q 180 26 192 26 H 261 Q 273 26 273 38 V 49" stroke="url(#waMfcStrandR)" stroke-width="2.4" stroke-linecap="round"/>
            <circle cx="180" cy="14" r="3.2" fill="#25D366"/>
            <polygon points="81.5,47 87,56 92.5,47" fill="#128C7E"/>
            <polygon points="267.5,47 273,56 278.5,47" fill="#0B6E5F"/>
            <circle r="3.8" fill="#128C7E"><animateMotion dur="2.3s" repeatCount="indefinite" path="M 180 0 V 14 Q 180 26 168 26 H 99 Q 87 26 87 38 V 49"/></circle>
            <circle r="3.8" fill="#0B6E5F"><animateMotion dur="2.3s" repeatCount="indefinite" path="M 180 0 V 14 Q 180 26 192 26 H 261 Q 273 26 273 38 V 49"/></circle>
          </svg>
        </div>

        <div class="w4u-mfc-branches">
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--green" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Team Onboarding:&lt;/strong&gt; Set up agent assignments and shared inbox collaboration.">
            <span class="w4u-mfc-port w4u-mfc-port--green" aria-hidden="true"></span>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--green"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
              <div><strong>Onboard</strong><small>Set up agent assignments and shared inbox collaboration.</small></div>
            </div>
          </div>
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--blue" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · Performance Monitoring:&lt;/strong&gt; Review conversations, campaign activities, and sales pipeline performance.">
            <span class="w4u-mfc-port w4u-mfc-port--blue" aria-hidden="true"></span>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
              <div><strong>Monitor</strong><small>Review conversations, campaign activities, and sales pipeline performance.</small></div>
            </div>
          </div>
        </div>
      </div>

      <div class="w4u-fc-statusbar" aria-live="polite">
        <span class="w4u-fc-live-dot" aria-hidden="true"></span>
        <p data-fc-caption><strong>Step-by-step WhatsApp4U journey:</strong> Hover or tap any stage above to see how we connect your official business number, write polite approved templates, and train your team.</p>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 03: ADVANCED WHATSAPP BUSINESS AUTOMATION — Reverse Split Showcase (#split-scale)
     ========================================================================== -->
<section class="w4u-section w4u-split w4u-split--reverse" id="split-scale" aria-labelledby="split-scale-title">
  <div class="container w4u-split-grid">
    <div class="w4u-split-copy reveal">
      <span class="eyebrow">03 · HELPFUL AUTOMATION, HUMAN CARE</span>
      <h2 class="section-title" id="split-scale-title">Instant first replies, followed by <span class="text-gradient">real human conversations.</span></h2>
      <p class="section-copy">Customers dislike robotic loops that trap them when they have a genuine question. We set up gentle automation only where it genuinely helps — greeting evening enquiries, sharing brochures or timings, and sending approved order or appointment alerts — before handing real discussions straight to your team.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Updates customers actually see</strong><p>Send official, Meta-approved order confirmations, visit reminders, and service updates only to people who opted in — keeping your business number safe.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Ready for the 5-in-1 ecosystem</strong><p>Start with WhatsApp4U alone today, and connect Website4U enquiry forms, SEO4U search traffic, SMO4U bio links, or Marketing4U email reminders whenever you want one seamless flow.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
    </div>

    <figure class="w4u-split-figure reveal" style="--delay:80ms" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--right w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp4u-scale.jpg' ) ); ?>" width="960" height="720" alt="Operations manager checking organised customer enquiry alerts on tablet and desktop." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-split-badge--left w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Official &amp; Consent-First</strong><small>Approved Templates · Team Hand-Off</small></div>
      </figcaption>
    </figure>
  </div>
</section>

<!-- ==========================================================================
     SECTION 04: System Bento Matrix — 5-Card Bento Grid #1 (#stack-bento)
     ========================================================================== -->
<section class="w4u-section w4u-bento" id="stack-bento" aria-labelledby="bento-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">04 · WHAT WHATSAPP4U INCLUDES</span>
        <h2 class="section-title" id="bento-title">Simple building blocks. <span class="text-gradient">One dependable customer desk.</span></h2>
      </div>
      <p class="section-copy">Every WhatsApp4U setup is shaped by <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'about' ) ); ?>">our Build4U team</a> around how your staff actually talks to customers — never bloated with complicated bots nobody uses.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-card--hero w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <span class="w4u-bento-kicker">01 · Official Business Setup</span><span class="w4u-bento-pill">WhatsApp4U</span>
          </div>
          <h3>Official WhatsApp Business Platform</h3>
          <p>Configured cleanly in your own company name using Meta’s official platform — protecting your business number from sudden bans caused by unofficial tools.</p>
          <div class="w4u-bento-vitals" aria-hidden="true"><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Shared Team Inbox</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:96%"></b></i><small>Multiple staff on one business number.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Organised Customer Notes</span><strong>✓</strong></div><i class="w4u-bvital-bar w4u-bvital-bar--cyan"><b style="--bw:95%"></b></i><small>Full history stays with your business.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Approved Notifications</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:100%"></b></i><small>Consent-based updates &amp; reminders.</small></div></div><div class="w4u-bento-tags"><span>Works Standalone</span><span>Connects With 5-in-1</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-message"/></svg></span>
            <span class="w4u-bento-kicker">02 · Easy Entry Points</span>
          </div>
          <h3>QR codes, website &amp; social links</h3>
          <p>Let customers start a chat from your packaging, store counter, social bio, or website with a helpful pre-filled message so your team sees what they need instantly.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Context From Tap One</span><strong>✓ Included</strong></div><div><span>Know whether a buyer came from your website, Google Maps, or an Instagram post.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-bell"/></svg></span>
            <span class="w4u-bento-kicker">03 · Polite Alerts</span>
          </div>
          <h3>Approved customer updates</h3>
          <p>Keep buyers reassured with timely order status, appointment reminders, or renewal messages sent through official templates.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Opt-In Only</span><strong>✓ Included</strong></div><div><span>Sent respectfully to customers who asked to receive updates from you.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
            <span class="w4u-bento-kicker">04 · Quick Replies</span>
          </div>
          <h3>After-hours &amp; FAQ welcome</h3>
          <p>Never lose an evening or Sunday enquiry — collect basic details politely in seconds so your team follows up with context first thing next morning.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Zero Cold Silence</span><strong>✓ Included</strong></div><div><span>Friendly saved answers for timings, brochures, location, and quote details.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">05 · 5-in-1 Ecosystem Path</span>
          </div>
          <h3>One hub, connected when needed</h3>
          <p>Run WhatsApp4U smoothly on its own today, and connect other Build4U solutions whenever your business expands.</p>
          <div class="w4u-bento-payload" aria-hidden="true"><code>Standalone: WhatsApp4U team desk</code><code>Add site: + Website4U forms</code><code>Add traffic: + SEO4U &amp; SMO4U</code><code>Add nurture: + Marketing4U email</code></div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 05: Case Studies & Deployments — 10-Card Infinite 3D Cover Flow (#case-studies)
     ========================================================================== --><section class="w4u-section w4u-cases" id="case-studies" aria-labelledby="cases-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">05 · REAL PROBLEMS &amp; PRACTICAL SOLUTIONS</span>
        <h2 class="section-title" id="cases-title">How SMEs, startups &amp; industries <span class="text-gradient">use WhatsApp4U.</span></h2>
      </div>
      <p class="section-copy">See how everyday businesses replace scattered personal phones with calm, organised customer conversations — across SMEs, startups, clinics, education, manufacturing, and retail.</p>
    </header>

    <div class="w4u-cases-grid reveal" style="--delay:80ms" data-coverflow="cases">
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">01 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp4u-case-1.svg' ) ); ?>" width="800" height="500" alt="Growing SME shared WhatsApp sales inbox problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">SME · SHARED SALES INBOX</span>
          <h3>SME moving enquiries off three personal phones</h3>
          <p>A growing regional SME took enquiries across three staff mobiles, leaving the owner blind to which buyers received quotes and who was still waiting.</p>
          <div class="w4u-case-tags"><span>Growing SME</span><span>Shared inbox</span><span>Clear ownership</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Whenever a salesperson stepped out or left the company, years of customer chats and price discussions vanished with their personal SIM.<br><strong>Solution:</strong> One official WhatsApp4U business number shared across the sales desk with clear chat assignment (“New”, “Quote Sent”, “Closed”) and full visibility for the owner.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">02 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp4u-case-2.svg' ) ); ?>" width="800" height="500" alt="Startup after-hours instant WhatsApp onboarding problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">STARTUP · AFTER-HOURS CAPTURE</span>
          <h3>Early startup replying warmly after office hours</h3>
          <p>A lean 5-person startup received half its product questions after 8 PM, and by morning many curious visitors had already moved on.</p>
          <div class="w4u-case-tags"><span>Startup</span><span>Instant welcome</span><span>Zero missed leads</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Founders could not stay glued to chat all night, yet leaving warm enquiries unanswered until noon cost them early customers.<br><strong>Solution:</strong> A polite 10-second automated greeting that shares a quick overview, asks two simple questions, and lines up each warm lead neatly for the morning team.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">03 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp4u-case-3.svg' ) ); ?>" width="800" height="500" alt="MSME distributor order updates on WhatsApp problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">MSME · DEALER &amp; STOCK DESK</span>
          <h3>MSME organising repeat dealer orders cleanly</h3>
          <p>A wholesale MSME handled dozens of daily stock and dispatch calls from shopkeepers who simply wanted quick confirmations on WhatsApp.</p>
          <div class="w4u-case-tags"><span>MSME wholesale</span><span>Quick replies</span><span>Dispatch alerts</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Staff repeated the same stock and LR-number updates over phone calls all day, slowing down warehouse packing.<br><strong>Solution:</strong> Saved quick-reply price sheets and approved dispatch-status templates sent directly to opted-in dealers — started with WhatsApp4U alone before adding a website later.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">04 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp4u-case-4.svg' ) ); ?>" width="800" height="500" alt="Healthcare clinic appointment reminders on WhatsApp problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">HEALTHCARE &amp; CLINICS</span>
          <h3>Clinic appointment confirmations &amp; report alerts</h3>
          <p>A diagnostic clinic cut missed appointments and phone congestion by sending polite visit reminders and report-ready notices on WhatsApp.</p>
          <div class="w4u-case-tags"><span>Healthcare</span><span>Visit reminders</span><span>Patient care</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Patients forgot fasting instructions or missed evening slots, while receptionists answered endless “Is my report ready?” calls.<br><strong>Solution:</strong> Approved appointment reminder and report-ready templates sent automatically to consented patients, freeing the front desk for in-person care.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">05 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp4u-case-5.svg' ) ); ?>" width="800" height="500" alt="Education coaching institute counselling desk on WhatsApp visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">EDUCATION &amp; COACHING</span>
          <h3>Admissions team answering batch queries calmly</h3>
          <p>A coaching institute handled hundreds of parent enquiries during admission weeks by sharing brochures instantly and routing questions to counsellors.</p>
          <div class="w4u-case-tags"><span>Education</span><span>Counsellor routing</span><span>Brochure share</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Five counsellors gave inconsistent fee details over personal phones, and parents waiting for a syllabus PDF often enrolled elsewhere.<br><strong>Solution:</strong> Instant brochure sharing through quick replies, followed by clean counsellor assignment inside one shared WhatsApp4U workspace.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">06 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp4u-case-6.svg' ) ); ?>" width="800" height="500" alt="Manufacturing B2B catalogue and enquiry routing on WhatsApp visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">MANUFACTURING &amp; INDUSTRIAL</span>
          <h3>Website &amp; trade-fair leads routed to engineers</h3>
          <p>An industrial equipment maker connected QR codes on exhibition stalls and product pages straight to regional technical sales reps.</p>
          <div class="w4u-case-tags"><span>Manufacturing</span><span>QR entry</span><span>Territory routing</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Visiting cards collected at trade shows sat on desks for a week before anyone followed up, cooling off genuine factory enquiries.<br><strong>Solution:</strong> One QR scan starts an official WhatsApp chat, delivers the product sheet right away, and assigns the buyer to the right territory engineer.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">07 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp4u-case-7.svg' ) ); ?>" width="800" height="500" alt="Retail and D2C store order updates on WhatsApp problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">RETAIL &amp; D2C E-COMMERCE</span>
          <h3>Order &amp; delivery updates shoppers actually read</h3>
          <p>A D2C brand replaced ignored shipping emails with helpful WhatsApp delivery notices and simple size-exchange support.</p>
          <div class="w4u-case-tags"><span>Retail &amp; D2C</span><span>Order updates</span><span>Quick support</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Shoppers rarely checked promotional email folders for tracking links, leading to anxious support messages and failed COD deliveries.<br><strong>Solution:</strong> Opt-in order confirmed, shipped, and out-for-delivery templates paired with a smooth human support hand-off for exchanges.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">08 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp4u-case-8.svg' ) ); ?>" width="800" height="500" alt="Real estate and local service visit scheduling on WhatsApp visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">REAL ESTATE &amp; LOCAL SERVICES</span>
          <h3>Site-visit booking &amp; seasonal reminders</h3>
          <p>A home-interior and property team organised customer floor-plan requests, site-visit slots, and consented project updates in one place.</p>
          <div class="w4u-case-tags"><span>Real estate</span><span>Visit booking</span><span>Opt-in updates</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Leads from social posts and property portals arrived all day, yet advisors forgot to confirm weekend site visits.<br><strong>Solution:</strong> Guided WhatsApp replies capture preferred timing and budget politely, assign an advisor, and send a gentle reminder the morning of the visit.</p>
          </div>
        </div>
      </article>
    </div>

    <div class="w4u-cf-bar" data-cf-bar="cases" aria-label="Case studies slider controls">
      <div class="w4u-cf-controls">
        <button class="w4u-cf-nav" type="button" data-cf-prev aria-label="Previous case study"><svg aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
        <span class="w4u-cf-count" data-cf-count>01 / 08</span>
        <div class="w4u-cf-dots" data-cf-dots></div>
        <button class="w4u-cf-nav w4u-cf-nav--next" type="button" data-cf-next aria-label="Next case study"><svg aria-hidden="true"><use href="#i-arrow-right"/></svg></button>
      </div>
      <span class="w4u-cf-swipe" aria-hidden="true"><i></i>Drag, swipe or click any side card to browse all 8 case studies</span>
    </div>

    <div class="w4u-cases-footer reveal" style="--delay:120ms">
      <a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
      <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20see%20verified%20WhatsApp4U%20results." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
    </div>
  </div>
</section><!-- ==========================================================================
     SECTION 06: Craft & Standards (#device-lab)
     ========================================================================== -->
<section class="w4u-section w4u-standards" id="device-lab" aria-labelledby="standards-title">
  <div class="container">
    <header class="w4u-head w4u-head--dark reveal">
      <div>
        <span class="eyebrow eyebrow--light">06 · SAFETY &amp; RESPECT STANDARDS</span>
        <h2 class="section-title section-title--light" id="standards-title">Official setup. <span class="w4u-cyan-grad">Respectful messaging.</span></h2>
      </div>
      <p class="section-copy">Your business phone number carries years of customer trust. We protect it by using only Meta’s official platform, clear customer consent, and polite human hand-off.</p>
    </header>

    <div class="w4u-standards-grid reveal" style="--delay:80ms">
      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">01 · OFFICIAL PLATFORM</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Official Meta Business API</h3>
        <p class="w4u-std-summary">Safe, approved setup that never relies on risky browser plug-ins or unofficial bulk senders.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Configured on Meta’s official WhatsApp Business Platform</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Clean template approval for every proactive notification</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Business account and phone number stay in your name</li></ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">02 · CONSENT FIRST</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Polite, Opt-In Communication</h3>
        <p class="w4u-std-summary">We only message people who asked to hear from you, keeping block rates near zero.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Clear opt-in recorded before sending updates</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Zero scraped phone lists or unsolicited spam blasts</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>One-tap opt-out respected immediately</li></ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">03 · HUMAN CARE</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Smooth Human Hand-Off</h3>
        <p class="w4u-std-summary">Quick automation greets the buyer; your real team steps in for every meaningful conversation.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Polite instant acknowledgement on every new chat</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Smart assignment to the right team member</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Complete conversation history visible to whoever replies</li></ul>
      </article>

    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 07: Architecture & Handover Bento — Bento Grid #2 with Live SVG Blueprint (#handover-bento)
     ========================================================================== -->
<section class="w4u-section w4u-hbento" id="handover-bento" aria-labelledby="hbento-title">
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">07 · OWNERSHIP &amp; TEAM CLARITY</span>
        <h2 class="section-title" id="hbento-title">Your number, your team, <span class="text-gradient">complete control.</span></h2>
      </div>
      <p class="section-copy">Customers get faster, kinder replies while owners keep clear visibility across every enquiry — with zero vendor lock-in.</p>
    </header>

    <div class="w4u-bento-grid w4u-hbento-grid reveal" style="--delay:80ms" data-spot-group>
      <!-- Row 1, Left: Info Card -->
      <article class="w4u-bento-card w4u-hbento-info w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-shield"/></svg></span>
            <span class="w4u-bento-kicker">01 · Complete Ownership</span>
          </div>
          <h3>Your verified account stays in your own name.</h3>
          <p>Your Meta Business account, business phone number, approved message library, and customer contact records remain 100% owned and controlled by you.</p>
          <div class="w4u-hbento-metrics" aria-hidden="true">
            <div><strong>100%</strong><span>In your own name</span></div><div><strong>Official</strong><span>Meta Platform</span></div><div><strong>Zero</strong><span>Vendor lock-in</span></div>
          </div>
          <ul class="w4u-hbento-checks">
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Business number &amp; Meta Business account owned by you</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Simple staff roles you can add or remove anytime</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Works standalone without changing your website first</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Connects smoothly with Website4U, SEO4U, SMO4U &amp; Marketing4U</li>
          </ul>
        </div>
      </article>

      <!-- Row 1, Right: Bespoke Architectural Graphic Illustration Card -->
      <article class="w4u-bento-card w4u-hbento-graphic w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner w4u-hbento-graphic-inner">
          <div class="w4u-hbento-ghead">
            <span class="w4u-hbento-gbadge"><i></i>Live Architecture Blueprint</span>
            <span class="w4u-hbento-gmeta">Official Meta API → WhatsApp4U → Your Team</span>
          </div>
          <div class="w4u-hbento-art">
            <svg viewBox="-12 -6 692 348" role="img" aria-label="WhatsApp4U architecture showing a mobile WhatsApp chat with verified tick and quick-reply pills connected through the WhatsApp4U Routing Core to the Meta Template Engine, Multi-Agent Sales Desk and Team Routing">
              <defs>
                <linearGradient id="waHbCore" x1="278" y1="110" x2="394" y2="226" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#10B981"/><stop offset="100%" stop-color="#0B6E5F"/>
                </linearGradient>
                <linearGradient id="waHbWireIn" x1="206" y1="168" x2="278" y2="168" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#34D399" stop-opacity=".55"/><stop offset="100%" stop-color="#25D366"/>
                </linearGradient>
                <linearGradient id="waHbWireOut" x1="394" y1="168" x2="448" y2="168" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#25D366"/><stop offset="100%" stop-color="#4ADE80"/>
                </linearGradient>
                <radialGradient id="waHbHalo" cx="336" cy="168" r="112" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#25D366" stop-opacity=".32"/><stop offset="100%" stop-color="#25D366" stop-opacity="0"/>
                </radialGradient>
              </defs>

              <g opacity=".08" stroke="#7DD3FC" stroke-width="1">
                <path d="M22 84H640M22 168H640M22 252H640"/>
                <path d="M206 28V308M336 28V308M448 28V308"/>
              </g>
              <circle cx="336" cy="168" r="110" fill="url(#waHbHalo)"/>

              <g fill="none" stroke-linecap="round">
                <path d="M 206 168 H 278" stroke="#183B63" stroke-width="4"/>
                <path id="waHbWireIn-path" d="M 206 168 H 278" stroke="url(#waHbWireIn)" stroke-width="2.4"/>
                <path d="M 394 150 C 426 150, 428 75, 448 75" stroke="#183B63" stroke-width="4"/>
                <path id="waHbWireOut-top" d="M 394 150 C 426 150, 428 75, 448 75" stroke="url(#waHbWireOut)" stroke-width="2.3"/>
                <path d="M 394 168 H 448" stroke="#183B63" stroke-width="4"/>
                <path id="waHbWireOut-mid" d="M 394 168 H 448" stroke="url(#waHbWireOut)" stroke-width="2.4"/>
                <path d="M 394 186 C 426 186, 428 261, 448 261" stroke="#183B63" stroke-width="4"/>
                <path id="waHbWireOut-bot" d="M 394 186 C 426 186, 428 261, 448 261" stroke="url(#waHbWireOut)" stroke-width="2.3"/>
              </g>

              <circle r="4.2" fill="#34D399"><animateMotion dur="1.9s" repeatCount="indefinite" path="M 206 168 H 278"/></circle>
              <circle r="4" fill="#34D399"><animateMotion dur="2.2s" begin="0.15s" repeatCount="indefinite" path="M 394 150 C 426 150, 428 75, 448 75"/></circle>
              <circle r="4" fill="#4ADE80"><animateMotion dur="2.0s" begin="0.55s" repeatCount="indefinite" path="M 394 168 H 448"/></circle>
              <circle r="4" fill="#4ADE80"><animateMotion dur="2.3s" begin="0.95s" repeatCount="indefinite" path="M 394 186 C 426 186, 428 261, 448 261"/></circle>

              <!-- Left Zone: Mobile WhatsApp Chat UI (verified tick + quick replies) -->
              <g>
                <rect x="22" y="46" width="184" height="244" rx="20" fill="#0E2A26"/>
                <rect x="22" y="46" width="184" height="32" rx="20" fill="#128C7E"/>
                <rect x="22" y="62" width="184" height="16" fill="#128C7E"/>
                <circle cx="40" cy="62" r="9" fill="#FFFFFF" opacity=".22"/>
                <rect x="55" y="56" width="74" height="12" rx="6" fill="#FFFFFF" opacity=".9"/>
                <circle cx="190" cy="62" r="8" fill="#25D366"/>
                <path d="m186 62l3 3 6-6" stroke="#FFFFFF" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="36" y="94" width="104" height="34" rx="11" fill="#FFFFFF" opacity=".12"/>
                <rect x="46" y="103" width="84" height="7" rx="3.5" fill="#7FB8AE"/>
                <rect x="46" y="115" width="62" height="7" rx="3.5" fill="#4E7A72"/>
                <rect x="88" y="142" width="104" height="40" rx="11" fill="#25D366"/>
                <rect x="98" y="152" width="84" height="7" rx="3.5" fill="#D9FBE8"/>
                <rect x="98" y="165" width="58" height="7" rx="3.5" fill="#B9F0D2"/>
                <rect x="36" y="196" width="88" height="24" rx="12" fill="none" stroke="#25D366" stroke-width="1.6"/>
                <text x="80" y="211" text-anchor="middle" fill="#4ADE80" font-family="Inter,sans-serif" font-size="9" font-weight="700">Book a visit</text>
                <rect x="132" y="196" width="60" height="24" rx="12" fill="none" stroke="#25D366" stroke-width="1.6"/>
                <text x="162" y="211" text-anchor="middle" fill="#4ADE80" font-family="Inter,sans-serif" font-size="9" font-weight="700">Catalogue</text>
                <rect x="36" y="234" width="170" height="32" rx="9" fill="#128C7E"/>
                <text x="121" y="253.5" text-anchor="middle" fill="#FFFFFF" font-family="Inter,sans-serif" font-size="9.2" font-weight="700">Send brochure →</text>
                <circle cx="206" cy="168" r="5" fill="#0B1F3A"/>
                <circle cx="206" cy="168" r="3.2" fill="#25D366"/>
              </g>

              <!-- Center Zone: Routing / Entity Core Hub -->
              <g>
                <rect x="270" y="102" width="132" height="132" rx="30" fill="#25D366" fill-opacity=".09"/>
                <rect x="278" y="110" width="116" height="116" rx="26" fill="url(#waHbCore)"/>
                <rect x="317" y="125" width="38" height="38" rx="12" fill="rgba(255,255,255,.2)"/>
                <use href="#i-whatsapp" x="326" y="134" width="20" height="20" color="#FFFFFF"/>
                <text x="336" y="185" text-anchor="middle" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="13" font-weight="700">Routing Core</text>
                <text x="336" y="203" text-anchor="middle" fill="#D4F1FF" font-family="Inter,sans-serif" font-size="10" font-weight="600">WhatsApp4U · Official API</text>
                <circle cx="278" cy="168" r="4.8" fill="#08243E"/><circle cx="278" cy="168" r="3" fill="#25D366"/>
                <circle cx="394" cy="150" r="3.2" fill="#25D366"/><circle cx="394" cy="168" r="3.4" fill="#4ADE80"/><circle cx="394" cy="186" r="3.2" fill="#4ADE80"/>
              </g>

              <!-- Node: Template Engine -->
              <g>
                <rect x="448" y="38" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="56" width="38" height="38" rx="12" fill="#0F3D2E"/>
                <use href="#i-message" x="473" y="66" width="18" height="18" color="#4ADE80"/>
                <text x="513" y="71" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Template Engine</text>
                <text x="513" y="89" fill="#86EFAC" font-family="Inter,sans-serif" font-size="10.5">Approved · Category-Safe</text>
                <circle cx="448" cy="75" r="4.8" fill="#0A1E3A"/>
                <circle cx="448" cy="75" r="3" fill="#25D366"/>
              </g>

              <!-- Node: Multi-Agent Desk -->
              <g>
                <rect x="448" y="131" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="149" width="38" height="38" rx="12" fill="#0F3D2E"/>
                <use href="#i-users" x="473" y="159" width="18" height="18" color="#4ADE80"/>
                <text x="513" y="164" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Multi-Agent Desk</text>
                <text x="513" y="182" fill="#86EFAC" font-family="Inter,sans-serif" font-size="10.5">SLA · Ownership · Roles</text>
                <circle cx="448" cy="168" r="4.8" fill="#0A1E3A"/>
                <circle cx="448" cy="168" r="3" fill="#25D366"/>
              </g>

              <!-- Node: Team Routing -->
              <g>
                <rect x="448" y="224" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="242" width="38" height="38" rx="12" fill="#0F3D2E"/>
                <use href="#i-chart" x="473" y="252" width="18" height="18" color="#4ADE80"/>
                <text x="513" y="257" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Smart Assignment</text>
                <text x="513" y="275" fill="#86EFAC" font-family="Inter,sans-serif" font-size="10.5">Source · Owner · Status</text>
                <circle cx="448" cy="261" r="4.8" fill="#0A1E3A"/>
                <circle cx="448" cy="261" r="3" fill="#25D366"/>
              </g>
            </svg>
          </div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-phone"/></svg></span>
            <span class="w4u-bento-kicker">02 · Number Guidance</span>
          </div>
          <h3>Smooth Number Setup</h3>
          <p>We check eligibility for your existing business number or guide a clean dedicated line before migrating anything.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Eligibility Check</span><i>→</i><b>Verified Setup</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <span class="w4u-bento-kicker">03 · Team Clarity</span>
          </div>
          <h3>Simple Team Permissions</h3>
          <p>Give sales, support, and branch teams clear ownership so every buyer gets a timely, polite reply.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Named Owners</span><i>→</i><b>Zero Missed Chats</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
            <span class="w4u-bento-kicker">04 · Training &amp; Handover</span>
          </div>
          <h3>Ready-to-Use Team Playbook</h3>
          <p>Receive your approved templates and a friendly training walkthrough so your staff feel confident from day one.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Approved Library</span><i>→</i><b>Team Walkthrough</b></div>
        </div>
      </article>

    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 08: Executive 5-Question FAQ & Final Launchpad CTA (#faq & #launch-cta)
     ========================================================================== -->
<section class="w4u-section w4u-pfaq" id="faq" aria-labelledby="faq-title">
  <div class="container w4u-pfaq-grid">
    <aside class="w4u-pfaq-aside reveal">
      <span class="eyebrow">08 · FREQUENTLY ASKED QUESTIONS</span>
      <h2 class="section-title" id="faq-title">Honest answers <span class="text-gradient">before you set up.</span></h2>
      <p class="section-copy">Clear answers to what SMEs, startups, clinics, and retailers ask us most before moving to the official WhatsApp Business Platform.</p>

      <div class="w4u-pfaq-concierge">
        <div class="w4u-pfaq-status"><i></i>WhatsApp4U guidance desk online</div>
        <strong>Can you start with WhatsApp4U even without a new website?</strong>
        <p>Yes. Many growing businesses start only with WhatsApp4U to stop losing customer chats right away — and connect <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-website4u' ) ); ?>">Website4U</a>, <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>">SEO4U</a>, <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-smo4u' ) ); ?>">SMO4U</a>, or <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>">Marketing4U</a> later whenever it makes sense.</p>
        <div class="w4u-pfaq-actions">
          <a class="btn btn-primary" href="#contact">Book Free Consultation<svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
          <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20WhatsApp4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
        </div>
      </div>
    </aside>

    <div class="w4u-pfaq-list reveal" style="--delay:80ms" data-faq-list>
      <article class="faq w4u-pfaq-item open">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="true" aria-controls="whatsapp-faq-answer-1">
            <span class="w4u-pfaq-num">01</span>
            <span class="w4u-pfaq-question">Can we use WhatsApp4U on its own without taking other Build4U services?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="whatsapp-faq-answer-1" aria-hidden="false">
          <div>
            <p>Yes, completely. You can start with WhatsApp4U alone to organise your customer chats, team replies, and approved order or visit reminders. Whenever you decide later to build or refresh a website, improve Google visibility, or add social and email follow-ups, the rest of our 5-in-1 ecosystem connects smoothly.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="whatsapp-faq-answer-2">
            <span class="w4u-pfaq-num">02</span>
            <span class="w4u-pfaq-question">How is the official WhatsApp Business Platform different from the free app on my phone?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="whatsapp-faq-answer-2" aria-hidden="true" inert>
          <div>
            <p>The free phone app works well for one person, but struggles once multiple staff members need to reply, track enquiries, or send approved order and appointment alerts. Meta’s official WhatsApp Business Platform lets your whole team share one business number with clear ownership, polite after-hours replies, and safe official messaging.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="whatsapp-faq-answer-3">
            <span class="w4u-pfaq-num">03</span>
            <span class="w4u-pfaq-question">Will our customers have to download any new app?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="whatsapp-faq-answer-3" aria-hidden="true" inert>
          <div>
            <p>Not at all. Your customers simply message you on the regular WhatsApp they already use every day — nothing changes on their phone except that your replies arrive faster and feel far more organised.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="whatsapp-faq-answer-4">
            <span class="w4u-pfaq-num">04</span>
            <span class="w4u-pfaq-question">Can we keep our existing phone number, and how do you prevent number bans?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="whatsapp-faq-answer-4" aria-hidden="true" inert>
          <div>
            <p>In most cases, yes — we check your number’s eligibility with Meta first and explain every step clearly before migrating. Because we only use official platform access, Meta-approved templates, and consent-based lists (never scraped contacts or browser bots), your business number stays protected.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="whatsapp-faq-answer-5">
            <span class="w4u-pfaq-num">05</span>
            <span class="w4u-pfaq-question">Is WhatsApp4U practical for a small 3-to-5 person SME or early startup?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="whatsapp-faq-answer-5" aria-hidden="true" inert>
          <div>
            <p>Yes — small teams often feel the relief fastest. Instead of forwarding screenshots between founders and staff, everyone sees the exact conversation in one calm inbox, and polite evening auto-replies make sure no lead slips away while you rest.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="whatsapp-faq-answer-6">
            <span class="w4u-pfaq-num">06</span>
            <span class="w4u-pfaq-question">Can WhatsApp4U connect to our current website, social profiles, or email later?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="whatsapp-faq-answer-6" aria-hidden="true" inert>
          <div>
            <p>Yes. We can add clean WhatsApp buttons to your existing website and social bios right away, and whenever you add Website4U, SEO4U, SMO4U, or Marketing4U, enquiries flow smoothly between channels.</p>
          </div>
        </div>
      </article>

    </div>
  </div>

  <!-- ========================================================================
       FINAL LAUNCHPAD CTA BANNER (#launch-cta)
       ======================================================================== -->
  <div class="container w4u-launchpad-wrap reveal" id="launch-cta" style="--delay:80ms">
    <div class="w4u-launchpad">
      <div class="w4u-launchpad-copy">
        <span class="eyebrow eyebrow--light">Ready when you are</span>
        <h2>Give your customers faster, warmer WhatsApp replies — without personal-phone chaos.</h2>
        <p>Start with WhatsApp4U on its own for an official shared team inbox and approved notifications, and connect the rest of Build4U’s 5-in-1 ecosystem whenever you are ready.</p>
      </div>
      <div class="w4u-launchpad-actions">
        <a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20WhatsApp4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
