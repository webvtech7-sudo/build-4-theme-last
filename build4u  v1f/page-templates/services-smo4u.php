<?php
/**
 * Template Name: Build4U Service: SMO4U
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
build4u_use_page( 'services-smo4u' );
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
     HERO BANNER: SMO4U Hero & Connected Social Growth Ecosystem (.tech-hero)
     ========================================================================== -->
<section class="tech-hero tech-hero--eco" aria-labelledby="tech-title">
  <div class="container tech-hero-inner">
    <div class="tech-hero-split">
      <div class="tech-hero-copy">
        <span class="eyebrow reveal">SMO4U &middot; PART OF THE 5-IN-1 ECOSYSTEM</span>
        <h1 class="tech-hero-sub reveal" id="tech-title" style="--delay:60ms">Build a Warm, Recognisable Brand Across Social Media.</h1>
        <p class="tech-hero-lede reveal" style="--delay:120ms">When potential customers hear your name, they often check your Instagram, LinkedIn, Facebook, or YouTube profile before reaching out. SMO4U turns irregular, last-minute posts into a calm, planned brand presence with clear profiles, thoughtful monthly calendars, and genuine community replies. Start with SMO4U on its own today — even if you already have your own website — and connect Website4U, WhatsApp4U, SEO4U, or Marketing4U whenever your business needs them.</p>
        <p class="tech-hero-lede tech-hero-lede--tagline reveal" style="--delay:150ms"><b>Start with what you need today. Add the rest whenever you grow.</b></p>

        <div class="tech-hero-actions reveal" style="--delay:180ms">
          <a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
          <a class="btn btn-outline-light" href="#connected">See Our Process <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
        </div>
      </div>

      <div class="tech-stage tech-stage--eco reveal" style="--delay:140ms" data-svc-eco="smo">
        <div class="eco-section" aria-label="SMO4U connected digital ecosystem">
          <div class="controls-bar" role="region" aria-label="Interactive SMO4U ecosystem controls">
            <span class="controls-hint">
              <span class="controls-hint-dot" aria-hidden="true"></span>
              Tap or click any connected solution to toggle on/off
            </span>
            <div class="preset-pills" role="group" aria-label="Quick ecosystem presets">
              <button type="button" class="preset-pill is-active" data-preset="all" aria-pressed="true">All Solutions</button>
              <button type="button" class="preset-pill" data-preset="core" aria-pressed="false">SMO4U Only</button>
              <button type="button" class="preset-pill" data-preset="website" aria-pressed="false">Social + Website</button>
              <button type="button" class="preset-pill" data-preset="funnel" aria-pressed="false">Social + WhatsApp</button>
            </div>
          </div>

          <div class="desktop-diagram-wrap">
            <svg class="ecosystem-svg" viewBox="20 34 1108 568" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Directed ecosystem diagram highlighting SMO4U as the core social discovery solution alongside SEO4U, sending visitors to Website4U, which connects with WhatsApp4U and Marketing4U">
              <defs>
                <filter id="smoEcoShadowSoft" x="-20%" y="-20%" width="140%" height="140%">
                  <feDropShadow dx="0" dy="8" stdDeviation="10" flood-color="#0b1626" flood-opacity="0.12" />
                </filter>
                <filter id="smoEcoCoreBadgeGlow" x="-35%" y="-45%" width="170%" height="190%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#007bff" flood-opacity="0.38" />
                </filter>
                <filter id="smoEcoHeroGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="16" flood-color="#007bff" flood-opacity="0.34" />
                </filter>
                <filter id="smoEcoWebGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="12" flood-color="#0077b6" flood-opacity="0.25" />
                </filter>
                <filter id="smoEcoNodeGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#0b1626" flood-opacity="0.14" />
                </filter>

                <linearGradient id="smoEcoGradCorePill" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0052cc" />
                  <stop offset="55%" stop-color="#007bff" />
                  <stop offset="100%" stop-color="#00b4ff" />
                </linearGradient>
                <linearGradient id="smoEcoGradHero" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0052cc" />
                  <stop offset="55%" stop-color="#007bff" />
                  <stop offset="100%" stop-color="#00b4ff" />
                </linearGradient>
                <linearGradient id="smoEcoGradWeb" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0b3fa0" />
                  <stop offset="55%" stop-color="#0077b6" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="smoEcoGradWebExisting" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#475569" />
                  <stop offset="100%" stop-color="#334155" />
                </linearGradient>
                <linearGradient id="smoEcoGradSeo" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0096c7" />
                  <stop offset="100%" stop-color="#155eea" />
                </linearGradient>
                <linearGradient id="smoEcoGradWa" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#25d366" />
                  <stop offset="100%" stop-color="#128c7e" />
                </linearGradient>
                <linearGradient id="smoEcoGradMkt" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#fb923c" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>

                <linearGradient id="smoEcoArrowCore" x1="386" y1="170" x2="508" y2="236" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#00b4ff" />
                  <stop offset="50%" stop-color="#007bff" />
                  <stop offset="100%" stop-color="#0052cc" />
                </linearGradient>
                <linearGradient id="smoEcoArrowSeo" x1="364" y1="466" x2="502" y2="368" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#38bdf8" />
                  <stop offset="100%" stop-color="#155eea" />
                </linearGradient>
                <linearGradient id="smoEcoArrowWaOut" x1="654" y1="248" x2="790" y2="162" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#0096c7" />
                  <stop offset="100%" stop-color="#128c7e" />
                </linearGradient>
                <linearGradient id="smoEcoArrowWaIn" x1="842" y1="234" x2="676" y2="282" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#25d366" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="smoEcoArrowMktIn" x1="842" y1="406" x2="676" y2="336" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#fdba74" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>
                <linearGradient id="smoEcoArrowMktOut" x1="652" y1="368" x2="790" y2="474" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#fb923c" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>

                <marker id="smoEcoHeadCore" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#0052cc" />
                </marker>
                <marker id="smoEcoHeadSeo" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#155eea" />
                </marker>
                <marker id="smoEcoHeadWaGreen" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#128c7e" />
                </marker>
                <marker id="smoEcoHeadWaTeal" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#0096c7" />
                </marker>
                <marker id="smoEcoHeadMkt" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#ea580c" />
                </marker>
                <marker id="smoEcoHeadGray" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="5" markerHeight="5" orient="auto">
                  <path d="M1,1 L9,5 L1,9 Z" fill="#94a3b8" />
                </marker>
              </defs>

              <!-- STAGE HEADERS -->
              <g class="svg-stage-headers" aria-hidden="true">
                <rect x="190" y="38" width="212" height="26" rx="13" fill="#e8f3ff" />
                <text x="296" y="56" text-anchor="middle" class="svg-zone-pill svg-zone-pill--smo">01 &middot; SOCIAL DISCOVERY</text>

                <rect x="478" y="38" width="204" height="26" rx="13" fill="#e0f2fe" />
                <text x="580" y="56" text-anchor="middle" class="svg-zone-pill svg-zone-pill--web">02 &middot; WEBSITE HUB</text>

                <rect x="752" y="38" width="224" height="26" rx="13" fill="#ecfdf5" />
                <text x="864" y="56" text-anchor="middle" class="svg-zone-pill svg-zone-pill--wa">03 &middot; CHAT &amp; RETAIN</text>
              </g>

              <!-- CONNECTOR 1 (ALWAYS ACTIVE CORE FLOW): SMO4U -> Website -->
              <g class="svg-arrow-group" id="smo-arrow-core">
                <path id="smo-path-core" class="arrow-stroke" d="M 386 170 L 432 170 Q 466 170 486 200 L 508 236" stroke="url(#smoEcoArrowCore)" stroke-width="11" stroke-linecap="round" marker-end="url(#smoEcoHeadCore)" />
                <circle class="flow-dot" r="4.3" fill="#ffffff" opacity="0.97">
                  <animateMotion dur="2.3s" repeatCount="indefinite"><mpath href="#smo-path-core" /></animateMotion>
                </circle>
                <circle class="flow-dot" r="3.7" fill="#e0f2fe" opacity="0.92">
                  <animateMotion dur="2.3s" begin="1.15s" repeatCount="indefinite"><mpath href="#smo-path-core" /></animateMotion>
                </circle>
                <text x="454" y="132" text-anchor="middle" class="svg-arrow-label">Sends social &amp;</text>
                <text x="454" y="150" text-anchor="middle" class="svg-arrow-label">bio link visitors</text>
              </g>

              <!-- CONNECTOR 2: SEO4U -> Website + Brand Search Synergy -->
              <g class="svg-arrow-group" id="smo-arrow-seo">
                <path d="M 296 404 L 296 294" stroke="#007bff" stroke-width="2.2" stroke-dasharray="5 5" stroke-linecap="round" fill="none" />
                <rect x="220" y="336" width="152" height="24" rx="12" fill="#eff6ff" />
                <text x="296" y="353" text-anchor="middle" class="svg-micro-tag">Brand search lift</text>

                <path id="smo-path-seo" class="arrow-stroke" d="M 364 466 L 418 466 Q 454 466 474 426 L 502 368" stroke="url(#smoEcoArrowSeo)" stroke-width="10" stroke-linecap="round" marker-end="url(#smoEcoHeadSeo)" />
                <circle class="flow-dot" r="4" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.7s" repeatCount="indefinite"><mpath href="#smo-path-seo" /></animateMotion>
                </circle>
                <text x="432" y="494" text-anchor="middle" class="svg-arrow-label">Brings search</text>
                <text x="432" y="512" text-anchor="middle" class="svg-arrow-label">visitors</text>
              </g>

              <!-- CONNECTOR 3: Website <-> WhatsApp4U -->
              <g class="svg-arrow-group" id="smo-arrow-wa">
                <path id="smo-path-wa-out" class="arrow-stroke" d="M 654 248 L 686 196 Q 704 162 740 162 L 790 162" stroke="url(#smoEcoArrowWaOut)" stroke-width="10" stroke-linecap="round" marker-end="url(#smoEcoHeadWaGreen)" />
                <path id="smo-path-wa-in" class="arrow-stroke" d="M 842 234 L 842 256 Q 842 282 812 282 L 676 282" stroke="url(#smoEcoArrowWaIn)" stroke-width="10" stroke-linecap="round" marker-end="url(#smoEcoHeadWaTeal)" />
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.6s" repeatCount="indefinite"><mpath href="#smo-path-wa-out" /></animateMotion>
                </circle>
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.6s" begin="1.3s" repeatCount="indefinite"><mpath href="#smo-path-wa-in" /></animateMotion>
                </circle>
                <text x="746" y="218" text-anchor="middle" class="svg-arrow-label">Instant chat</text>
                <text x="746" y="236" text-anchor="middle" class="svg-arrow-label">&amp; enquiries</text>
              </g>

              <!-- CONNECTOR 4: Website <-> Marketing4U -->
              <g class="svg-arrow-group" id="smo-arrow-mkt">
                <path id="smo-path-mkt-in" class="arrow-stroke" d="M 842 406 L 842 362 Q 842 336 812 336 L 676 336" stroke="url(#smoEcoArrowMktIn)" stroke-width="10" stroke-linecap="round" marker-end="url(#smoEcoHeadMkt)" />
                <path id="smo-path-mkt-out" class="arrow-stroke" d="M 652 368 L 688 434 Q 706 474 742 474 L 790 474" stroke="url(#smoEcoArrowMktOut)" stroke-width="10" stroke-linecap="round" marker-end="url(#smoEcoHeadMkt)" />
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.8s" repeatCount="indefinite"><mpath href="#smo-path-mkt-out" /></animateMotion>
                </circle>
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.8s" begin="1.4s" repeatCount="indefinite"><mpath href="#smo-path-mkt-in" /></animateMotion>
                </circle>
                <text x="750" y="396" text-anchor="middle" class="svg-arrow-label">Email follow-up</text>
                <text x="750" y="414" text-anchor="middle" class="svg-arrow-label">&amp; repeat sales</text>
              </g>

              <!-- NODE 1 (CORE HERO): SMO4U — Multi-Channel Social Brand Studio -->
              <g id="smo-hub-core">
                <circle cx="296" cy="192" r="102" fill="none" stroke="#93c5fd" stroke-width="1.8" opacity="0.9" />
                <circle class="hub-pulse-ring" cx="296" cy="192" r="91" fill="#dbeafe" fill-opacity="0.52" stroke="#007bff" stroke-opacity="0.32" stroke-width="1.8" />

                <g filter="url(#smoEcoCoreBadgeGlow)">
                  <rect x="200" y="74" width="192" height="32" rx="16" fill="url(#smoEcoGradCorePill)" />
                  <text x="296" y="95" text-anchor="middle" class="svg-core-pill-text">CORE SOLUTION</text>
                </g>

                <circle cx="296" cy="192" r="78" fill="url(#smoEcoGradHero)" filter="url(#smoEcoHeroGlow)" />
                <circle cx="296" cy="192" r="69" fill="none" stroke="#bae6fd" stroke-opacity="0.56" stroke-width="1.6" stroke-dasharray="12 7" />
                <circle cx="296" cy="123" r="3.4" fill="#bae6fd" />
                <circle cx="365" cy="192" r="3.4" fill="#bae6fd" />
                <circle cx="227" cy="192" r="3.4" fill="#bae6fd" />

                <!-- Social Brand Content Studio UI (IG, LinkedIn, FB, X) -->
                <g transform="translate(246, 152)">
                  <rect x="0" y="0" width="100" height="80" rx="9" fill="#ffffff" stroke="#0b1626" stroke-width="1.5" />
                  <path d="M0 9 C0 4 4 0 9 0 H91 C96 0 100 4 100 9 V16 H0 Z" fill="#e8f3ff" />
                  <rect x="8" y="4" width="16" height="8" rx="4" fill="#e1306c" />
                  <rect x="27" y="4" width="16" height="8" rx="4" fill="#0a66c2" />
                  <rect x="46" y="4" width="16" height="8" rx="4" fill="#1877f2" />
                  <rect x="65" y="4" width="16" height="8" rx="4" fill="#0f172a" />

                  <!-- Featured visual post card -->
                  <rect x="7" y="21" width="52" height="52" rx="6" fill="#eff6ff" />
                  <rect x="11" y="25" width="44" height="27" rx="4" fill="#007bff" />
                  <circle cx="23" cy="36" r="5" fill="#7dd3fc" fill-opacity="0.65" />
                  <path d="M13 50 L25 39 L34 46 L43 37 L53 50 Z" fill="#e0f2fe" />
                  <circle cx="16" cy="61" r="3.6" fill="#f43f5e" />
                  <rect x="23" y="59.5" width="26" height="3.2" rx="1.6" fill="#64748b" />
                  <rect x="12" y="66.5" width="34" height="2.6" rx="1.3" fill="#94a3b8" />

                  <!-- Scheduled calendar & engagement bars -->
                  <rect x="64" y="21" width="29" height="22" rx="4.5" fill="#f0f9ff" />
                  <rect x="69" y="26" width="19" height="3.5" rx="1.75" fill="#007bff" />
                  <rect x="69" y="33" width="13" height="3" rx="1.5" fill="#38bdf8" />
                  <rect x="65" y="58" width="6" height="15" rx="2" fill="#38bdf8" />
                  <rect x="74.5" y="51" width="6" height="22" rx="2" fill="#007bff" />
                  <rect x="84" y="44" width="6" height="29" rx="2" fill="#0052cc" />
                </g>

                <rect x="78" y="116" width="108" height="34" rx="17" fill="url(#smoEcoGradHero)" filter="url(#smoEcoShadowSoft)" />
                <text x="132" y="139" text-anchor="middle" class="svg-pill-text">SMO4U</text>

                <text x="186" y="168" text-anchor="end" class="svg-subhead">GROW ON SOCIAL</text>
                <text x="186" y="186" text-anchor="end" class="svg-subhead">MEDIA</text>
                <text x="186" y="207" text-anchor="end" class="svg-body">Planned content across</text>
                <text x="186" y="225" text-anchor="end" class="svg-body">IG, LinkedIn, FB &amp; X</text>
                <text x="186" y="243" text-anchor="end" class="svg-body">that drives visits.</text>

                <rect x="34" y="254" width="152" height="24" rx="12" fill="#e8f3ff" />
                <text x="110" y="270.5" text-anchor="middle" class="svg-micro-tag">Plan &middot; Publish &middot; Engage</text>
              </g>

              <!-- NODE 2 (DESTINATION HUB): Website4U <-> Existing Website -->
              <g class="svg-service-group svg-web-hub-group" id="smo-node-web" data-service="web" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle Website4U or use your existing website">
                <rect id="smo-web-tag-bg" x="492" y="174" width="176" height="24" rx="12" fill="#e0f2fe" />
                <text id="smo-web-tag-text" x="580" y="191" text-anchor="middle" class="svg-micro-tag">Website4U &middot; Connected</text>

                <g class="svg-medallion-lift">
                  <circle cx="580" cy="304" r="94" fill="none" stroke="#bae6fd" stroke-width="1.5" opacity="0.82" />
                  <circle id="smo-web-main-circle" cx="580" cy="304" r="82" fill="url(#smoEcoGradWeb)" filter="url(#smoEcoWebGlow)" />
                  <circle id="smo-web-inner-dash" cx="580" cy="304" r="73" fill="none" stroke="#7dd3fc" stroke-opacity="0.46" stroke-width="1.5" stroke-dasharray="12 7" />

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
                    <rect x="65" y="27" width="35" height="21" rx="3.5" fill="#e0f2fe" />
                    <path d="M69 44 L77 35 L84 41 L91 33 L96 44 Z" fill="#0096c7" />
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

                <rect id="smo-web-pill-bg" x="504" y="408" width="152" height="36" rx="18" fill="url(#smoEcoGradWeb)" filter="url(#smoEcoShadowSoft)" />
                <text id="smo-web-pill-text" x="580" y="432" text-anchor="middle" class="svg-pill-text">Website4U</text>

                <text id="smo-web-subhead" x="580" y="464" text-anchor="middle" class="svg-subhead">YOUR WEBSITE HUB</text>
                <text id="smo-web-body-1" x="580" y="485" text-anchor="middle" class="svg-body">Destination pages where</text>
                <text id="smo-web-body-2" x="580" y="503" text-anchor="middle" class="svg-body">social visitors learn</text>
                <text id="smo-web-body-3" x="580" y="521" text-anchor="middle" class="svg-body">more &amp; take action.</text>
              </g>

              <!-- NODE 3 (BOTTOM-LEFT COMPANION DISCOVERY): SEO4U -->
              <g class="svg-service-group" id="smo-node-seo" data-service="seo" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle SEO4U">
                <path d="M 186 384 Q 234 384 252 412" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#smoEcoHeadGray)" />
                <circle cx="80" cy="384" r="8.5" fill="#64748b" />
                <path d="M 80 380 V 388 M 76 384 H 84" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="94" y="389" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="296" cy="474" r="64" fill="#ffffff" stroke="url(#smoEcoGradSeo)" stroke-width="4" filter="url(#smoEcoNodeGlow)" />
                  <circle cx="296" cy="474" r="55" fill="#eff6ff" stroke="#38bdf8" stroke-width="2" />
                  <g transform="translate(260, 442)">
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

                <rect x="116" y="412" width="100" height="32" rx="16" fill="url(#smoEcoGradSeo)" />
                <text x="166" y="434" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">SEO4U</text>
                <text x="216" y="464" text-anchor="end" class="svg-subhead">GET FOUND ON</text>
                <text x="216" y="482" text-anchor="end" class="svg-subhead">GOOGLE &amp; AI</text>
                <text x="216" y="503" text-anchor="end" class="svg-body">Captures active Google</text>
                <text x="216" y="521" text-anchor="end" class="svg-body">searchers looking for</text>
                <text x="216" y="539" text-anchor="end" class="svg-body">your brand &amp; services.</text>
              </g>

              <!-- NODE 4 (TOP-RIGHT): WhatsApp4U -->
              <g class="svg-service-group" id="smo-node-wa" data-service="wa" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle WhatsApp4U">
                <path d="M 974 82 Q 928 82 906 108" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#smoEcoHeadGray)" />
                <circle cx="990" cy="82" r="8.5" fill="#64748b" />
                <path d="M 990 78 V 86 M 986 82 H 994" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="1004" y="87" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="864" cy="166" r="64" fill="#ffffff" stroke="url(#smoEcoGradWa)" stroke-width="4" filter="url(#smoEcoNodeGlow)" />
                  <circle cx="864" cy="166" r="55" fill="#ecfdf5" stroke="#25d366" stroke-width="2" />
                  <g transform="translate(826, 124)">
                    <rect x="18" y="6" width="40" height="72" rx="7" fill="#ffffff" stroke="#14532d" stroke-width="2" />
                    <rect x="31" y="10" width="14" height="2.5" rx="1.25" fill="#94a3b8" />
                    <rect x="23" y="20" width="24" height="10" rx="4" fill="#e2e8f0" />
                    <rect x="29" y="35" width="34" height="13" rx="5" fill="#25d366" />
                    <rect x="34" y="40" width="22" height="3" rx="1.5" fill="#ffffff" />
                    <rect x="23" y="53" width="26" height="11" rx="4" fill="#bbf7d0" />
                    <circle cx="9" cy="32" r="7" fill="#25d366" />
                    <circle cx="9" cy="30" r="2.5" fill="#ffffff" />
                    <path d="M5 36 Q9 33 13 36" fill="#ffffff" />
                    <circle cx="67" cy="58" r="7" fill="#0096c7" />
                    <circle cx="67" cy="56" r="2.5" fill="#ffffff" />
                    <path d="M63 62 Q67 59 71 62" fill="#ffffff" />
                  </g>
                </g>

                <rect x="944" y="110" width="140" height="32" rx="16" fill="url(#smoEcoGradWa)" />
                <text x="1014" y="132" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">WhatsApp4U</text>
                <text x="944" y="162" text-anchor="start" class="svg-subhead">CHAT &amp; CLOSE</text>
                <text x="944" y="180" text-anchor="start" class="svg-subhead">FASTER</text>
                <text x="944" y="201" text-anchor="start" class="svg-body">Turns social &amp; website</text>
                <text x="944" y="219" text-anchor="start" class="svg-body">visitors into instant</text>
                <text x="944" y="237" text-anchor="start" class="svg-body">WhatsApp chats.</text>
              </g>

              <!-- NODE 5 (BOTTOM-RIGHT): Marketing4U -->
              <g class="svg-service-group" id="smo-node-mkt" data-service="mkt" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle Marketing4U">
                <path d="M 974 384 Q 928 384 906 412" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#smoEcoHeadGray)" />
                <circle cx="990" cy="384" r="8.5" fill="#64748b" />
                <path d="M 990 380 V 388 M 986 384 H 994" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="1004" y="389" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="864" cy="474" r="64" fill="#ffffff" stroke="url(#smoEcoGradMkt)" stroke-width="4" filter="url(#smoEcoNodeGlow)" />
                  <circle cx="864" cy="474" r="55" fill="#fff7ed" stroke="#fb923c" stroke-width="2" />
                  <g transform="translate(826, 436)">
                    <path d="M8 22 H40 L29 40 V54 L19 50 V40 Z" fill="#ea580c" stroke="#7c2d12" stroke-width="1.6" stroke-linejoin="round" />
                    <circle cx="24" cy="62" r="7.5" fill="#fbbf24" stroke="#7c2d12" stroke-width="1.4" />
                    <path d="M20.8 62 L23.1 64.3 L27.5 59.8" stroke="#7c2d12" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                    <rect x="44" y="14" width="24" height="17" rx="3" fill="#ffffff" stroke="#7c2d12" stroke-width="1.5" />
                    <path d="M45 16 L56 24 L67 16" stroke="#ea580c" stroke-width="1.6" fill="none" />
                    <circle cx="56" cy="52" r="13" fill="#ffffff" stroke="#ea580c" stroke-width="2" />
                    <path d="M51 50 A6 6 0 0 1 61 49 M61 54 A6 6 0 0 1 51 55" stroke="#ea580c" stroke-width="2" stroke-linecap="round" fill="none" />
                  </g>
                </g>

                <rect x="944" y="412" width="140" height="32" rx="16" fill="url(#smoEcoGradMkt)" />
                <text x="1014" y="434" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">Marketing4U</text>
                <text x="944" y="464" text-anchor="start" class="svg-subhead">BRING CUSTOMERS</text>
                <text x="944" y="482" text-anchor="start" class="svg-subhead">BACK</text>
                <text x="944" y="503" text-anchor="start" class="svg-body">Keeps followers &amp; leads</text>
                <text x="944" y="521" text-anchor="start" class="svg-body">engaged with consented</text>
                <text x="944" y="539" text-anchor="start" class="svg-body">email newsletters.</text>
              </g>
            </svg>
          </div>

          <!-- ================================================================
               MOBILE SOCIAL GROWTH ECOSYSTEM ILLUSTRATION (<= 820px)
               ================================================================ -->
          <div class="w4u-meco-card" aria-label="SMO4U Social Growth Ecosystem — Instagram, LinkedIn, Facebook and X">
            <div class="w4u-meco-head">
              <strong class="w4u-meco-title">SMO4U &bull; SOCIAL GROWTH ECOSYSTEM</strong>
              <span class="w4u-meco-sub">INSTAGRAM, LINKEDIN, FACEBOOK &amp; X</span>
            </div>

            <div class="w4u-meco-stage">
              <svg class="w4u-meco-svg" viewBox="0 0 540 964" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Vertical SMO4U Social Growth ecosystem diagram showing SMO4U as the Core Solution at the top discovery layer alongside SEO4U, sending visitors to Website4U, which connects with Marketing4U and WhatsApp4U">
                <defs>
                  <filter id="smomShadowSoft" x="-20%" y="-20%" width="140%" height="140%">
                    <feDropShadow dx="0" dy="6" stdDeviation="8" flood-color="#0b1626" flood-opacity="0.14" />
                  </filter>
                  <filter id="smomCoreGlow" x="-25%" y="-35%" width="150%" height="170%">
                    <feDropShadow dx="0" dy="5" stdDeviation="9" flood-color="#007bff" flood-opacity="0.36" />
                  </filter>
                  <filter id="smomHeroGlow" x="-25%" y="-25%" width="150%" height="150%">
                    <feDropShadow dx="0" dy="8" stdDeviation="14" flood-color="#007bff" flood-opacity="0.32" />
                  </filter>
                  <filter id="smomWebGlow" x="-25%" y="-25%" width="150%" height="150%">
                    <feDropShadow dx="0" dy="7" stdDeviation="12" flood-color="#0077b6" flood-opacity="0.25" />
                  </filter>
                  <filter id="smomNodeShadow" x="-25%" y="-25%" width="150%" height="150%">
                    <feDropShadow dx="0" dy="6" stdDeviation="9" flood-color="#0b1626" flood-opacity="0.11" />
                  </filter>

                  <linearGradient id="smomGradCore" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0052cc" />
                    <stop offset="55%" stop-color="#007bff" />
                    <stop offset="100%" stop-color="#00b4ff" />
                  </linearGradient>
                  <linearGradient id="smomGradWeb" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0b3fa0" />
                    <stop offset="100%" stop-color="#0096c7" />
                  </linearGradient>
                  <linearGradient id="smomGradSeo" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0096c7" />
                    <stop offset="100%" stop-color="#155eea" />
                  </linearGradient>
                  <linearGradient id="smomGradMkt" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#fb923c" />
                    <stop offset="100%" stop-color="#ea580c" />
                  </linearGradient>
                  <linearGradient id="smomGradWa" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#34d399" />
                    <stop offset="100%" stop-color="#16a34a" />
                  </linearGradient>

                  <linearGradient id="smomArrowCore" x1="184" y1="158" x2="248" y2="360" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#00b4ff" />
                    <stop offset="100%" stop-color="#0052cc" />
                  </linearGradient>
                  <linearGradient id="smomArrowSeo" x1="364" y1="158" x2="292" y2="360" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#38bdf8" />
                    <stop offset="100%" stop-color="#155eea" />
                  </linearGradient>

                  <marker id="smomHeadCore" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#0052cc" />
                  </marker>
                  <marker id="smomHeadSeo" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#155eea" />
                  </marker>
                  <marker id="smomHeadMkt" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#ea580c" />
                  </marker>
                  <marker id="smomHeadWa" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#0d9488" />
                  </marker>
                  <marker id="smomHeadGray" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="4.6" markerHeight="4.6" orient="auto">
                    <path d="M1,1 L9,5 L1,9 Z" fill="#94a3b8" />
                  </marker>
                </defs>

                <!-- BRAND SEARCH SYNERGY: SMO4U <-> SEO4U -->
                <g aria-hidden="true">
                  <path d="M 184 98 L 364 98" stroke="#007bff" stroke-width="2" stroke-dasharray="5 5" stroke-linecap="round" fill="none" />
                  <rect x="212" y="86" width="124" height="24" rx="12" fill="#e8f3ff" />
                  <text x="274" y="102.5" text-anchor="middle" class="wm-micro-tag">Brand search lift</text>
                </g>

                <!-- UPPER FLOW ARROWS: SMO4U (Core) & SEO4U -> Website4U Hub -->
                <g class="wm-arrow-group">
                  <path id="smomPathCore" d="M 182 158 L 222 158 Q 248 158 248 184 L 248 352" stroke="url(#smomArrowCore)" stroke-width="10.5" stroke-linecap="round" marker-end="url(#smomHeadCore)" />
                  <circle class="wm-flow-dot" r="3.9" fill="#ffffff" opacity="0.96">
                    <animateMotion dur="2.3s" repeatCount="indefinite"><mpath href="#smomPathCore" /></animateMotion>
                  </circle>
                  <text x="205" y="204" text-anchor="middle" class="wm-arrow-label">Sends</text>
                  <text x="205" y="220" text-anchor="middle" class="wm-arrow-label">social &amp;</text>
                  <text x="205" y="236" text-anchor="middle" class="wm-arrow-label">bio visits</text>
                </g>

                <g class="wm-arrow-group">
                  <path id="smomPathSeo" d="M 366 158 L 318 158 Q 292 158 292 184 L 292 352" stroke="url(#smomArrowSeo)" stroke-width="9.5" stroke-linecap="round" marker-end="url(#smomHeadSeo)" />
                  <circle class="wm-flow-dot" r="3.7" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.7s" repeatCount="indefinite"><mpath href="#smomPathSeo" /></animateMotion>
                  </circle>
                  <text x="336" y="204" text-anchor="middle" class="wm-arrow-label">Brings</text>
                  <text x="336" y="220" text-anchor="middle" class="wm-arrow-label">search</text>
                  <text x="336" y="236" text-anchor="middle" class="wm-arrow-label">visitors</text>
                </g>

                <!-- LOWER FLOW ARROWS: Website4U <-> Marketing4U & WhatsApp4U -->
                <g class="wm-arrow-group">
                  <path d="M 118 684 L 118 596 Q 118 564 150 550 L 168 542" stroke="#ea580c" stroke-width="9.5" stroke-linecap="round" marker-end="url(#smomHeadMkt)" />
                  <path d="M 248 664 L 248 718 Q 248 744 222 744 L 202 744" stroke="#fb923c" stroke-width="9.5" stroke-linecap="round" marker-end="url(#smomHeadMkt)" />
                  <text x="202" y="688" text-anchor="middle" class="wm-arrow-label">Email follow-up</text>
                  <text x="202" y="704" text-anchor="middle" class="wm-arrow-label">&amp; repeat sales</text>
                </g>

                <g class="wm-arrow-group">
                  <path d="M 422 684 L 422 596 Q 422 564 390 550 L 372 542" stroke="#0d9488" stroke-width="9.5" stroke-linecap="round" marker-end="url(#smomHeadWa)" />
                  <path d="M 292 664 L 292 718 Q 292 744 318 744 L 338 744" stroke="#0096c7" stroke-width="9.5" stroke-linecap="round" marker-end="url(#smomHeadWa)" />
                  <text x="338" y="688" text-anchor="middle" class="wm-arrow-label">Instant chat</text>
                  <text x="338" y="704" text-anchor="middle" class="wm-arrow-label">&amp; enquiries</text>
                </g>

                <!-- TOP-LEFT HERO HUB (CORE SOLUTION): SMO4U -->
                <g id="smom-hub-core">
                  <circle cx="118" cy="158" r="80" fill="none" stroke="#93c5fd" stroke-width="1.6" opacity="0.88" />
                  <circle cx="118" cy="158" r="73" fill="#dbeafe" fill-opacity="0.52" stroke="#007bff" stroke-opacity="0.32" stroke-width="1.6" />

                  <g filter="url(#smomCoreGlow)">
                    <rect x="30" y="34" width="176" height="32" rx="16" fill="url(#smomGradCore)" />
                    <text x="118" y="55" text-anchor="middle" class="wm-core-pill-text">CORE SOLUTION</text>
                  </g>

                  <circle cx="118" cy="158" r="65" fill="url(#smomGradCore)" filter="url(#smomHeroGlow)" />
                  <circle cx="118" cy="158" r="57" fill="none" stroke="#bae6fd" stroke-opacity="0.55" stroke-width="1.4" stroke-dasharray="10 6" />
                  <circle cx="61" cy="158" r="3" fill="#bae6fd" />
                  <circle cx="175" cy="158" r="3" fill="#bae6fd" />

                  <!-- Social Studio UI (IG, LinkedIn, FB, X) -->
                  <g transform="translate(75, 124)">
                    <rect x="0" y="0" width="86" height="68" rx="7" fill="#ffffff" stroke="#0b1626" stroke-width="1.4" />
                    <path d="M0 7 C0 3.2 3.2 0 7 0 H79 C82.8 0 86 3.2 86 7 V14 H0 Z" fill="#e8f3ff" />
                    <rect x="7" y="3.5" width="13" height="7" rx="3.5" fill="#e1306c" />
                    <rect x="23" y="3.5" width="13" height="7" rx="3.5" fill="#0a66c2" />
                    <rect x="39" y="3.5" width="13" height="7" rx="3.5" fill="#1877f2" />
                    <rect x="55" y="3.5" width="13" height="7" rx="3.5" fill="#0f172a" />

                    <rect x="6" y="18" width="44" height="44" rx="5" fill="#eff6ff" />
                    <rect x="9.5" y="21.5" width="37" height="23" rx="3.5" fill="#007bff" />
                    <circle cx="19" cy="30" r="4" fill="#7dd3fc" fill-opacity="0.65" />
                    <path d="M11 42.5 L21 33 L28.5 39 L36 31.5 L45 42.5 Z" fill="#e0f2fe" />
                    <circle cx="14" cy="52" r="3" fill="#f43f5e" />
                    <rect x="20" y="50.7" width="22" height="2.6" rx="1.3" fill="#64748b" />
                    <rect x="10" y="56.8" width="28" height="2.2" rx="1.1" fill="#94a3b8" />

                    <rect x="55" y="18" width="25" height="18" rx="4" fill="#f0f9ff" />
                    <rect x="59" y="22.5" width="17" height="3" rx="1.5" fill="#007bff" />
                    <rect x="59" y="28.5" width="12" height="2.5" rx="1.25" fill="#38bdf8" />
                    <rect x="56" y="49" width="5.5" height="13" rx="1.8" fill="#38bdf8" />
                    <rect x="64" y="43" width="5.5" height="19" rx="1.8" fill="#007bff" />
                    <rect x="72" y="37" width="5.5" height="25" rx="1.8" fill="#0052cc" />
                  </g>

                  <rect x="64" y="214" width="108" height="32" rx="16" fill="url(#smomGradCore)" filter="url(#smomShadowSoft)" />
                  <text x="118" y="235.5" text-anchor="middle" class="wm-pill-text">SMO4U</text>

                  <text x="118" y="266" text-anchor="middle" class="wm-subhead">GROW ON</text>
                  <text x="118" y="284" text-anchor="middle" class="wm-subhead">SOCIAL MEDIA</text>
                  <text x="118" y="304" text-anchor="middle" class="wm-body">Planned content across</text>
                  <text x="118" y="321" text-anchor="middle" class="wm-body">IG, LinkedIn, FB &amp; X</text>
                  <text x="118" y="338" text-anchor="middle" class="wm-body">that drives visits.</text>
                </g>

                <!-- TOP-RIGHT COMPANION DISCOVERY: SEO4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>" aria-label="Explore SEO4U">
                  <g id="smom-node-seo">
                    <circle cx="404" cy="24" r="9" fill="#5b708b" />
                    <path d="M 404 20 V 28 M 400 24 H 408" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <text x="418" y="29" class="wm-add-text">Add anytime</text>
                    <path d="M 498 38 Q 496 60 476 64" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4" fill="none" marker-end="url(#smomHeadGray)" />

                    <rect x="373" y="48" width="98" height="32" rx="16" fill="url(#smomGradSeo)" filter="url(#smomShadowSoft)" />
                    <text x="422" y="69.5" text-anchor="middle" class="wm-pill-text">SEO4U</text>

                    <g class="wm-medallion">
                      <circle cx="422" cy="158" r="60" fill="#ffffff" stroke="url(#smomGradSeo)" stroke-width="3.6" filter="url(#smomNodeShadow)" />
                      <circle cx="422" cy="158" r="51" fill="#eff6ff" stroke="#38bdf8" stroke-width="1.8" />
                      <g transform="translate(388, 128)">
                        <rect x="4" y="4" width="58" height="44" rx="5" fill="#ffffff" stroke="#0b3fa0" stroke-width="1.6" />
                        <rect x="4" y="4" width="58" height="10.5" rx="4" fill="#0096c7" />
                        <rect x="10" y="20" width="46" height="7.5" rx="3" fill="#f1f5f9" stroke="#155eea" stroke-width="1" />
                        <rect x="38" y="42" width="6" height="13" rx="1.5" fill="#f59e0b" />
                        <rect x="47" y="36" width="6" height="19" rx="1.5" fill="#22c55e" />
                        <rect x="56" y="29" width="6" height="26" rx="1.5" fill="#155eea" />
                        <circle cx="20" cy="37" r="10.5" fill="#dbeafe" stroke="#0b3fa0" stroke-width="2.1" />
                        <line x1="12.5" y1="44.5" x2="4" y2="53" stroke="#0b3fa0" stroke-width="3.3" stroke-linecap="round" />
                      </g>
                    </g>

                    <text x="422" y="242" text-anchor="middle" class="wm-subhead">GET FOUND ON</text>
                    <text x="422" y="260" text-anchor="middle" class="wm-subhead">GOOGLE &amp; AI</text>
                    <text x="422" y="280" text-anchor="middle" class="wm-body">Captures active Google</text>
                    <text x="422" y="297" text-anchor="middle" class="wm-body">searchers looking for</text>
                    <text x="422" y="314" text-anchor="middle" class="wm-body">your brand &amp; services.</text>
                  </g>
                </a>

                <!-- MIDDLE DESTINATION HUB: Website4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-website4u' ) ); ?>" aria-label="Explore Website4U">
                  <g id="smom-node-web">
                    <rect x="172" y="368" width="196" height="24" rx="12" fill="#e0f2fe" />
                    <text x="270" y="384.5" text-anchor="middle" class="wm-micro-tag">Website4U &middot; Or Existing Site</text>

                    <g class="wm-medallion">
                      <circle cx="270" cy="480" r="82" fill="none" stroke="#bae6fd" stroke-width="1.5" opacity="0.86" />
                      <circle cx="270" cy="480" r="70" fill="url(#smomGradWeb)" filter="url(#smomWebGlow)" />
                      <circle cx="270" cy="480" r="61" fill="none" stroke="#7dd3fc" stroke-opacity="0.48" stroke-width="1.4" stroke-dasharray="10 6" />
                      <g transform="translate(221, 442)">
                        <rect x="0" y="0" width="98" height="76" rx="8" fill="#ffffff" stroke="#0b1626" stroke-width="1.4" />
                        <path d="M0 8 C0 3.6 3.6 0 8 0 H90 C94.4 0 98 3.6 98 8 V14 H0 Z" fill="#e2eefb" />
                        <circle cx="8.5" cy="7" r="2.1" fill="#ef4444" />
                        <circle cx="15.5" cy="7" r="2.1" fill="#f59e0b" />
                        <circle cx="22.5" cy="7" r="2.1" fill="#22c55e" />
                        <rect x="31" y="4.5" width="56" height="5" rx="2.5" fill="#ffffff" />
                        <rect x="7" y="19.5" width="84" height="27" rx="4" fill="#0b3fa0" />
                        <rect x="13" y="25.5" width="32" height="3.8" rx="1.9" fill="#38bdf8" />
                        <rect x="13" y="32.5" width="24" height="2.8" rx="1.4" fill="#bfdbfe" />
                        <rect x="55" y="23.5" width="30" height="19" rx="3.5" fill="#e0f2fe" />
                        <path d="M58 39.5 L65.5 31 L71.5 36.5 L77.5 29 L82.5 39.5 Z" fill="#0096c7" />
                        <rect x="7" y="51.5" width="25" height="18.5" rx="3" fill="#eff6ff" />
                        <rect x="36.5" y="51.5" width="25" height="18.5" rx="3" fill="#f5f3ff" />
                        <rect x="66" y="51.5" width="25" height="18.5" rx="3" fill="#ecfdf5" />
                      </g>
                    </g>

                    <rect x="202" y="538" width="136" height="32" rx="16" fill="url(#smomGradWeb)" filter="url(#smomShadowSoft)" />
                    <text x="270" y="559.5" text-anchor="middle" class="wm-pill-text wm-pill-text--lg">Website4U</text>

                    <text x="270" y="593" text-anchor="middle" class="wm-subhead">YOUR WEBSITE HUB</text>
                    <text x="270" y="612" text-anchor="middle" class="wm-body">Destination pages where</text>
                    <text x="270" y="629" text-anchor="middle" class="wm-body">social visitors learn</text>
                    <text x="270" y="646" text-anchor="middle" class="wm-body">more &amp; take action.</text>
                  </g>
                </a>

                <!-- BOTTOM-LEFT SPOKE: Marketing4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>" aria-label="Explore Marketing4U">
                  <g id="smom-node-mkt">
                    <circle cx="34" cy="636" r="9" fill="#5b708b" />
                    <path d="M 34 632 V 640 M 30 636 H 38" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <text x="48" y="641" class="wm-add-text">Add</text>
                    <text x="26" y="658" class="wm-add-text">anytime</text>

                    <g class="wm-medallion">
                      <circle cx="118" cy="744" r="60" fill="#ffffff" stroke="url(#smomGradMkt)" stroke-width="3.6" filter="url(#smomNodeShadow)" />
                      <circle cx="118" cy="744" r="51" fill="#fff7ed" stroke="#fb923c" stroke-width="1.8" />
                      <g transform="translate(82, 707)">
                        <path d="M8 21 H38 L27.5 38 V51 L18.5 47.5 V38 Z" fill="#ea580c" stroke="#7c2d12" stroke-width="1.5" stroke-linejoin="round" />
                        <circle cx="23" cy="59" r="7" fill="#fbbf24" stroke="#7c2d12" stroke-width="1.4" />
                        <rect x="42" y="13" width="23" height="16" rx="3" fill="#ffffff" stroke="#7c2d12" stroke-width="1.5" />
                        <path d="M43 15 L53.5 22.5 L64 15" stroke="#ea580c" stroke-width="1.5" fill="none" />
                        <circle cx="53.5" cy="49.5" r="12" fill="#ffffff" stroke="#ea580c" stroke-width="1.9" />
                      </g>
                    </g>

                    <rect x="53" y="814" width="130" height="32" rx="16" fill="url(#smomGradMkt)" filter="url(#smomShadowSoft)" />
                    <text x="118" y="835.5" text-anchor="middle" class="wm-pill-text">Marketing4U</text>

                    <text x="118" y="864" text-anchor="middle" class="wm-subhead">BRING CUSTOMERS</text>
                    <text x="118" y="882" text-anchor="middle" class="wm-subhead">BACK</text>
                    <text x="118" y="902" text-anchor="middle" class="wm-body">Keeps followers &amp; leads</text>
                    <text x="118" y="919" text-anchor="middle" class="wm-body">engaged with consented</text>
                    <text x="118" y="936" text-anchor="middle" class="wm-body">email newsletters.</text>
                  </g>
                </a>

                <!-- BOTTOM-RIGHT SPOKE: WhatsApp4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-whatsapp4u' ) ); ?>" aria-label="Explore WhatsApp4U">
                  <g id="smom-node-wa">
                    <circle cx="468" cy="636" r="9" fill="#5b708b" />
                    <path d="M 468 632 V 640 M 464 636 H 472" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <text x="482" y="641" class="wm-add-text">Add</text>
                    <text x="460" y="658" class="wm-add-text">anytime</text>

                    <g class="wm-medallion">
                      <circle cx="422" cy="744" r="60" fill="#ffffff" stroke="url(#smomGradWa)" stroke-width="3.6" filter="url(#smomNodeShadow)" />
                      <circle cx="422" cy="744" r="51" fill="#ecfdf5" stroke="#34d399" stroke-width="1.8" />
                      <g transform="translate(386, 704)">
                        <rect x="18" y="6" width="38" height="68" rx="7" fill="#ffffff" stroke="#14532d" stroke-width="1.9" />
                        <rect x="30" y="10" width="14" height="2.4" rx="1.2" fill="#94a3b8" />
                        <rect x="22.5" y="19" width="23" height="9.5" rx="4" fill="#e2e8f0" />
                        <rect x="28" y="33.5" width="32" height="12.5" rx="5" fill="#25d366" />
                        <rect x="33" y="38.5" width="21" height="2.8" rx="1.4" fill="#ffffff" />
                        <rect x="22.5" y="51" width="25" height="10.5" rx="4" fill="#bbf7d0" />
                        <circle cx="9.5" cy="31" r="6.6" fill="#25d366" />
                        <circle cx="64.5" cy="55.5" r="6.6" fill="#0096c7" />
                      </g>
                    </g>

                    <rect x="357" y="814" width="130" height="32" rx="16" fill="url(#smomGradWa)" filter="url(#smomShadowSoft)" />
                    <text x="422" y="835.5" text-anchor="middle" class="wm-pill-text">WhatsApp4U</text>

                    <text x="422" y="864" text-anchor="middle" class="wm-subhead">CHAT &amp; CLOSE</text>
                    <text x="422" y="882" text-anchor="middle" class="wm-subhead">FASTER</text>
                    <text x="422" y="902" text-anchor="middle" class="wm-body">Turns social &amp; website</text>
                    <text x="422" y="919" text-anchor="middle" class="wm-body">visitors into instant</text>
                    <text x="422" y="936" text-anchor="middle" class="wm-body">WhatsApp chats.</text>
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
     SECTION 01: SOCIAL MEDIA OPTIMIZATION FOR BUSINESSES — Split Showcase (#split-craft)
     ========================================================================== -->
<section class="w4u-section w4u-split" id="split-craft" aria-labelledby="split-craft-title">
  <div class="container w4u-split-grid">
    <figure class="w4u-split-figure reveal" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--left w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/smo4u-craft.jpg' ) ); ?>" width="960" height="720" alt="Social media planner and startup founder reviewing a cohesive monthly brand calendar." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Planned Brand Presence</strong><small>Clarity · Rhythm · Trust</small></div>
      </figcaption>
    </figure>

    <div class="w4u-split-copy reveal" style="--delay:80ms">
      <span class="eyebrow">01 · BEYOND RANDOM FESTIVAL POSTS</span>
      <h2 class="section-title" id="split-craft-title">A social presence people trust, <span class="text-gradient">planned calmly every month.</span></h2>
      <p class="section-copy">Busy SME owners and startup founders rarely have time to decide what to post every morning, so profiles either go quiet for months or fill up with generic holiday templates. SMO4U gives your brand a steady, thoughtful voice — showing real products, helpful tips, and behind-the-scenes work that actually earn buyer confidence.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Agreed monthly calendars</strong><p>Review post ideas, visuals, captions, and festival dates in one clean preview before anything goes live — zero last-minute stress.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Profiles that guide enquiries</strong><p>Clear bios, organised highlights, and updated links that guide visitors straight to your current website, phone, or WhatsApp chat.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 02: End-to-End Flowchart (#connected)
     ========================================================================== -->
<section class="w4u-section w4u-flow-section" id="connected" aria-labelledby="connected-title" data-fc-default="&lt;strong&gt;Step-by-step SMO4U journey:&lt;/strong&gt; Hover or tap any stage above to see how we audit your profiles, understand your buyers, build a monthly calendar, and review real engagement.">
  <div class="w4u-flow-ambient w4u-flow-ambient--tl" aria-hidden="true"></div>
  <div class="w4u-flow-ambient w4u-flow-ambient--br" aria-hidden="true"></div>
  <div class="container">
    <header class="w4u-flow-head reveal">
      <span class="eyebrow eyebrow--center">02 · HOW WE PLAN &amp; GROW YOUR SOCIAL PRESENCE</span>
      <h2 class="section-title" id="connected-title">From scattered profiles to <span class="text-gradient">steady, meaningful brand engagement.</span></h2>
      <p class="section-copy">Instead of chasing empty vanity likes, we follow a calm, repeatable monthly rhythm built around your real customers.</p>
    </header>

    <div class="w4u-fc-canvas reveal" style="--delay:80ms">
      <div class="w4u-fc-desktop">
        <svg viewBox="0 0 1360 420" role="img" aria-label="Step-by-step SMO4U process: 01 Social Audit leads to 02 Audience Research, then 03 Competitor Analysis, then 04 Profile Optimization, then 05A Content Planning and 05B Performance Monitoring">
          <defs>
            <linearGradient id="smoFcGrad" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#007BFF"/>
              <stop offset="100%" stop-color="#0096C7"/>
            </linearGradient>
            <linearGradient id="smoFcDiamondGrad" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#007BFF"/>
              <stop offset="100%" stop-color="#0B3FA0"/>
            </linearGradient>
            <filter id="w4uFcOrbGlow" x="-200%" y="-200%" width="500%" height="500%">
              <feGaussianBlur stdDeviation="3.5" result="blur"/>
              <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
            </filter>
            <filter id="w4uFcHaloBlur" x="-25%" y="-25%" width="150%" height="150%"><feGaussianBlur stdDeviation="12"/></filter>
          </defs>

          <g class="w4u-fc-connectors" aria-hidden="true">
            <!-- Arrow: Research -->
            <g class="w4u-fc-edge" data-fc-edge="0">
              <rect class="w4u-fc-edge-pill" x="225" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="253" y="191.5" text-anchor="middle">Research</text>
              <path class="w4u-fc-wire-base" d="M 222 210 H 274"/>
              <path id="w4u-fc-wire-1" class="w4u-fc-wire-glow" d="M 222 210 H 274" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="272,204.5 283,210 272,215.5"/>
            </g>

            <!-- Arrow: Analysis -->
            <g class="w4u-fc-edge" data-fc-edge="1">
              <rect class="w4u-fc-edge-pill" x="493" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="521" y="191.5" text-anchor="middle">Analysis</text>
              <path class="w4u-fc-wire-base" d="M 490 210 H 542"/>
              <path id="w4u-fc-wire-2" class="w4u-fc-wire-glow" d="M 490 210 H 542" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="540,204.5 551,210 540,215.5"/>
            </g>

            <!-- Arrow: Optimize -->
            <g class="w4u-fc-edge" data-fc-edge="2">
              <rect class="w4u-fc-edge-pill" x="761" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="789" y="191.5" text-anchor="middle">Optimize</text>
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
              <circle r="9" fill="#0096C7" opacity=".24"/>
              <circle class="w4u-fc-packet" r="4.2"/>
            </g>
            <g id="w4uFcPacketB" class="w4u-fc-packet-group" opacity="0" transform="translate(1026,210)">
              <circle r="9" fill="#0096C7" opacity=".24"/>
              <circle class="w4u-fc-packet" r="4.2"/>
            </g>

            <g class="w4u-fc-diamond">
              <rect x="1044" y="194" width="32" height="32" rx="7" transform="rotate(45 1060 210)" fill="url(#smoFcDiamondGrad)"/>
              <use href="#i-bolt" x="1051" y="201" width="18" height="18" class="w4u-fc-diamond-ico"/>
            </g>
          </g>

          <!-- STAGE 01: AUDIT -->
          <g class="w4u-fc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · Social Audit:&lt;/strong&gt; Review existing profiles, content, and engagement performance." tabindex="0">
            <rect class="w4u-fc-halo" x="14" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="16" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="34" y="122">Step 01</text>
            <rect x="34" y="150" width="46" height="46" rx="14" fill="#E8F3FF"/>
            <use href="#i-search" x="45" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="34" y="222">Audit</text>
            <text class="w4u-fc-desc" x="34" y="240">Review existing</text>
            <text class="w4u-fc-desc" x="34" y="254">profiles, content, and</text>
            <text class="w4u-fc-desc" x="34" y="268">engagement performance.</text>
            
            
            <circle class="w4u-fc-port" cx="222" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 02: RESEARCH -->
          <g class="w4u-fc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · Audience Research:&lt;/strong&gt; Understand customer interests, demographics, and platform preferences." tabindex="0">
            <rect class="w4u-fc-halo" x="282" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="284" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="302" y="122">Step 02</text>
            <rect x="302" y="150" width="46" height="46" rx="14" fill="#E6F6FA"/>
            <use href="#i-users" x="313" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--cyan"/>
            <text class="w4u-fc-title" x="302" y="222">Research</text>
            <text class="w4u-fc-desc" x="302" y="240">Understand customer</text>
            <text class="w4u-fc-desc" x="302" y="254">interests, demographics,</text>
            <text class="w4u-fc-desc" x="302" y="268">and platform preferences.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="284" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="490" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 03: ANALYSIS -->
          <g class="w4u-fc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · Competitor Analysis:&lt;/strong&gt; Evaluate competitor content strategies and engagement patterns." tabindex="0">
            <rect class="w4u-fc-halo" x="550" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="552" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="570" y="122">Step 03</text>
            <rect x="570" y="150" width="46" height="46" rx="14" fill="#E8F3FF"/>
            <use href="#i-chart" x="581" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="570" y="222">Analysis</text>
            <text class="w4u-fc-desc" x="570" y="240">Evaluate competitor</text>
            <text class="w4u-fc-desc" x="570" y="254">content strategies and</text>
            <text class="w4u-fc-desc" x="570" y="268">engagement patterns.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="552" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="758" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 04: OPTIMIZE -->
          <g class="w4u-fc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · Profile Optimization:&lt;/strong&gt; Improve branding, descriptions, links, and business information." tabindex="0">
            <rect class="w4u-fc-halo" x="818" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="820" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="838" y="122">Step 04</text>
            <rect x="838" y="150" width="46" height="46" rx="14" fill="#E6F6FA"/>
            <use href="#i-cursor" x="849" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--deep"/>
            <text class="w4u-fc-title" x="838" y="222">Optimize</text>
            <text class="w4u-fc-desc" x="838" y="240">Improve branding,</text>
            <text class="w4u-fc-desc" x="838" y="254">descriptions, links, and</text>
            <text class="w4u-fc-desc" x="838" y="268">business information.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="820" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="1026" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 05A (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Content Planning:&lt;/strong&gt; Develop engaging content themes and publishing schedules." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="36" width="256" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="38" width="248" height="132" rx="20"/>
            <text class="w4u-fc-stepnum" x="1118" y="66">Step 05A</text>
            <rect x="1118" y="86" width="42" height="42" rx="13" fill="#E7F7EF"/>
            <use href="#i-layers" x="1128" y="96" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--green"/>
            <text class="w4u-fc-title" x="1172" y="100">Plan</text>
            <text class="w4u-fc-desc" x="1172" y="118">Develop engaging</text>
            <text class="w4u-fc-desc" x="1172" y="131">content themes and</text>
            <text class="w4u-fc-desc" x="1172" y="144">publishing schedules.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="104" r="3.4"/>
          </g>

          <!-- STAGE 05B (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · Performance Monitoring:&lt;/strong&gt; Track audience growth, reach, engagement, and content performance." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="248" width="256" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="250" width="248" height="132" rx="20"/>
            <text class="w4u-fc-stepnum" x="1118" y="278">Step 05B</text>
            <rect x="1118" y="298" width="42" height="42" rx="13" fill="#E8F3FF"/>
            <use href="#i-bell" x="1128" y="308" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="1172" y="312">Monitor</text>
            <text class="w4u-fc-desc" x="1172" y="330">Track audience growth,</text>
            <text class="w4u-fc-desc" x="1172" y="343">reach, engagement, and</text>
            <text class="w4u-fc-desc" x="1172" y="356">content performance.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="316" r="3.4"/>
          </g>
        </svg>
      </div>

      <!-- Tablet & Mobile Vertical Flowchart -->
      <div class="w4u-fc-mobile" aria-label="Step-by-step SMO4U social media optimization process">
        <div class="w4u-mfc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · Social Audit:&lt;/strong&gt; Review existing profiles, content, and engagement performance.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-search"/></svg></span>
            <div><strong>Audit</strong><small>Review existing profiles, content, and engagement performance.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Research</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · Audience Research:&lt;/strong&gt; Understand customer interests, demographics, and platform preferences.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--cyan"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <div><strong>Research</strong><small>Understand customer interests, demographics, and platform preferences.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Analysis</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · Competitor Analysis:&lt;/strong&gt; Evaluate competitor content strategies and engagement patterns.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <div><strong>Analysis</strong><small>Evaluate competitor content strategies and engagement patterns.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Optimize</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · Profile Optimization:&lt;/strong&gt; Improve branding, descriptions, links, and business information.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--deep"><svg aria-hidden="true"><use href="#i-cursor"/></svg></span>
            <div><strong>Optimize</strong><small>Improve branding, descriptions, links, and business information.</small></div>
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
              <linearGradient id="smoMfcStrandL" x1="180" y1="0" x2="87" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#007BFF"/><stop offset="100%" stop-color="#0096C7"/>
              </linearGradient>
              <linearGradient id="smoMfcStrandR" x1="180" y1="0" x2="273" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#007BFF"/><stop offset="100%" stop-color="#0B3FA0"/>
              </linearGradient>
            </defs>
            <path d="M 180 0 V 14 Q 180 26 168 26 H 99 Q 87 26 87 38 V 49" stroke="url(#smoMfcStrandL)" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M 180 0 V 14 Q 180 26 192 26 H 261 Q 273 26 273 38 V 49" stroke="url(#smoMfcStrandR)" stroke-width="2.4" stroke-linecap="round"/>
            <circle cx="180" cy="14" r="3.2" fill="#007BFF"/>
            <polygon points="81.5,47 87,56 92.5,47" fill="#0096C7"/>
            <polygon points="267.5,47 273,56 278.5,47" fill="#0B3FA0"/>
            <circle r="3.8" fill="#0096C7"><animateMotion dur="2.3s" repeatCount="indefinite" path="M 180 0 V 14 Q 180 26 168 26 H 99 Q 87 26 87 38 V 49"/></circle>
            <circle r="3.8" fill="#0B3FA0"><animateMotion dur="2.3s" repeatCount="indefinite" path="M 180 0 V 14 Q 180 26 192 26 H 261 Q 273 26 273 38 V 49"/></circle>
          </svg>
        </div>

        <div class="w4u-mfc-branches">
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--green" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Content Planning:&lt;/strong&gt; Develop engaging content themes and publishing schedules.">
            <span class="w4u-mfc-port w4u-mfc-port--green" aria-hidden="true"></span>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--green"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
              <div><strong>Plan</strong><small>Develop engaging content themes and publishing schedules.</small></div>
            </div>
          </div>
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--blue" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · Performance Monitoring:&lt;/strong&gt; Track audience growth, reach, engagement, and content performance.">
            <span class="w4u-mfc-port w4u-mfc-port--blue" aria-hidden="true"></span>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-bell"/></svg></span>
              <div><strong>Monitor</strong><small>Track audience growth, reach, engagement, and content performance.</small></div>
            </div>
          </div>
        </div>
      </div>

      <div class="w4u-fc-statusbar" aria-live="polite">
        <span class="w4u-fc-live-dot" aria-hidden="true"></span>
        <p data-fc-caption><strong>Step-by-step SMO4U journey:</strong> Hover or tap any stage above to see how we audit your profiles, understand your buyers, build a monthly calendar, and review real engagement.</p>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 03: ADVANCED SOCIAL MEDIA OPTIMIZATION STRATEGIES — Reverse Split Showcase (#split-scale)
     ========================================================================== -->
<section class="w4u-section w4u-split w4u-split--reverse" id="split-scale" aria-labelledby="split-scale-title">
  <div class="container w4u-split-grid">
    <div class="w4u-split-copy reveal">
      <span class="eyebrow">03 · ONE VOICE, CONNECTED TO YOUR ECOSYSTEM</span>
      <h2 class="section-title" id="split-scale-title">The right format per platform, <span class="text-gradient">connected to real enquiries.</span></h2>
      <p class="section-copy">A visual reel on Instagram, a thoughtful founder story on LinkedIn, and a local community update on Facebook each speak differently — yet all of them should feel unmistakably like your brand. And because SMO4U is part of <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'home' ) ); ?>">Build4U’s 5-in-1 ecosystem</a>, you can start with social media alone today and connect <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-website4u' ) ); ?>">Website4U</a>, <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-whatsapp4u' ) ); ?>">WhatsApp4U</a>, <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>">SEO4U</a>, or <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>">Marketing4U</a> anytime.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Consistent visual identity</strong><p>Harmonised colours, fonts, and tone across every platform so buyers recognise your SME, startup, or brand instantly while scrolling.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Warm comments &amp; DM care</strong><p>Real people notice when a business replies politely. We answer common queries promptly and pass genuine buyer messages straight to your team.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Get Free Consultation <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
    </div>

    <figure class="w4u-split-figure reveal" style="--delay:80ms" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--right w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/smo4u-scale.jpg' ) ); ?>" width="960" height="720" alt="D2C brand team styling product photos and checking a cohesive social feed on mobile." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-split-badge--left w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Cohesive Brand Rhythm</strong><small>Instagram · LinkedIn · Facebook</small></div>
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
        <span class="eyebrow">04 · WHAT SMO4U COVERS</span>
        <h2 class="section-title" id="bento-title">Five practical pillars of a <span class="text-gradient">dependable social presence.</span></h2>
      </div>
      <p class="section-copy">We focus only on the two or three platforms where your real customers spend time — keeping quality high without spreading your budget thin.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-card--hero w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-social"/></svg></span>
            <span class="w4u-bento-kicker">01 · Focused Channel Strategy</span><span class="w4u-bento-pill">SMO4U</span>
          </div>
          <h3>Right-platform strategy &amp; content pillars</h3>
          <p>We map what to share each week — customer proof, product explainers, behind-the-scenes craft, and helpful buyer tips — tailored to your industry and audience.</p>
          <div class="w4u-bento-vitals" aria-hidden="true"><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Profile Clarity</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:96%"></b></i><small>Clear bio, highlights &amp; contact links.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Monthly Content Plan</span><strong>✓</strong></div><i class="w4u-bvital-bar w4u-bvital-bar--cyan"><b style="--bw:95%"></b></i><small>Carousels, reels &amp; real business stories.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Steady Publishing</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:100%"></b></i><small>Consistent rhythm approved by you.</small></div></div><div class="w4u-bento-tags"><span>Works Standalone</span><span>Organic Brand Trust</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
            <span class="w4u-bento-kicker">02 · First-Impression Polish</span>
          </div>
          <h3>Profile &amp; bio optimisation</h3>
          <p>Make sure anyone visiting your page understands what you offer, which cities you serve, and how to message or visit your website within five seconds.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Unified Bio &amp; Highlights</span><strong>✓ Included</strong></div><div><span>Matching brand look, verified contact buttons, and clean story highlights.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
            <span class="w4u-bento-kicker">03 · Calm Scheduling</span>
          </div>
          <h3>Approved monthly calendars</h3>
          <p>No more rushing for festival posts at 9 PM. Approve your upcoming month in one calm review link.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Zero Guesswork</span><strong>✓ Included</strong></div><div><span>Planned ahead for product launches, seasons, and real customer milestones.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <span class="w4u-bento-kicker">04 · Human Connection</span>
          </div>
          <h3>Comment &amp; DM engagement</h3>
          <p>Polite, prompt answers to everyday comments and messages, with warm buyer questions passed straight to your team.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Genuine Replies</span><strong>✓ Included</strong></div><div><span>Turn curious comments into calm website visits or WhatsApp chats.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">05 · 5-in-1 Ecosystem Path</span>
          </div>
          <h3>Connect social to sales anytime</h3>
          <p>Begin with SMO4U alone today, and plug in your other digital channels whenever you want deeper conversion.</p>
          <div class="w4u-bento-payload" aria-hidden="true"><code>Standalone: SMO4U brand presence</code><code>Add home: + Website4U pages</code><code>Add chat: + WhatsApp4U DM route</code><code>Add discovery: SEO4U · Marketing4U</code></div>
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
        <h2 class="section-title" id="cases-title">How SMEs, startups &amp; industries <span class="text-gradient">grow with SMO4U.</span></h2>
      </div>
      <p class="section-copy">See how real businesses fix quiet, inconsistent social feeds and turn everyday brand stories into genuine trust and enquiries.</p>
    </header>

    <div class="w4u-cases-grid reveal" style="--delay:80ms" data-coverflow="cases">
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">01 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/smo4u-case-1.svg' ) ); ?>" width="800" height="500" alt="SME moving from random festival posts to a planned monthly social calendar visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">SME · STEADY BRAND PRESENCE</span>
          <h3>Family SME moving beyond festival graphics</h3>
          <p>An established regional SME only posted generic holiday wishes, so new buyers checking their page could not tell what the company actually made.</p>
          <div class="w4u-case-tags"><span>Growing SME</span><span>Monthly calendar</span><span>Real work proof</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Months of silence broken only by festival banners made an active, trustworthy business look inactive online.<br><strong>Solution:</strong> Four clear content pillars showcasing real dispatch photos, team craft, customer FAQs, and product explainers — scheduled cleanly every month.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">02 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/smo4u-case-2.svg' ) ); ?>" width="800" height="500" alt="Startup founder LinkedIn authority and product clarity visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">STARTUP · LINKEDIN &amp; LAUNCH TRUST</span>
          <h3>Early startup building founder trust on LinkedIn</h3>
          <p>A young B2B startup wanted decision-makers and early partners to understand their vision and product progress without loud salesy hype.</p>
          <div class="w4u-case-tags"><span>Startup</span><span>LinkedIn clarity</span><span>Founder voice</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Prospects researched the founders on LinkedIn after every outreach call, finding outdated bios and zero product updates.<br><strong>Solution:</strong> Polished company and founder profiles paired with calm weekly posts sharing customer problems solved, product walkthroughs, and short learning stories.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">03 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/smo4u-case-3.svg' ) ); ?>" width="800" height="500" alt="MSME uniting mismatched social profiles and links visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">MSME · UNIFIED PROFILES</span>
          <h3>MSME fixing five mismatched social handles</h3>
          <p>A small business had old phone numbers on Facebook, no bio link on Instagram, and a different logo on YouTube — confusing local buyers.</p>
          <div class="w4u-case-tags"><span>MSME</span><span>Profile audit</span><span>Consistent look</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Customers clicked broken links or messaged an abandoned page, assuming the business had closed.<br><strong>Solution:</strong> One consistent name, logo, bio, updated location, and direct enquiry link across every active channel — started standalone with SMO4U.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">04 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/smo4u-case-4.svg' ) ); ?>" width="800" height="500" alt="Retail and D2C brand mobile-first reels and carousels visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">RETAIL &amp; D2C BRANDS</span>
          <h3>Product visuals designed for phone screens</h3>
          <p>A homegrown retail brand replaced cluttered brochure graphics with crisp mobile carousels and short reels that shoppers actually save and share.</p>
          <div class="w4u-case-tags"><span>Retail &amp; D2C</span><span>Mobile reels</span><span>DM to order</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Tiny print-catalogue text looked unreadable on smartphones, so people scrolled straight past new launches.<br><strong>Solution:</strong> Clean vertical and carousel templates focused on real product details, paired with polite DM replies guiding interested buyers to the store or WhatsApp.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">05 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/smo4u-case-5.svg' ) ); ?>" width="800" height="500" alt="Healthcare clinic calm patient-education social posts visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">HEALTHCARE &amp; CLINICS</span>
          <h3>Doctor-led health awareness families trust</h3>
          <p>A multi-specialty clinic built warm local goodwill by answering everyday patient questions through short, reassuring visual carousels.</p>
          <div class="w4u-case-tags"><span>Healthcare</span><span>Patient trust</span><span>Local reach</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Generic stock medical images felt cold and failed to show the warmth and expertise of the clinic’s actual doctors.<br><strong>Solution:</strong> Simple, doctor-approved awareness carousels, clinic walk-through clips, and clean bio highlights showing timings and appointment steps.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">06 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/smo4u-case-6.svg' ) ); ?>" width="800" height="500" alt="Education coaching academy batch launch social posts visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">EDUCATION &amp; COACHING</span>
          <h3>Consistent batch storytelling &amp; student wins</h3>
          <p>A training institute planned teaser, open-house, and admission-reminder posts weeks ahead so parents and students never missed registration dates.</p>
          <div class="w4u-case-tags"><span>Education</span><span>Batch launches</span><span>Community Q&amp;A</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> New batches were announced once on opening week with no helpful study tips or faculty introductions beforehand.<br><strong>Solution:</strong> Sequenced pre-launch tips, faculty clips, and alumni stories that kept enquiries steady and connected smoothly to counselling.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">07 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/smo4u-case-7.svg' ) ); ?>" width="800" height="500" alt="Manufacturing B2B industrial capability showcase on LinkedIn visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">MANUFACTURING &amp; B2B</span>
          <h3>Factory quality &amp; dispatch stories on LinkedIn</h3>
          <p>An industrial manufacturer showed real shop-floor precision, quality checks, and certifications to earn confidence from corporate procurement teams.</p>
          <div class="w4u-case-tags"><span>Manufacturing</span><span>B2B LinkedIn</span><span>Credibility</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Industrial buyers assumed social media did not matter, yet procurement officers checked their LinkedIn company page before approving vendor empanelment.<br><strong>Solution:</strong> Clean bi-weekly LinkedIn spotlights on machinery capacity, ISO quality processes, and completed industrial deliveries.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">08 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/smo4u-case-8.svg' ) ); ?>" width="800" height="500" alt="Interior design and hospitality visual portfolio social growth visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">INTERIORS &amp; HOSPITALITY</span>
          <h3>Visual portfolio turning saves into consultations</h3>
          <p>An interior design studio paired before-and-after project carousels with clear plain-language monthly reports showing which posts brought real enquiries.</p>
          <div class="w4u-case-tags"><span>Design &amp; stays</span><span>Saves &amp; DMs</span><span>Clear insights</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Beautiful project photos went up without stories, captions, or clear consultation links, and nobody knew which style resonated with homeowners.<br><strong>Solution:</strong> Story-led before/after grids, prompt DM hand-off, and simple monthly summaries tracking saves, profile visits, and booked calls.</p>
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
      <a class="btn btn-primary" href="#contact">Get Free Consultation<svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
      <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20see%20verified%20SMO4U%20results." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
    </div>
  </div>
</section><!-- ==========================================================================
     SECTION 06: Craft & Standards (#device-lab)
     ========================================================================== -->
<section class="w4u-section w4u-standards" id="device-lab" aria-labelledby="standards-title">
  <div class="container">
    <header class="w4u-head w4u-head--dark reveal">
      <div>
        <span class="eyebrow eyebrow--light">06 · AUTHENTIC SOCIAL STANDARDS</span>
        <h2 class="section-title section-title--light" id="standards-title">Genuine growth, <span class="w4u-cyan-grad">never fake numbers.</span></h2>
      </div>
      <p class="section-copy">Bought followers and automated spam comments hurt your reach and reputation. We build real audience trust through clean design, official tools, and warm human replies.</p>
    </header>

    <div class="w4u-standards-grid reveal" style="--delay:80ms">
      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">01 · VISUAL CARE</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Recognisable Brand Identity</h3>
        <p class="w4u-std-summary">Clean colours, readable mobile fonts, and a calm tone of voice across every post.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Shared brand kit across Instagram, LinkedIn, Facebook &amp; YouTube</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Monthly calendar reviewed and approved by you first</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Editable source templates handed over cleanly</li></ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">02 · SAFE PUBLISHING</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Official Tools Only</h3>
        <p class="w4u-std-summary">Safe scheduling through official platform tools with zero fake followers or pods.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Official Meta and LinkedIn publishing workflows</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Zero bot likes, fake followers, or risky third-party apps</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>All handles and logins remain in your business name</li></ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">03 · REAL REPLIES</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Human-First Engagement</h3>
        <p class="w4u-std-summary">Simple questions get quick answers; serious buyers get passed politely to your team.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Polite, timely replies to everyday comments and DMs</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Warm buyer enquiries routed cleanly to WhatsApp or calls</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Monthly insights explaining what brought real profile visits</li></ul>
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
        <span class="eyebrow">07 · OWNERSHIP &amp; PEACE OF MIND</span>
        <h2 class="section-title" id="hbento-title">Your profiles, your brand voice, <span class="text-gradient">always in your hands.</span></h2>
      </div>
      <p class="section-copy">Build genuine recognition across social channels without ever losing control of your handles, content files, or customer audience.</p>
    </header>

    <div class="w4u-bento-grid w4u-hbento-grid reveal" style="--delay:80ms" data-spot-group>
      <!-- Row 1, Left: Info Card -->
      <article class="w4u-bento-card w4u-hbento-info w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-shield"/></svg></span>
            <span class="w4u-bento-kicker">01 · Full Ownership</span>
          </div>
          <h3>Your handles, your audience, your creative files.</h3>
          <p>Every social account, audience insight, and editable design template stays registered in your business name — never locked behind an agency account.</p>
          <div class="w4u-hbento-metrics" aria-hidden="true">
            <div><strong>100%</strong><span>In your own name</span></div><div><strong>1 Link</strong><span>Monthly approval</span></div><div><strong>Zero</strong><span>Fake followers</span></div>
          </div>
          <ul class="w4u-hbento-checks">
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Admin ownership of all social handles stays with you</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Editable brand templates &amp; calendar sheets included</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Works standalone or paired with Website4U &amp; WhatsApp4U</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Clear monthly takeaways written in plain English</li>
          </ul>
        </div>
      </article>

      <!-- Row 1, Right: Bespoke Architectural Graphic Illustration Card -->
      <article class="w4u-bento-card w4u-hbento-graphic w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner w4u-hbento-graphic-inner">
          <div class="w4u-hbento-ghead">
            <span class="w4u-hbento-gbadge"><i></i>Live Architecture Blueprint</span>
            <span class="w4u-hbento-gmeta">Monthly Calendar → Publishing &amp; DM Hub → Enquiry</span>
          </div>
          <div class="w4u-hbento-art">
            <svg viewBox="-12 -6 692 348" role="img" aria-label="SMO4U architecture showing a social profile and content calendar connected through the SMO4U Publishing and DM Hub to Instagram and Reels, LinkedIn B2B Authority and a Human Hand-Off">
              <defs>
                <linearGradient id="smoHbCore" x1="278" y1="110" x2="394" y2="226" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#0096C7"/><stop offset="100%" stop-color="#0B3FA0"/>
                </linearGradient>
                <linearGradient id="smoHbWireIn" x1="206" y1="168" x2="278" y2="168" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#7ADFFF" stop-opacity=".55"/><stop offset="100%" stop-color="#0096C7"/>
                </linearGradient>
                <linearGradient id="smoHbWireOut" x1="394" y1="168" x2="448" y2="168" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#0096C7"/><stop offset="100%" stop-color="#00D2FF"/>
                </linearGradient>
                <radialGradient id="smoHbHalo" cx="336" cy="168" r="112" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#0096C7" stop-opacity=".32"/><stop offset="100%" stop-color="#0096C7" stop-opacity="0"/>
                </radialGradient>
              </defs>

              <g opacity=".08" stroke="#7DD3FC" stroke-width="1">
                <path d="M22 84H640M22 168H640M22 252H640"/>
                <path d="M206 28V308M336 28V308M448 28V308"/>
              </g>
              <circle cx="336" cy="168" r="110" fill="url(#smoHbHalo)"/>

              <g fill="none" stroke-linecap="round">
                <path d="M 206 168 H 278" stroke="#183B63" stroke-width="4"/>
                <path id="smoHbWireIn-path" d="M 206 168 H 278" stroke="url(#smoHbWireIn)" stroke-width="2.4"/>
                <path d="M 394 150 C 426 150, 428 75, 448 75" stroke="#183B63" stroke-width="4"/>
                <path id="smoHbWireOut-top" d="M 394 150 C 426 150, 428 75, 448 75" stroke="url(#smoHbWireOut)" stroke-width="2.3"/>
                <path d="M 394 168 H 448" stroke="#183B63" stroke-width="4"/>
                <path id="smoHbWireOut-mid" d="M 394 168 H 448" stroke="url(#smoHbWireOut)" stroke-width="2.4"/>
                <path d="M 394 186 C 426 186, 428 261, 448 261" stroke="#183B63" stroke-width="4"/>
                <path id="smoHbWireOut-bot" d="M 394 186 C 426 186, 428 261, 448 261" stroke="url(#smoHbWireOut)" stroke-width="2.3"/>
              </g>

              <circle r="4.2" fill="#7ADFFF"><animateMotion dur="1.9s" repeatCount="indefinite" path="M 206 168 H 278"/></circle>
              <circle r="4" fill="#7ADFFF"><animateMotion dur="2.2s" begin="0.15s" repeatCount="indefinite" path="M 394 150 C 426 150, 428 75, 448 75"/></circle>
              <circle r="4" fill="#00D2FF"><animateMotion dur="2.0s" begin="0.55s" repeatCount="indefinite" path="M 394 168 H 448"/></circle>
              <circle r="4" fill="#00D2FF"><animateMotion dur="2.3s" begin="0.95s" repeatCount="indefinite" path="M 394 186 C 426 186, 428 261, 448 261"/></circle>

              <!-- Left Zone: Social Profile + Content Calendar Card -->
              <g>
                <rect x="22" y="46" width="184" height="244" rx="20" fill="#0A1F3E"/>
                <rect x="22" y="46" width="184" height="32" rx="20" fill="#007BFF"/>
                <rect x="22" y="62" width="184" height="16" fill="#007BFF"/>
                <circle cx="40" cy="62" r="9" fill="#FFFFFF" opacity=".22"/>
                <rect x="55" y="56" width="74" height="12" rx="6" fill="#FFFFFF" opacity=".9"/>
                <circle cx="114" cy="118" r="24" fill="url(#smoHbCore)"/>
                <rect x="88" y="152" width="52" height="10" rx="5" fill="#FFFFFF"/>
                <rect x="96" y="170" width="36" height="7" rx="3.5" fill="#7ADFFF"/>
                <rect x="36" y="196" width="52" height="22" rx="11" fill="#00D2FF"/>
                <text x="62" y="210.5" text-anchor="middle" fill="#FFFFFF" font-family="Inter,sans-serif" font-size="8.5" font-weight="700">Follow</text>
                <rect x="96" y="196" width="52" height="22" rx="11" fill="none" stroke="#0096C7" stroke-width="1.6"/>
                <text x="122" y="210.5" text-anchor="middle" fill="#7ADFFF" font-family="Inter,sans-serif" font-size="8.5" font-weight="700">DM us</text>
                <rect x="156" y="196" width="34" height="22" rx="11" fill="#E8F3FF"/>
                <text x="173" y="210.5" text-anchor="middle" fill="#007BFF" font-family="Inter,sans-serif" font-size="8.5" font-weight="700">Link</text>
                <rect x="36" y="230" width="52" height="52" rx="12" fill="#0096C7"/>
                <rect x="96" y="230" width="52" height="52" rx="12" fill="#00D2FF"/>
                <rect x="156" y="230" width="34" height="52" rx="12" fill="#007BFF"/>
                <rect x="36" y="294" width="154" height="8" rx="4" fill="#35557F"/>
                <rect x="36" y="310" width="110" height="8" rx="4" fill="#254B7C"/>
                <text x="113" y="340" text-anchor="middle" fill="#7ADFFF" font-family="Inter,sans-serif" font-size="9" font-weight="700">This week · 4 pillars approved</text>
                <circle cx="206" cy="168" r="5" fill="#0B1F3A"/>
                <circle cx="206" cy="168" r="3.2" fill="#00D2FF"/>
              </g>

              <!-- Center Zone: Routing / Entity Core Hub -->
              <g>
                <rect x="270" y="102" width="132" height="132" rx="30" fill="#0096C7" fill-opacity=".09"/>
                <rect x="278" y="110" width="116" height="116" rx="26" fill="url(#smoHbCore)"/>
                <rect x="317" y="125" width="38" height="38" rx="12" fill="rgba(255,255,255,.2)"/>
                <use href="#i-social" x="326" y="134" width="20" height="20" color="#FFFFFF"/>
                <text x="336" y="185" text-anchor="middle" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="13" font-weight="700">Social Hub</text>
                <text x="336" y="203" text-anchor="middle" fill="#D4F1FF" font-family="Inter,sans-serif" font-size="10" font-weight="600">SMO4U · Official APIs</text>
                <circle cx="278" cy="168" r="4.8" fill="#08243E"/><circle cx="278" cy="168" r="3" fill="#0096C7"/>
                <circle cx="394" cy="150" r="3.2" fill="#0096C7"/><circle cx="394" cy="168" r="3.4" fill="#00D2FF"/><circle cx="394" cy="186" r="3.2" fill="#00D2FF"/>
              </g>

              <!-- Node: Instagram &amp; Reels -->
              <g>
                <rect x="448" y="38" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="56" width="38" height="38" rx="12" fill="#102545"/>
                <use href="#i-social" x="473" y="66" width="18" height="18" color="#7ADFFF"/>
                <text x="513" y="71" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Instagram &amp; Reels</text>
                <text x="513" y="89" fill="#9EC0E6" font-family="Inter,sans-serif" font-size="10.5">Carousels · Reels</text>
                <circle cx="448" cy="75" r="4.8" fill="#0A1E3A"/>
                <circle cx="448" cy="75" r="3" fill="#00D2FF"/>
              </g>

              <!-- Node: LinkedIn B2B -->
              <g>
                <rect x="448" y="131" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="149" width="38" height="38" rx="12" fill="#102545"/>
                <use href="#i-users" x="473" y="159" width="18" height="18" color="#7ADFFF"/>
                <text x="513" y="164" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">LinkedIn B2B</text>
                <text x="513" y="182" fill="#9EC0E6" font-family="Inter,sans-serif" font-size="10.5">Founder · Company</text>
                <circle cx="448" cy="168" r="4.8" fill="#0A1E3A"/>
                <circle cx="448" cy="168" r="3" fill="#00D2FF"/>
              </g>

              <!-- Node: Human Hand-Off -->
              <g>
                <rect x="448" y="224" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="242" width="38" height="38" rx="12" fill="#102545"/>
                <use href="#i-chart" x="473" y="252" width="18" height="18" color="#7ADFFF"/>
                <text x="513" y="257" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Warm Enquiries</text>
                <text x="513" y="275" fill="#9EC0E6" font-family="Inter,sans-serif" font-size="10.5">Website · WhatsApp · DM</text>
                <circle cx="448" cy="261" r="4.8" fill="#0A1E3A"/>
                <circle cx="448" cy="261" r="3" fill="#00D2FF"/>
              </g>
            </svg>
          </div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
            <span class="w4u-bento-kicker">02 · Easy Review</span>
          </div>
          <h3>Calm Monthly Approvals</h3>
          <p>Preview every post, caption, and date in one clean link before anything is published on your pages.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>One Review Link</span><i>→</i><b>Your Sign-Off</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
            <span class="w4u-bento-kicker">03 · Brand Kit</span>
          </div>
          <h3>Reusable Source Templates</h3>
          <p>Your team keeps clean editable templates so occasional quick office announcements always match your brand.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Editable Files</span><i>→</i><b>Cohesive Look</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">04 · Clear Insights</span>
          </div>
          <h3>Meaningful Monthly Summary</h3>
          <p>See which posts drove saves, website clicks, and real enquiries — plus what we will refine next month.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Real Engagement</span><i>→</i><b>Enquiry Growth</b></div>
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
      <h2 class="section-title" id="faq-title">Honest answers <span class="text-gradient">before you post.</span></h2>
      <p class="section-copy">Straightforward answers from <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'about' ) ); ?>">our Build4U team</a> to what Indian SMEs, startups, and brand owners ask us most about social media optimisation.</p>

      <div class="w4u-pfaq-concierge">
        <div class="w4u-pfaq-status"><i></i>SMO4U guidance desk online</div>
        <strong>Unsure which two social platforms actually fit your buyers?</strong>
        <p>Ask for a free digital presence check. We will look at your industry and customers honestly and tell you which channels deserve focus — and which ones you can safely skip.</p>
        <div class="w4u-pfaq-actions">
          <a class="btn btn-primary" href="#contact">Get Free Consultation<svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
          <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20SMO4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
        </div>
      </div>
    </aside>

    <div class="w4u-pfaq-list reveal" style="--delay:80ms" data-faq-list>
      <article class="faq w4u-pfaq-item open">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="true" aria-controls="smo-faq-answer-1">
            <span class="w4u-pfaq-num">01</span>
            <span class="w4u-pfaq-question">Can I start only with SMO4U without taking a website or other services?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="smo-faq-answer-1" aria-hidden="false">
          <div>
            <p>Yes. You can start with SMO4U completely on its own to strengthen your profiles, brand look, and monthly publishing rhythm. Whenever you decide later to launch or refresh a website, improve Google visibility, or route DMs into WhatsApp4U, everything connects cleanly inside our 5-in-1 ecosystem.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="smo-faq-answer-2">
            <span class="w4u-pfaq-num">02</span>
            <span class="w4u-pfaq-question">Which social media platforms should an SME or startup focus on first?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="smo-faq-answer-2" aria-hidden="true" inert>
          <div>
            <p>It depends on where your actual buyers spend time. For B2B SMEs, manufacturers, startups, and advisory firms, LinkedIn paired with Instagram or YouTube often works best; for clinics, retail, coaching, and local services, Instagram and Facebook usually drive the most conversations. We focus on two or three channels well rather than rushing five poorly.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="smo-faq-answer-3">
            <span class="w4u-pfaq-num">03</span>
            <span class="w4u-pfaq-question">Do we get to see and approve posts before they go live?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="smo-faq-answer-3" aria-hidden="true" inert>
          <div>
            <p>Always. Every month we share a clean content calendar with planned topics, visuals, and captions so you can request edits and approve everything comfortably before publishing.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="smo-faq-answer-4">
            <span class="w4u-pfaq-num">04</span>
            <span class="w4u-pfaq-question">How do you handle comments and direct messages from interested buyers?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="smo-faq-answer-4" aria-hidden="true" inert>
          <div>
            <p>Common questions receive friendly, prompt responses, while pricing or project enquiries are routed directly to your team — or straight into WhatsApp4U if you connect both — so no warm message sits ignored.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="smo-faq-answer-5">
            <span class="w4u-pfaq-num">05</span>
            <span class="w4u-pfaq-question">Is SMO4U organic presence or paid advertising?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="smo-faq-answer-5" aria-hidden="true" inert>
          <div>
            <p>SMO4U focuses on building strong organic presence, clean profiles, and steady brand trust. If you want paid promotion later for a specific launch or local offer, we can discuss that separately without mixing up your organic metrics.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="smo-faq-answer-6">
            <span class="w4u-pfaq-num">06</span>
            <span class="w4u-pfaq-question">Do we keep full ownership of our social accounts and creative files?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="smo-faq-answer-6" aria-hidden="true" inert>
          <div>
            <p>Yes, 100%. All social media accounts remain registered in your own name, and you keep every creative asset and editable template we build for your business.</p>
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
        <h2>Show up consistently on social media with a calm plan your buyers genuinely enjoy.</h2>
        <p>Start with SMO4U on its own for clean profiles and approved monthly calendars — and connect Website4U, WhatsApp4U, SEO4U, or Marketing4U whenever your next stage calls for them.</p>
      </div>
      <div class="w4u-launchpad-actions">
        <a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20an%20SMO4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
