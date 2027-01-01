<?php
/**
 * Template Name: Build4U Service: Website4U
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
build4u_use_page( 'services-website4u' );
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
     HERO BANNER: Website4U Hero & Connected Digital Ecosystem (.tech-hero)
     ========================================================================== -->
<section class="tech-hero tech-hero--eco" aria-labelledby="tech-title">
  <div class="container tech-hero-inner">
    <div class="tech-hero-split">
      <div class="tech-hero-copy">
        <span class="eyebrow reveal">WEBSITE4U &middot; PART OF THE 5-IN-1 ECOSYSTEM</span>
        <h1 class="tech-hero-sub reveal" id="tech-title" style="--delay:60ms">Give Your Business a Clear, Welcoming Home Online.</h1>
        <p class="tech-hero-lede reveal" style="--delay:120ms">Many good businesses lose everyday enquiries simply because visitors cannot find clear answers about what they offer. Website4U gives you a calm, mobile friendly website with pages and content prepared around your business whether you are a growing SME, a new startup, or an established industry team. Start with Website4U on its own today, and connect SEO4U, WhatsApp4U, SMO4U, or Marketing4U only when your business needs them.</p>
        <p class="tech-hero-lede tech-hero-lede--tagline reveal" style="--delay:150ms"><b>Start with what you need today. Add the rest whenever you grow.</b></p>

        <div class="tech-hero-actions reveal" style="--delay:180ms">
          <a class="btn btn-primary" href="#contact">Get Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
          <a class="btn btn-outline-light" href="#connected">See How We Build <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
        </div>
      </div>

      <div class="tech-stage tech-stage--eco reveal" style="--delay:140ms" data-eco>
        <div class="eco-section" aria-label="Connected digital ecosystem">
          <div class="controls-bar" role="region" aria-label="Interactive ecosystem controls">
            <span class="controls-hint">
              <span class="controls-hint-dot" aria-hidden="true"></span>
              Tap or click any connected solution to toggle on/off
            </span>
            <div class="preset-pills" role="group" aria-label="Quick service presets">
              <button type="button" class="preset-pill is-active" data-preset="all" aria-pressed="true">All Solutions</button>
              <button type="button" class="preset-pill" data-preset="website" aria-pressed="false">Website Only</button>
              <button type="button" class="preset-pill" data-preset="visitors" aria-pressed="false">Get More Visitors</button>
              <button type="button" class="preset-pill" data-preset="chat" aria-pressed="false">Chat &amp; Follow-Up</button>
            </div>
          </div>

          <div class="desktop-diagram-wrap">
            <svg class="ecosystem-svg" viewBox="36 44 1088 548" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Hub and spoke diagram showing Website4U as the core solution at the center connected to SEO4U, SMO4U, Marketing4U, and WhatsApp4U">
              <defs>
                <filter id="shadowSoft" x="-20%" y="-20%" width="140%" height="140%">
                  <feDropShadow dx="0" dy="8" stdDeviation="10" flood-color="#0b1626" flood-opacity="0.12" />
                </filter>
                <filter id="w4uCoreBadgeGlow" x="-30%" y="-40%" width="160%" height="180%">
                  <feDropShadow dx="0" dy="6" stdDeviation="9" flood-color="#155eea" flood-opacity="0.34" />
                </filter>
                <filter id="hubGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="16" flood-color="#0077b6" flood-opacity="0.30" />
                </filter>
                <filter id="seoGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#155eea" flood-opacity="0.24" />
                </filter>
                <filter id="smoGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#6d4aff" flood-opacity="0.24" />
                </filter>
                <filter id="mktGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#ea580c" flood-opacity="0.24" />
                </filter>
                <filter id="waGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#16a34a" flood-opacity="0.24" />
                </filter>

                <linearGradient id="gradCorePill" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0b3fa0" />
                  <stop offset="55%" stop-color="#155eea" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="gradHub" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0b3fa0" />
                  <stop offset="52%" stop-color="#0077b6" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="gradSeo" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0096c7" />
                  <stop offset="100%" stop-color="#155eea" />
                </linearGradient>
                <linearGradient id="gradSmo" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#8b5cf6" />
                  <stop offset="100%" stop-color="#6d4aff" />
                </linearGradient>
                <linearGradient id="gradMkt" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#fb923c" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>
                <linearGradient id="gradWa" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#25d366" />
                  <stop offset="100%" stop-color="#128c7e" />
                </linearGradient>

                <linearGradient id="arrowSeo" x1="366" y1="155" x2="492" y2="215" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#38bdf8" />
                  <stop offset="100%" stop-color="#155eea" />
                </linearGradient>
                <linearGradient id="arrowSmo" x1="794" y1="155" x2="668" y2="215" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#a78bfa" />
                  <stop offset="100%" stop-color="#6d4aff" />
                </linearGradient>
                <linearGradient id="arrowMktIn" x1="304" y1="404" x2="456" y2="334" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#fdba74" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>
                <linearGradient id="arrowMktOut" x1="484" y1="394" x2="376" y2="472" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#fb923c" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>
                <linearGradient id="arrowWaIn" x1="856" y1="404" x2="704" y2="334" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#25d366" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="arrowWaOut" x1="676" y1="394" x2="784" y2="472" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#0096c7" />
                  <stop offset="100%" stop-color="#128c7e" />
                </linearGradient>

                <marker id="headSeo" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#155eea" />
                </marker>
                <marker id="headSmo" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#6d4aff" />
                </marker>
                <marker id="headMkt" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#ea580c" />
                </marker>
                <marker id="headWaGreen" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#128c7e" />
                </marker>
                <marker id="headWaTeal" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#0096c7" />
                </marker>
                <marker id="headGray" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="5" markerHeight="5" orient="auto">
                  <path d="M1,1 L9,5 L1,9 Z" fill="#94a3b8" />
                </marker>
              </defs>

              <!-- Arrow: SEO4U -> Website4U -->
              <g class="svg-arrow-group" id="arrow-seo">
                <path id="path-seo" class="arrow-stroke" d="M 366 155 L 418 155 Q 448 155 466 180 L 492 215" stroke="url(#arrowSeo)" stroke-width="11" stroke-linecap="round" marker-end="url(#headSeo)" />
                <circle class="flow-dot" r="4.2" fill="#ffffff" opacity="0.96">
                  <animateMotion dur="2.5s" repeatCount="indefinite">
                    <mpath href="#path-seo" />
                  </animateMotion>
                </circle>
                <text x="412" y="216" text-anchor="middle" class="svg-arrow-label">Brings search</text>
                <text x="412" y="234" text-anchor="middle" class="svg-arrow-label">visitors</text>
              </g>

              <!-- Arrow: SMO4U -> Website4U -->
              <g class="svg-arrow-group" id="arrow-smo">
                <path id="path-smo" class="arrow-stroke" d="M 794 155 L 742 155 Q 712 155 694 180 L 668 215" stroke="url(#arrowSmo)" stroke-width="11" stroke-linecap="round" marker-end="url(#headSmo)" />
                <circle class="flow-dot" r="4.2" fill="#ffffff" opacity="0.96">
                  <animateMotion dur="2.7s" repeatCount="indefinite">
                    <mpath href="#path-smo" />
                  </animateMotion>
                </circle>
                <text x="748" y="216" text-anchor="middle" class="svg-arrow-label">Sends social</text>
                <text x="748" y="234" text-anchor="middle" class="svg-arrow-label">visitors</text>
              </g>

              <!-- Arrow: Website4U <-> Marketing4U -->
              <g class="svg-arrow-group" id="arrow-mkt">
                <path id="path-mkt-in" class="arrow-stroke" d="M 304 404 L 304 366 Q 304 334 338 334 L 456 334" stroke="url(#arrowMktIn)" stroke-width="10" stroke-linecap="round" marker-end="url(#headMkt)" />
                <path id="path-mkt-out" class="arrow-stroke" d="M 484 394 L 448 446 Q 430 472 398 472 L 376 472" stroke="url(#arrowMktOut)" stroke-width="10" stroke-linecap="round" marker-end="url(#headMkt)" />
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.8s" repeatCount="indefinite">
                    <mpath href="#path-mkt-in" />
                  </animateMotion>
                </circle>
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.8s" begin="1.4s" repeatCount="indefinite">
                    <mpath href="#path-mkt-out" />
                  </animateMotion>
                </circle>
                <text x="415" y="388" text-anchor="middle" class="svg-arrow-label">Follow-up &amp;</text>
                <text x="415" y="406" text-anchor="middle" class="svg-arrow-label">repeat sales</text>
              </g>

              <!-- Arrow: Website4U <-> WhatsApp4U -->
              <g class="svg-arrow-group" id="arrow-wa">
                <path id="path-wa-in" class="arrow-stroke" d="M 856 404 L 856 366 Q 856 334 822 334 L 704 334" stroke="url(#arrowWaIn)" stroke-width="10" stroke-linecap="round" marker-end="url(#headWaTeal)" />
                <path id="path-wa-out" class="arrow-stroke" d="M 676 394 L 712 446 Q 730 472 762 472 L 784 472" stroke="url(#arrowWaOut)" stroke-width="10" stroke-linecap="round" marker-end="url(#headWaGreen)" />
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.7s" repeatCount="indefinite">
                    <mpath href="#path-wa-in" />
                  </animateMotion>
                </circle>
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.7s" begin="1.35s" repeatCount="indefinite">
                    <mpath href="#path-wa-out" />
                  </animateMotion>
                </circle>
                <text x="745" y="388" text-anchor="middle" class="svg-arrow-label">Instant chat</text>
                <text x="745" y="406" text-anchor="middle" class="svg-arrow-label">&amp; support</text>
              </g>

              <!-- CENTRAL CORE HUB: Website4U (Core Solution Highlighted) -->
              <g id="hub-website">
                <circle cx="580" cy="306" r="122" fill="none" stroke="#bae6fd" stroke-width="1.6" opacity="0.85" />
                <circle class="hub-pulse-ring" cx="580" cy="306" r="110" fill="#dbeafe" fill-opacity="0.45" stroke="#0096c7" stroke-opacity="0.28" stroke-width="1.6" />

                <!-- Prominent Highlighted CORE SOLUTION Pill (No Star) -->
                <g filter="url(#w4uCoreBadgeGlow)">
                  <rect x="486" y="144" width="188" height="32" rx="16" fill="url(#gradCorePill)" stroke="#7dd3fc" stroke-width="1.4" />
                  <text x="580" y="165" text-anchor="middle" class="svg-core-pill-text">CORE SOLUTION</text>
                </g>

                <circle cx="580" cy="306" r="96" fill="url(#gradHub)" filter="url(#hubGlow)" />
                <circle cx="580" cy="306" r="86" fill="none" stroke="#7dd3fc" stroke-opacity="0.48" stroke-width="1.5" stroke-dasharray="14 8" />
                <circle cx="580" cy="220" r="3.5" fill="#7dd3fc" />
                <circle cx="666" cy="306" r="3.5" fill="#7dd3fc" />
                <circle cx="494" cy="306" r="3.5" fill="#7dd3fc" />

                <g transform="translate(514, 254)">
                  <rect x="0" y="0" width="132" height="104" rx="10" fill="#ffffff" stroke="#0b1626" stroke-width="1.5" />
                  <path d="M0 10 C0 4.5 4.5 0 10 0 H122 C127.5 0 132 4.5 132 10 V18 H0 Z" fill="#dbeafe" />
                  <circle cx="11" cy="9" r="2.8" fill="#ef4444" />
                  <circle cx="20" cy="9" r="2.8" fill="#f59e0b" />
                  <circle cx="29" cy="9" r="2.8" fill="#22c55e" />
                  <rect x="42" y="5.5" width="76" height="7" rx="3.5" fill="#ffffff" />
                  <rect x="10" y="26" width="112" height="36" rx="5" fill="#0b3fa0" />
                  <rect x="18" y="34" width="44" height="5" rx="2.5" fill="#38bdf8" />
                  <rect x="18" y="44" width="32" height="3.5" rx="1.75" fill="#bfdbfe" />
                  <rect x="18" y="51" width="24" height="3.5" rx="1.75" fill="#93c5fd" />
                  <rect x="74" y="32" width="40" height="24" rx="4" fill="#e0f2fe" />
                  <path d="M78 52 L88 41 L96 48 L104 39 L110 52 Z" fill="#0096c7" />
                  <rect x="10" y="69" width="34" height="26" rx="4" fill="#eff6ff" />
                  <circle cx="27" cy="78" r="4.5" fill="#155eea" />
                  <rect x="16" y="86" width="22" height="3" rx="1.5" fill="#94a3b8" />
                  <rect x="49" y="69" width="34" height="26" rx="4" fill="#f5f3ff" />
                  <circle cx="66" cy="78" r="4.5" fill="#6d4aff" />
                  <rect x="55" y="86" width="22" height="3" rx="1.5" fill="#94a3b8" />
                  <rect x="88" y="69" width="34" height="26" rx="4" fill="#ecfdf5" />
                  <circle cx="105" cy="78" r="4.5" fill="#16a34a" />
                  <rect x="94" y="86" width="22" height="3" rx="1.5" fill="#94a3b8" />
                </g>

                <rect x="506" y="416" width="148" height="36" rx="18" fill="url(#gradHub)" filter="url(#shadowSoft)" />
                <text x="580" y="440" text-anchor="middle" class="svg-pill-text">Website4U</text>

                <text x="580" y="474" text-anchor="middle" class="svg-subhead">YOUR HOME BASE</text>
                <text x="580" y="495" text-anchor="middle" class="svg-body">Your online shopfront where</text>
                <text x="580" y="514" text-anchor="middle" class="svg-body">people learn about you and</text>
                <text x="580" y="533" text-anchor="middle" class="svg-body">take action.</text>
              </g>

              <!-- SPOKE 1: SEO4U -->
              <g class="svg-service-group" id="node-seo" data-service="seo" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle SEO4U">
                <path d="M 192 68 Q 238 68 258 96" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#headGray)" />
                <circle cx="84" cy="68" r="8.5" fill="#64748b" />
                <path d="M 84 64 V 72 M 80 68 H 88" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="98" y="73" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="300" cy="158" r="66" fill="#ffffff" stroke="url(#gradSeo)" stroke-width="4" filter="url(#seoGlow)" />
                  <circle cx="300" cy="158" r="57" fill="#eff6ff" stroke="#38bdf8" stroke-width="2" />
                  <g transform="translate(264, 126)">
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

                <rect x="118" y="100" width="100" height="32" rx="16" fill="url(#gradSeo)" />
                <text x="168" y="122" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">SEO4U</text>
                <text x="218" y="152" text-anchor="end" class="svg-subhead">GET FOUND ON</text>
                <text x="218" y="170" text-anchor="end" class="svg-subhead">GOOGLE</text>
                <text x="218" y="191" text-anchor="end" class="svg-body">Brings people who are</text>
                <text x="218" y="209" text-anchor="end" class="svg-body">already searching for</text>
                <text x="218" y="227" text-anchor="end" class="svg-body">what you sell.</text>
              </g>

              <!-- SPOKE 2: SMO4U -->
              <g class="svg-service-group" id="node-smo" data-service="smo" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle SMO4U">
                <path d="M 968 68 Q 922 68 902 96" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#headGray)" />
                <circle cx="984" cy="68" r="8.5" fill="#64748b" />
                <path d="M 984 64 V 72 M 980 68 H 988" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="998" y="73" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="860" cy="158" r="66" fill="#ffffff" stroke="url(#gradSmo)" stroke-width="4" filter="url(#smoGlow)" />
                  <circle cx="860" cy="158" r="57" fill="#f5f3ff" stroke="#a78bfa" stroke-width="2" />
                  <g transform="translate(820, 120)">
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

                <rect x="942" y="100" width="102" height="32" rx="16" fill="url(#gradSmo)" />
                <text x="993" y="122" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">SMO4U</text>
                <text x="942" y="152" text-anchor="start" class="svg-subhead">GROW ON SOCIAL</text>
                <text x="942" y="170" text-anchor="start" class="svg-subhead">MEDIA</text>
                <text x="942" y="191" text-anchor="start" class="svg-body">Builds your brand</text>
                <text x="942" y="209" text-anchor="start" class="svg-body">on social and sends</text>
                <text x="942" y="227" text-anchor="start" class="svg-body">people to your site.</text>
              </g>

              <!-- SPOKE 3: Marketing4U -->
              <g class="svg-service-group" id="node-mkt" data-service="mkt" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle Marketing4U">
                <path d="M 192 382 Q 238 382 258 410" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#headGray)" />
                <circle cx="84" cy="382" r="8.5" fill="#64748b" />
                <path d="M 84 378 V 386 M 80 382 H 88" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="98" y="387" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="300" cy="472" r="66" fill="#ffffff" stroke="url(#gradMkt)" stroke-width="4" filter="url(#mktGlow)" />
                  <circle cx="300" cy="472" r="57" fill="#fff7ed" stroke="#fb923c" stroke-width="2" />
                  <g transform="translate(262, 434)">
                    <path d="M8 22 H40 L29 40 V54 L19 50 V40 Z" fill="#ea580c" stroke="#7c2d12" stroke-width="1.6" stroke-linejoin="round" />
                    <circle cx="24" cy="62" r="7.5" fill="#fbbf24" stroke="#7c2d12" stroke-width="1.4" />
                    <path d="M20.8 62 L23.1 64.3 L27.5 59.8" stroke="#7c2d12" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                    <rect x="44" y="14" width="24" height="17" rx="3" fill="#ffffff" stroke="#7c2d12" stroke-width="1.5" />
                    <path d="M45 16 L56 24 L67 16" stroke="#ea580c" stroke-width="1.6" fill="none" />
                    <circle cx="56" cy="52" r="13" fill="#ffffff" stroke="#ea580c" stroke-width="2" />
                    <path d="M51 50 A6 6 0 0 1 61 49 M61 54 A6 6 0 0 1 51 55" stroke="#ea580c" stroke-width="2" stroke-linecap="round" fill="none" />
                  </g>
                </g>

                <rect x="78" y="414" width="140" height="32" rx="16" fill="url(#gradMkt)" />
                <text x="148" y="436" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">Marketing4U</text>
                <text x="218" y="466" text-anchor="end" class="svg-subhead">BRING CUSTOMERS</text>
                <text x="218" y="484" text-anchor="end" class="svg-subhead">BACK</text>
                <text x="218" y="505" text-anchor="end" class="svg-body">Sends timely follow-ups</text>
                <text x="218" y="523" text-anchor="end" class="svg-body">and offers so visitors</text>
                <text x="218" y="541" text-anchor="end" class="svg-body">become repeat buyers.</text>
              </g>

              <!-- SPOKE 4: WhatsApp4U -->
              <g class="svg-service-group" id="node-wa" data-service="wa" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle WhatsApp4U">
                <path d="M 968 382 Q 922 382 902 410" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#headGray)" />
                <circle cx="984" cy="382" r="8.5" fill="#64748b" />
                <path d="M 984 378 V 386 M 980 382 H 988" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="998" y="387" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="860" cy="472" r="66" fill="#ffffff" stroke="url(#gradWa)" stroke-width="4" filter="url(#waGlow)" />
                  <circle cx="860" cy="472" r="57" fill="#ecfdf5" stroke="#25d366" stroke-width="2" />
                  <g transform="translate(822, 430)">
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

                <rect x="942" y="414" width="140" height="32" rx="16" fill="url(#gradWa)" />
                <text x="1012" y="436" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">WhatsApp4U</text>
                <text x="942" y="466" text-anchor="start" class="svg-subhead">CHAT &amp; CLOSE</text>
                <text x="942" y="484" text-anchor="start" class="svg-subhead">FASTER</text>
                <text x="942" y="505" text-anchor="start" class="svg-body">Lets visitors message</text>
                <text x="942" y="523" text-anchor="start" class="svg-body">you on WhatsApp for</text>
                <text x="942" y="541" text-anchor="start" class="svg-body">quick help &amp; support.</text>
              </g>
            </svg>
          </div>

          <!-- ================================================================
               MOBILE BUSINESS ECOSYSTEM ILLUSTRATION (<= 820px)
               ================================================================ -->
          <div class="w4u-meco-card" aria-label="Website4U Business Ecosystem — Your all-in-one growth engine">
            <div class="w4u-meco-head">
              <strong class="w4u-meco-title">WEBSITE4U &bull; BUSINESS ECOSYSTEM</strong>
              <span class="w4u-meco-sub">YOUR ALL-IN-ONE GROWTH ENGINE</span>
            </div>

            <div class="w4u-meco-stage">
              <svg class="w4u-meco-svg" viewBox="0 0 540 944" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Website4U Business Ecosystem diagram showing SEO4U and SMO4U sending visitors into Website4U Core Solution, connected with Marketing4U and WhatsApp4U">
                <defs>
                  <filter id="wmShadowSoft" x="-20%" y="-20%" width="140%" height="140%">
                    <feDropShadow dx="0" dy="6" stdDeviation="8" flood-color="#0b1626" flood-opacity="0.14" />
                  </filter>
                  <filter id="wmCoreGlow" x="-25%" y="-35%" width="150%" height="170%">
                    <feDropShadow dx="0" dy="5" stdDeviation="8" flood-color="#155eea" flood-opacity="0.32" />
                  </filter>
                  <filter id="wmHubGlow" x="-25%" y="-25%" width="150%" height="150%">
                    <feDropShadow dx="0" dy="8" stdDeviation="14" flood-color="#0077b6" flood-opacity="0.28" />
                  </filter>
                  <filter id="wmNodeShadow" x="-25%" y="-25%" width="150%" height="150%">
                    <feDropShadow dx="0" dy="6" stdDeviation="9" flood-color="#0b1626" flood-opacity="0.11" />
                  </filter>

                  <linearGradient id="wmGradCore" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#155eea" />
                    <stop offset="100%" stop-color="#0284c7" />
                  </linearGradient>
                  <linearGradient id="wmGradHub" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0b3fa0" />
                    <stop offset="52%" stop-color="#0077b6" />
                    <stop offset="100%" stop-color="#0096c7" />
                  </linearGradient>
                  <linearGradient id="wmGradHubPill" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0b3fa0" />
                    <stop offset="100%" stop-color="#1d6fd8" />
                  </linearGradient>
                  <linearGradient id="wmGradSeo" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#1d8cd8" />
                    <stop offset="100%" stop-color="#155eea" />
                  </linearGradient>
                  <linearGradient id="wmGradSmo" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#8b5cf6" />
                    <stop offset="100%" stop-color="#6d4aff" />
                  </linearGradient>
                  <linearGradient id="wmGradMkt" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#fb923c" />
                    <stop offset="100%" stop-color="#ea580c" />
                  </linearGradient>
                  <linearGradient id="wmGradWa" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#34d399" />
                    <stop offset="100%" stop-color="#16a34a" />
                  </linearGradient>

                  <linearGradient id="wmArrowSeo" x1="180" y1="152" x2="248" y2="318" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#38bdf8" />
                    <stop offset="100%" stop-color="#155eea" />
                  </linearGradient>
                  <linearGradient id="wmArrowSmo" x1="360" y1="152" x2="292" y2="318" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#a78bfa" />
                    <stop offset="100%" stop-color="#6d4aff" />
                  </linearGradient>
                  <linearGradient id="wmArrowMktUp" x1="118" y1="664" x2="174" y2="520" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#fb923c" />
                    <stop offset="100%" stop-color="#ea580c" />
                  </linearGradient>
                  <linearGradient id="wmArrowMktDown" x1="248" y1="646" x2="192" y2="724" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#fb923c" />
                    <stop offset="100%" stop-color="#ea580c" />
                  </linearGradient>
                  <linearGradient id="wmArrowWaUp" x1="422" y1="664" x2="366" y2="520" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#34d399" />
                    <stop offset="100%" stop-color="#0d9488" />
                  </linearGradient>
                  <linearGradient id="wmArrowWaDown" x1="292" y1="646" x2="348" y2="724" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#0096c7" />
                    <stop offset="100%" stop-color="#0d9488" />
                  </linearGradient>

                  <marker id="wmHeadSeo" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#155eea" />
                  </marker>
                  <marker id="wmHeadSmo" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#6d4aff" />
                  </marker>
                  <marker id="wmHeadMkt" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#ea580c" />
                  </marker>
                  <marker id="wmHeadWa" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#0d9488" />
                  </marker>
                  <marker id="wmHeadGray" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="4.6" markerHeight="4.6" orient="auto">
                    <path d="M1,1 L9,5 L1,9 Z" fill="#94a3b8" />
                  </marker>
                </defs>

                <!-- UPPER FLOW ARROWS: SEO4U & SMO4U -> CORE SOLUTION -->
                <g class="wm-arrow-group">
                  <path id="wmPathSeo" d="M 178 152 L 222 152 Q 248 152 248 178 L 248 310" stroke="url(#wmArrowSeo)" stroke-width="10" stroke-linecap="round" marker-end="url(#wmHeadSeo)" />
                  <circle class="wm-flow-dot" r="3.8" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.6s" repeatCount="indefinite">
                      <mpath href="#wmPathSeo" />
                    </animateMotion>
                  </circle>
                  <text x="214" y="192" text-anchor="middle" class="wm-arrow-label">Brings</text>
                  <text x="214" y="208" text-anchor="middle" class="wm-arrow-label">search</text>
                  <text x="214" y="224" text-anchor="middle" class="wm-arrow-label">visitors</text>
                </g>

                <g class="wm-arrow-group">
                  <path id="wmPathSmo" d="M 362 152 L 318 152 Q 292 152 292 178 L 292 310" stroke="url(#wmArrowSmo)" stroke-width="10" stroke-linecap="round" marker-end="url(#wmHeadSmo)" />
                  <circle class="wm-flow-dot" r="3.8" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.8s" repeatCount="indefinite">
                      <mpath href="#wmPathSmo" />
                    </animateMotion>
                  </circle>
                  <text x="326" y="192" text-anchor="middle" class="wm-arrow-label">Sends</text>
                  <text x="326" y="208" text-anchor="middle" class="wm-arrow-label">social</text>
                  <text x="326" y="224" text-anchor="middle" class="wm-arrow-label">visitors</text>
                </g>

                <!-- LOWER FLOW ARROWS: Website4U <-> Marketing4U & WhatsApp4U -->
                <g class="wm-arrow-group">
                  <path id="wmPathMktUp" d="M 118 664 L 118 576 Q 118 544 150 530 L 166 523" stroke="url(#wmArrowMktUp)" stroke-width="10" stroke-linecap="round" marker-end="url(#wmHeadMkt)" />
                  <path id="wmPathMktDown" d="M 248 646 L 248 698 Q 248 724 222 724 L 202 724" stroke="url(#wmArrowMktDown)" stroke-width="10" stroke-linecap="round" marker-end="url(#wmHeadMkt)" />
                  <circle class="wm-flow-dot" r="3.6" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.8s" repeatCount="indefinite">
                      <mpath href="#wmPathMktUp" />
                    </animateMotion>
                  </circle>
                  <circle class="wm-flow-dot" r="3.6" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.8s" begin="1.4s" repeatCount="indefinite">
                      <mpath href="#wmPathMktDown" />
                    </animateMotion>
                  </circle>
                  <text x="202" y="668" text-anchor="middle" class="wm-arrow-label">Follow-up &amp;</text>
                  <text x="202" y="684" text-anchor="middle" class="wm-arrow-label">repeat sales</text>
                </g>

                <g class="wm-arrow-group">
                  <path id="wmPathWaUp" d="M 422 664 L 422 576 Q 422 544 390 530 L 374 523" stroke="url(#wmArrowWaUp)" stroke-width="10" stroke-linecap="round" marker-end="url(#wmHeadWa)" />
                  <path id="wmPathWaDown" d="M 292 646 L 292 698 Q 292 724 318 724 L 338 724" stroke="url(#wmArrowWaDown)" stroke-width="10" stroke-linecap="round" marker-end="url(#wmHeadWa)" />
                  <circle class="wm-flow-dot" r="3.6" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.7s" repeatCount="indefinite">
                      <mpath href="#wmPathWaUp" />
                    </animateMotion>
                  </circle>
                  <circle class="wm-flow-dot" r="3.6" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.7s" begin="1.35s" repeatCount="indefinite">
                      <mpath href="#wmPathWaDown" />
                    </animateMotion>
                  </circle>
                  <text x="338" y="668" text-anchor="middle" class="wm-arrow-label">Instant chat</text>
                  <text x="338" y="684" text-anchor="middle" class="wm-arrow-label">&amp; support</text>
                </g>

                <!-- CENTER HUB: CORE SOLUTION — Website4U -->
                <g id="wm-hub-website">
                  <circle cx="270" cy="456" r="95" fill="none" stroke="#bae6fd" stroke-width="1.5" opacity="0.88" />
                  <circle cx="270" cy="456" r="86" fill="#dbeafe" fill-opacity="0.46" stroke="#0096c7" stroke-opacity="0.28" stroke-width="1.5" />

                  <g filter="url(#wmCoreGlow)">
                    <rect x="178" y="334" width="184" height="34" rx="17" fill="url(#wmGradCore)" />
                    <text x="270" y="356.5" text-anchor="middle" class="wm-core-pill-text">CORE SOLUTION</text>
                  </g>

                  <circle cx="270" cy="456" r="76" fill="url(#wmGradHub)" filter="url(#wmHubGlow)" />
                  <circle cx="270" cy="456" r="67" fill="none" stroke="#7dd3fc" stroke-opacity="0.52" stroke-width="1.4" stroke-dasharray="11 7" />
                  <circle cx="203" cy="456" r="3.2" fill="#7dd3fc" />
                  <circle cx="337" cy="456" r="3.2" fill="#7dd3fc" />

                  <!-- Browser shopfront illustration inside hub -->
                  <g transform="translate(217, 415)">
                    <rect x="0" y="0" width="106" height="82" rx="8" fill="#ffffff" stroke="#0b1626" stroke-width="1.4" />
                    <path d="M0 8 C0 3.6 3.6 0 8 0 H98 C102.4 0 106 3.6 106 8 V15 H0 Z" fill="#e2eefb" />
                    <circle cx="9" cy="7.5" r="2.3" fill="#ef4444" />
                    <circle cx="16.5" cy="7.5" r="2.3" fill="#f59e0b" />
                    <circle cx="24" cy="7.5" r="2.3" fill="#22c55e" />
                    <rect x="34" y="4.8" width="60" height="5.5" rx="2.75" fill="#ffffff" />
                    <rect x="8" y="21" width="90" height="30" rx="4.5" fill="#0b3fa0" />
                    <rect x="14" y="27.5" width="35" height="4.2" rx="2.1" fill="#38bdf8" />
                    <rect x="14" y="35.5" width="26" height="3" rx="1.5" fill="#bfdbfe" />
                    <rect x="14" y="41.5" width="20" height="3" rx="1.5" fill="#93c5fd" />
                    <rect x="59" y="25.5" width="33" height="21" rx="3.5" fill="#e0f2fe" />
                    <path d="M62 43 L70.5 33.5 L77 39.5 L83.5 31.5 L89 43 Z" fill="#0096c7" />
                    <rect x="8" y="56" width="27" height="20" rx="3.5" fill="#eff6ff" />
                    <circle cx="21.5" cy="63" r="3.6" fill="#155eea" />
                    <rect x="13" y="69.5" width="17" height="2.6" rx="1.3" fill="#94a3b8" />
                    <rect x="39.5" y="56" width="27" height="20" rx="3.5" fill="#f5f3ff" />
                    <circle cx="53" cy="63" r="3.6" fill="#6d4aff" />
                    <rect x="44.5" y="69.5" width="17" height="2.6" rx="1.3" fill="#94a3b8" />
                    <rect x="71" y="56" width="27" height="20" rx="3.5" fill="#ecfdf5" />
                    <circle cx="84.5" cy="63" r="3.6" fill="#16a34a" />
                    <rect x="76" y="69.5" width="17" height="2.6" rx="1.3" fill="#94a3b8" />
                  </g>

                  <rect x="200" y="518" width="140" height="34" rx="17" fill="url(#wmGradHubPill)" filter="url(#wmShadowSoft)" />
                  <text x="270" y="540.5" text-anchor="middle" class="wm-pill-text wm-pill-text--lg">Website4U</text>

                  <text x="270" y="575" text-anchor="middle" class="wm-subhead">YOUR HOME BASE</text>
                  <text x="270" y="595" text-anchor="middle" class="wm-body">Your online shopfront where</text>
                  <text x="270" y="612" text-anchor="middle" class="wm-body">people learn about you and</text>
                  <text x="270" y="629" text-anchor="middle" class="wm-body">take action.</text>
                </g>

                <!-- TOP-LEFT SPOKE: SEO4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>" aria-label="Explore SEO4U — Get found on Google">
                  <g id="wm-node-seo">
                    <circle cx="42" cy="26" r="9" fill="#5b708b" />
                    <path d="M 42 22 V 30 M 38 26 H 46" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <text x="56" y="31" class="wm-add-text">Add anytime</text>
                    <path d="M 42 40 Q 44 62 64 66" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4" fill="none" marker-end="url(#wmHeadGray)" />

                    <rect x="70" y="50" width="96" height="32" rx="16" fill="url(#wmGradSeo)" filter="url(#wmShadowSoft)" />
                    <text x="118" y="71.5" text-anchor="middle" class="wm-pill-text">SEO4U</text>

                    <g class="wm-medallion">
                      <circle cx="118" cy="152" r="62" fill="#ffffff" stroke="url(#wmGradSeo)" stroke-width="3.6" filter="url(#wmNodeShadow)" />
                      <circle cx="118" cy="152" r="53" fill="#eff6ff" stroke="#38bdf8" stroke-width="1.8" />
                      <g transform="translate(84, 122)">
                        <rect x="4" y="4" width="58" height="44" rx="5" fill="#ffffff" stroke="#0b3fa0" stroke-width="1.6" />
                        <rect x="4" y="4" width="58" height="10.5" rx="4" fill="#0096c7" />
                        <rect x="10" y="20" width="46" height="7.5" rx="3" fill="#f1f5f9" stroke="#155eea" stroke-width="1" />
                        <rect x="38" y="42" width="6" height="13" rx="1.5" fill="#f59e0b" />
                        <rect x="47" y="36" width="6" height="19" rx="1.5" fill="#22c55e" />
                        <rect x="56" y="29" width="6" height="26" rx="1.5" fill="#155eea" />
                        <path d="M 36 40 L 47 30 L 54 33 L 64 21" stroke="#0b3fa0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                        <circle cx="20" cy="37" r="10.5" fill="#dbeafe" fill-opacity="0.92" stroke="#0b3fa0" stroke-width="2.1" />
                        <line x1="12.5" y1="44.5" x2="4" y2="53" stroke="#0b3fa0" stroke-width="3.3" stroke-linecap="round" />
                      </g>
                    </g>

                    <text x="118" y="238" text-anchor="middle" class="wm-subhead">GET FOUND ON</text>
                    <text x="118" y="256" text-anchor="middle" class="wm-subhead">GOOGLE</text>
                    <text x="118" y="276" text-anchor="middle" class="wm-body">Brings people already</text>
                    <text x="118" y="293" text-anchor="middle" class="wm-body">searching for what</text>
                    <text x="118" y="310" text-anchor="middle" class="wm-body">you sell.</text>
                  </g>
                </a>

                <!-- TOP-RIGHT SPOKE: SMO4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-smo4u' ) ); ?>" aria-label="Explore SMO4U — Grow on social media">
                  <g id="wm-node-smo">
                    <circle cx="404" cy="26" r="9" fill="#5b708b" />
                    <path d="M 404 22 V 30 M 400 26 H 408" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <text x="418" y="31" class="wm-add-text">Add anytime</text>
                    <path d="M 498 40 Q 496 62 476 66" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4" fill="none" marker-end="url(#wmHeadGray)" />

                    <rect x="373" y="50" width="98" height="32" rx="16" fill="url(#wmGradSmo)" filter="url(#wmShadowSoft)" />
                    <text x="422" y="71.5" text-anchor="middle" class="wm-pill-text">SMO4U</text>

                    <g class="wm-medallion">
                      <circle cx="422" cy="152" r="62" fill="#ffffff" stroke="url(#wmGradSmo)" stroke-width="3.6" filter="url(#wmNodeShadow)" />
                      <circle cx="422" cy="152" r="53" fill="#f5f3ff" stroke="#a78bfa" stroke-width="1.8" />
                      <g transform="translate(384, 115)">
                        <rect x="6" y="10" width="17" height="14" rx="3.5" fill="#0096c7" />
                        <path d="M11.5 17.5 L14.2 20.2 L19 13.8" stroke="#ffffff" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                        <rect x="30" y="2" width="17" height="14" rx="3.5" fill="#f43f5e" />
                        <circle cx="38.5" cy="9" r="2.8" fill="#ffffff" />
                        <rect x="54" y="10" width="17" height="14" rx="3.5" fill="#6d4aff" />
                        <path d="M58.5 17 H66.5" stroke="#ffffff" stroke-width="1.7" stroke-linecap="round" />
                        <path d="M23 36 L50 25 V48 L23 40 Z" fill="#ffffff" stroke="#4c1d95" stroke-width="1.7" stroke-linejoin="round" />
                        <rect x="27" y="40" width="5.5" height="10.5" rx="2" fill="#6d4aff" />
                        <circle cx="23" cy="58" r="5.5" fill="#a78bfa" />
                        <circle cx="38.5" cy="56" r="6.5" fill="#6d4aff" />
                        <circle cx="54" cy="58" r="5.5" fill="#a78bfa" />
                        <path d="M14.5 70 Q23 62.5 31.5 70" fill="#a78bfa" />
                        <path d="M29 71 Q38.5 62.5 48 71" fill="#6d4aff" />
                        <path d="M45.5 70 Q54 62.5 62.5 70" fill="#a78bfa" />
                      </g>
                    </g>

                    <text x="422" y="238" text-anchor="middle" class="wm-subhead">GROW ON</text>
                    <text x="422" y="256" text-anchor="middle" class="wm-subhead">SOCIAL MEDIA</text>
                    <text x="422" y="276" text-anchor="middle" class="wm-body">Builds your brand on</text>
                    <text x="422" y="293" text-anchor="middle" class="wm-body">social and sends</text>
                    <text x="422" y="310" text-anchor="middle" class="wm-body">people to your site.</text>
                  </g>
                </a>

                <!-- BOTTOM-LEFT SPOKE: Marketing4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>" aria-label="Explore Marketing4U — Bring customers back">
                  <g id="wm-node-mkt">
                    <circle cx="34" cy="616" r="9" fill="#5b708b" />
                    <path d="M 34 612 V 620 M 30 616 H 38" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <text x="48" y="621" class="wm-add-text">Add</text>
                    <text x="26" y="638" class="wm-add-text">anytime</text>
                    <path d="M 44 646 Q 48 666 64 676" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4" fill="none" marker-end="url(#wmHeadGray)" />

                    <g class="wm-medallion">
                      <circle cx="118" cy="724" r="62" fill="#ffffff" stroke="url(#wmGradMkt)" stroke-width="3.6" filter="url(#wmNodeShadow)" />
                      <circle cx="118" cy="724" r="53" fill="#fff7ed" stroke="#fb923c" stroke-width="1.8" />
                      <g transform="translate(82, 687)">
                        <path d="M8 21 H38 L27.5 38 V51 L18.5 47.5 V38 Z" fill="#ea580c" stroke="#7c2d12" stroke-width="1.5" stroke-linejoin="round" />
                        <circle cx="23" cy="59" r="7" fill="#fbbf24" stroke="#7c2d12" stroke-width="1.4" />
                        <path d="M20 59 L22.2 61.2 L26.4 57" stroke="#7c2d12" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                        <rect x="42" y="13" width="23" height="16" rx="3" fill="#ffffff" stroke="#7c2d12" stroke-width="1.5" />
                        <path d="M43 15 L53.5 22.5 L64 15" stroke="#ea580c" stroke-width="1.5" fill="none" />
                        <circle cx="53.5" cy="49.5" r="12" fill="#ffffff" stroke="#ea580c" stroke-width="1.9" />
                        <path d="M48.8 47.5 A5.5 5.5 0 0 1 58.2 46.8 M58.2 51.5 A5.5 5.5 0 0 1 48.8 52.2" stroke="#ea580c" stroke-width="1.9" stroke-linecap="round" fill="none" />
                      </g>
                    </g>

                    <rect x="53" y="796" width="130" height="32" rx="16" fill="url(#wmGradMkt)" filter="url(#wmShadowSoft)" />
                    <text x="118" y="817.5" text-anchor="middle" class="wm-pill-text">Marketing4U</text>

                    <text x="118" y="846" text-anchor="middle" class="wm-subhead">BRING CUSTOMERS</text>
                    <text x="118" y="864" text-anchor="middle" class="wm-subhead">BACK</text>
                    <text x="118" y="884" text-anchor="middle" class="wm-body">Sends timely follow-ups</text>
                    <text x="118" y="901" text-anchor="middle" class="wm-body">and offers so visitors</text>
                    <text x="118" y="918" text-anchor="middle" class="wm-body">become repeat buyers.</text>
                  </g>
                </a>

                <!-- BOTTOM-RIGHT SPOKE: WhatsApp4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-whatsapp4u' ) ); ?>" aria-label="Explore WhatsApp4U — Chat and close faster">
                  <g id="wm-node-wa">
                    <circle cx="468" cy="616" r="9" fill="#5b708b" />
                    <path d="M 468 612 V 620 M 464 616 H 472" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <text x="482" y="621" class="wm-add-text">Add</text>
                    <text x="460" y="638" class="wm-add-text">anytime</text>
                    <path d="M 496 646 Q 492 666 476 676" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4" fill="none" marker-end="url(#wmHeadGray)" />

                    <g class="wm-medallion">
                      <circle cx="422" cy="724" r="62" fill="#ffffff" stroke="url(#wmGradWa)" stroke-width="3.6" filter="url(#wmNodeShadow)" />
                      <circle cx="422" cy="724" r="53" fill="#ecfdf5" stroke="#34d399" stroke-width="1.8" />
                      <g transform="translate(386, 684)">
                        <rect x="18" y="6" width="38" height="68" rx="7" fill="#ffffff" stroke="#14532d" stroke-width="1.9" />
                        <rect x="30" y="10" width="14" height="2.4" rx="1.2" fill="#94a3b8" />
                        <rect x="22.5" y="19" width="23" height="9.5" rx="4" fill="#e2e8f0" />
                        <rect x="28" y="33.5" width="32" height="12.5" rx="5" fill="#25d366" />
                        <rect x="33" y="38.5" width="21" height="2.8" rx="1.4" fill="#ffffff" />
                        <rect x="22.5" y="51" width="25" height="10.5" rx="4" fill="#bbf7d0" />
                        <circle cx="9.5" cy="31" r="6.6" fill="#25d366" />
                        <circle cx="9.5" cy="29" r="2.3" fill="#ffffff" />
                        <path d="M5.8 34.8 Q9.5 32 13.2 34.8" fill="#ffffff" />
                        <circle cx="64.5" cy="55.5" r="6.6" fill="#0096c7" />
                        <circle cx="64.5" cy="53.5" r="2.3" fill="#ffffff" />
                        <path d="M60.8 59.3 Q64.5 56.5 68.2 59.3" fill="#ffffff" />
                      </g>
                    </g>

                    <rect x="357" y="796" width="130" height="32" rx="16" fill="url(#wmGradWa)" filter="url(#wmShadowSoft)" />
                    <text x="422" y="817.5" text-anchor="middle" class="wm-pill-text">WhatsApp4U</text>

                    <text x="422" y="846" text-anchor="middle" class="wm-subhead">CHAT &amp; CLOSE</text>
                    <text x="422" y="864" text-anchor="middle" class="wm-subhead">FASTER</text>
                    <text x="422" y="884" text-anchor="middle" class="wm-body">Lets visitors message</text>
                    <text x="422" y="901" text-anchor="middle" class="wm-body">you on WhatsApp for</text>
                    <text x="422" y="918" text-anchor="middle" class="wm-body">quick help &amp; support.</text>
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
     SECTION 01: WEBSITES DESIGNED FOR BUSINESS GROWTH — Split Showcase (#split-craft)
     ========================================================================== -->
<section class="w4u-section w4u-split" id="split-craft" aria-labelledby="split-craft-title">
  <div class="container w4u-split-grid">
    <figure class="w4u-split-figure reveal" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--left w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-craft.jpg' ) ); ?>" width="960" height="720" alt="Business owner and Build4U designer reviewing a clean, business-tailored website together." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Built Around Your Business</strong><small>Clear Pages · Easy Enquiries</small></div>
      </figcaption>
    </figure>

    <div class="w4u-split-copy reveal" style="--delay:80ms">
      <span class="eyebrow">01 · YOUR DIGITAL FOUNDATION</span>
      <h2 class="section-title" id="split-craft-title">A calm, honest website that explains your work <span class="text-gradient">and invites real conversations.</span></h2>
      <p class="section-copy">Before a buyer calls your office, visits your clinic, or requests a quotation, they usually check your website on their phone. We design Website4U around real human questions — who you help, what problems you solve, and how someone can reach you in one tap — without forcing you into a complicated bundle you do not need yet.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Made for SMEs, startups &amp; growing industries</strong><p>Whether you are a family-run SME going online for the first time, a young startup introducing a new product, or a multi-division company, every page is shaped around your real buyers.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Content prepared according to your business</strong><p>We organise and shape your page content so your services, products, and strengths read clearly. And whenever you want search rankings later, Website4U connects smoothly with SEO4U.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 02: End-to-End Flowchart (#connected)
     ========================================================================== -->
<section class="w4u-section w4u-flow-section" id="connected" aria-labelledby="connected-title" data-fc-default="&lt;strong&gt;Step-by-step website journey:&lt;/strong&gt; Hover or tap any stage above to see how we listen to your business, prepare clear page content, design for phones first, and launch smoothly.">
  <div class="w4u-flow-ambient w4u-flow-ambient--tl" aria-hidden="true"></div>
  <div class="w4u-flow-ambient w4u-flow-ambient--br" aria-hidden="true"></div>
  <div class="container">
    <header class="w4u-flow-head reveal">
      <span class="eyebrow eyebrow--center">02 · HOW WE BUILD TOGETHER</span>
      <h2 class="section-title" id="connected-title">A simple, transparent journey from <span class="text-gradient">first conversation to launch day.</span></h2>
      <p class="section-copy">You do not need technical language to build a good website with us. We walk through five calm stages together so you always know what is being prepared and why.</p>
    </header>

    <div class="w4u-fc-canvas reveal" style="--delay:80ms">
      <div class="w4u-fc-desktop">
        <svg viewBox="0 0 1360 420" role="img" aria-label="Step-by-step Website4U process: 01 Discover leads to 02 Plan, then 03 Design, then 04 Develop, then 05A Test and 05B Launch">
          <defs>
            <linearGradient id="w4uFcGrad" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#06B6E8"/>
              <stop offset="100%" stop-color="#00D2FF"/>
            </linearGradient>
            <linearGradient id="w4uFcDiamondGrad" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#06B6E8"/>
              <stop offset="100%" stop-color="#006D9C"/>
            </linearGradient>
            <filter id="w4uFcOrbGlow" x="-200%" y="-200%" width="500%" height="500%">
              <feGaussianBlur stdDeviation="3.5" result="blur"/>
              <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
            </filter>
            <filter id="w4uFcHaloBlur" x="-25%" y="-25%" width="150%" height="150%"><feGaussianBlur stdDeviation="12"/></filter>
          </defs>

          <g class="w4u-fc-connectors" aria-hidden="true">
            <!-- Arrow: Plan -->
            <g class="w4u-fc-edge" data-fc-edge="0">
              <rect class="w4u-fc-edge-pill" x="225" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="253" y="191.5" text-anchor="middle">Plan</text>
              <path class="w4u-fc-wire-base" d="M 222 210 H 274"/>
              <path id="w4u-fc-wire-1" class="w4u-fc-wire-glow" d="M 222 210 H 274" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="272,204.5 283,210 272,215.5"/>
            </g>

            <!-- Arrow: Design -->
            <g class="w4u-fc-edge" data-fc-edge="1">
              <rect class="w4u-fc-edge-pill" x="493" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="521" y="191.5" text-anchor="middle">Design</text>
              <path class="w4u-fc-wire-base" d="M 490 210 H 542"/>
              <path id="w4u-fc-wire-2" class="w4u-fc-wire-glow" d="M 490 210 H 542" opacity="0"/>
              <polygon class="w4u-fc-arrow" points="540,204.5 551,210 540,215.5"/>
            </g>

            <!-- Arrow: Develop -->
            <g class="w4u-fc-edge" data-fc-edge="2">
              <rect class="w4u-fc-edge-pill" x="761" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="789" y="191.5" text-anchor="middle">Develop</text>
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
              <circle r="9" fill="#00D2FF" opacity=".24"/>
              <circle class="w4u-fc-packet" r="4.2"/>
            </g>
            <g id="w4uFcPacketB" class="w4u-fc-packet-group" opacity="0" transform="translate(1026,210)">
              <circle r="9" fill="#00D2FF" opacity=".24"/>
              <circle class="w4u-fc-packet" r="4.2"/>
            </g>

            <g class="w4u-fc-diamond">
              <rect x="1044" y="194" width="32" height="32" rx="7" transform="rotate(45 1060 210)" fill="url(#w4uFcDiamondGrad)"/>
              <use href="#i-bolt" x="1051" y="201" width="18" height="18" class="w4u-fc-diamond-ico"/>
            </g>
          </g>

          <!-- STAGE 01: DISCOVER -->
          <g class="w4u-fc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · Listen &amp; Understand:&lt;/strong&gt; We learn about your business, your customers, the questions buyers ask most, and whether you need only a website today or connected channels too." tabindex="0">
            <rect class="w4u-fc-halo" x="14" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="16" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="34" y="122">Step 01</text>
            <rect x="34" y="150" width="46" height="46" rx="14" fill="#E0F2FE"/>
            <use href="#i-search" x="45" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="34" y="222">Understand</text>
            <text class="w4u-fc-desc" x="34" y="240">Learn your business story,</text>
            <text class="w4u-fc-desc" x="34" y="254">everyday buyers, and</text>
            <text class="w4u-fc-desc" x="34" y="268">exact enquiry goals.</text>
            <circle class="w4u-fc-port" cx="222" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 02: PLAN -->
          <g class="w4u-fc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · Plan Pages &amp; Content:&lt;/strong&gt; We map a clear menu and prepare straightforward content according to your business so visitors never feel lost." tabindex="0">
            <rect class="w4u-fc-halo" x="282" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="284" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="302" y="122">Step 02</text>
            <rect x="302" y="150" width="46" height="46" rx="14" fill="#E6F6FA"/>
            <use href="#i-layers" x="313" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--cyan"/>
            <text class="w4u-fc-title" x="302" y="222">Plan Content</text>
            <text class="w4u-fc-desc" x="302" y="240">Organise clear pages and</text>
            <text class="w4u-fc-desc" x="302" y="254">content tailored to</text>
            <text class="w4u-fc-desc" x="302" y="268">your real offerings.</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="284" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="490" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 03: DESIGN -->
          <g class="w4u-fc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · Design for Real Screens:&lt;/strong&gt; We craft clean, comfortable layouts built for mobile phones first, with readable text and clear call-to-action buttons." tabindex="0">
            <rect class="w4u-fc-halo" x="550" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="552" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="570" y="122">Step 03</text>
            <rect x="570" y="150" width="46" height="46" rx="14" fill="#E0F2FE"/>
            <use href="#i-web" x="581" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="570" y="222">Design</text>
            <text class="w4u-fc-desc" x="570" y="240">Create warm, readable</text>
            <text class="w4u-fc-desc" x="570" y="254">layouts that look natural</text>
            <text class="w4u-fc-desc" x="570" y="268">on phones and laptops.</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="552" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="758" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 04: DEVELOP -->
          <g class="w4u-fc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · Build &amp; Connect Enquiries:&lt;/strong&gt; We build fast pages, dependable enquiry forms, and direct WhatsApp click-to-chat buttons, keeping everything ready for future 5-in-1 upgrades." tabindex="0">
            <rect class="w4u-fc-halo" x="818" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="820" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="838" y="122">Step 04</text>
            <rect x="838" y="150" width="46" height="46" rx="14" fill="#E6F6FA"/>
            <use href="#i-code" x="849" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--deep"/>
            <text class="w4u-fc-title" x="838" y="222">Build</text>
            <text class="w4u-fc-desc" x="838" y="240">Turn designs into fast</text>
            <text class="w4u-fc-desc" x="838" y="254">pages with simple forms</text>
            <text class="w4u-fc-desc" x="838" y="268">and WhatsApp buttons.</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="820" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="1026" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 05A (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Check Every Detail:&lt;/strong&gt; We test loading comfort, mobile buttons, forms, and links across everyday phones before visitors arrive." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="36" width="256" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="38" width="248" height="132" rx="20"/>
            <text class="w4u-fc-stepnum" x="1118" y="66">Step 05A</text>
            <rect x="1118" y="86" width="42" height="42" rx="13" fill="#E7F7EF"/>
            <use href="#i-bolt" x="1128" y="96" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--green"/>
            <text class="w4u-fc-title" x="1172" y="100">Check</text>
            <text class="w4u-fc-desc" x="1172" y="118">Test mobile screens,</text>
            <text class="w4u-fc-desc" x="1172" y="131">page speed, forms,</text>
            <text class="w4u-fc-desc" x="1172" y="144">and smooth reading</text>
            <text class="w4u-fc-desc" x="1172" y="157">before going live.</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="104" r="3.4"/>
          </g>

          <!-- STAGE 05B (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · Launch &amp; Handover:&lt;/strong&gt; Your website goes live on your own domain with full access and an easy walkthrough for your team." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="248" width="256" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="250" width="248" height="132" rx="20"/>
            <text class="w4u-fc-stepnum" x="1118" y="278">Step 05B</text>
            <rect x="1118" y="298" width="42" height="42" rx="13" fill="#E8F3FF"/>
            <use href="#i-check" x="1128" y="308" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="1172" y="312">Launch</text>
            <text class="w4u-fc-desc" x="1172" y="330">Go live in your name</text>
            <text class="w4u-fc-desc" x="1172" y="343">with full ownership</text>
            <text class="w4u-fc-desc" x="1172" y="356">and friendly support.</text>
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="316" r="3.4"/>
          </g>
        </svg>
      </div>

      <!-- Tablet & Mobile Vertical Flowchart -->
      <div class="w4u-fc-mobile" aria-label="Step-by-step Website4U website development process">
        <div class="w4u-mfc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · Listen &amp; Understand:&lt;/strong&gt; We learn about your business, your customers, the questions buyers ask most, and whether you need only a website today or connected channels too.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-search"/></svg></span>
            <div><strong>Understand</strong><small>Learn your business story, everyday buyers, and exact enquiry goals.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Plan</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · Plan Pages &amp; Content:&lt;/strong&gt; We map a clear menu and prepare straightforward content according to your business so visitors never feel lost.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--cyan"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
            <div><strong>Plan Content</strong><small>Organise clear pages and content tailored to your real offerings.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Design</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · Design for Real Screens:&lt;/strong&gt; We craft clean, comfortable layouts built for mobile phones first, with readable text and clear call-to-action buttons.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
            <div><strong>Design</strong><small>Create warm, readable layouts that look natural on phones and laptops.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Develop</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · Build &amp; Connect Enquiries:&lt;/strong&gt; We build fast pages, dependable enquiry forms, and direct WhatsApp click-to-chat buttons, keeping everything ready for future 5-in-1 upgrades.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--deep"><svg aria-hidden="true"><use href="#i-code"/></svg></span>
            <div><strong>Build</strong><small>Turn designs into fast pages with simple forms and WhatsApp buttons.</small></div>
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
              <linearGradient id="w4uMfcStrandL" x1="180" y1="0" x2="87" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#06B6E8"/><stop offset="100%" stop-color="#00D2FF"/>
              </linearGradient>
              <linearGradient id="w4uMfcStrandR" x1="180" y1="0" x2="273" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#06B6E8"/><stop offset="100%" stop-color="#006D9C"/>
              </linearGradient>
            </defs>
            <path d="M 180 0 V 14 Q 180 26 168 26 H 99 Q 87 26 87 38 V 49" stroke="url(#w4uMfcStrandL)" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M 180 0 V 14 Q 180 26 192 26 H 261 Q 273 26 273 38 V 49" stroke="url(#w4uMfcStrandR)" stroke-width="2.4" stroke-linecap="round"/>
            <circle cx="180" cy="14" r="3.2" fill="#06B6E8"/>
            <polygon points="81.5,47 87,56 92.5,47" fill="#00D2FF"/>
            <polygon points="267.5,47 273,56 278.5,47" fill="#006D9C"/>
            <circle r="3.8" fill="#00D2FF"><animateMotion dur="2.3s" repeatCount="indefinite" path="M 180 0 V 14 Q 180 26 168 26 H 99 Q 87 26 87 38 V 49"/></circle>
            <circle r="3.8" fill="#006D9C"><animateMotion dur="2.3s" repeatCount="indefinite" path="M 180 0 V 14 Q 180 26 192 26 H 261 Q 273 26 273 38 V 49"/></circle>
          </svg>
        </div>

        <div class="w4u-mfc-branches">
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--green" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Check Every Detail:&lt;/strong&gt; We test loading comfort, mobile buttons, forms, and links across everyday phones before visitors arrive.">
            <span class="w4u-mfc-port w4u-mfc-port--green" aria-hidden="true"></span>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--green"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
              <div><strong>Check</strong><small>Test mobile screens, page speed, forms, and smooth reading before going live.</small></div>
            </div>
          </div>
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--blue" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · Launch &amp; Handover:&lt;/strong&gt; Your website goes live on your own domain with full access and an easy walkthrough for your team.">
            <span class="w4u-mfc-port w4u-mfc-port--blue" aria-hidden="true"></span>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-check"/></svg></span>
              <div><strong>Launch</strong><small>Go live in your name with full ownership and friendly support.</small></div>
            </div>
          </div>
        </div>
      </div>

      <div class="w4u-fc-statusbar" aria-live="polite">
        <span class="w4u-fc-live-dot" aria-hidden="true"></span>
        <p data-fc-caption><strong>Step-by-step website journey:</strong> Hover or tap any stage above to see how we listen to your business, prepare clear page content, design for phones first, and launch smoothly.</p>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 03: ADVANCED CUSTOM WEBSITE SOLUTIONS — Reverse Split Showcase (#split-scale)
     ========================================================================== -->
<section class="w4u-section w4u-split w4u-split--reverse" id="split-scale" aria-labelledby="split-scale-title">
  <div class="container w4u-split-grid">
    <div class="w4u-split-copy reveal">
      <span class="eyebrow">03 · MODULAR 5-IN-1 CLARITY</span>
      <h2 class="section-title" id="split-scale-title">Start with the website you need today. <span class="text-gradient">Connect the rest when you are ready.</span></h2>
      <p class="section-copy">We keep our solutions honest and clearly separated so you never pay for extras you did not ask for. Website4U gives you a responsive website with content written and arranged according to your business — and because it sits inside <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'home' ) ); ?>">Build4U’s 5-in-1 ecosystem</a>, every other growth channel can plug in cleanly later.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Business content now — SEO-ready with Website4U + SEO4U</strong><p>In Website4U, your pages and content are prepared clearly around your business offerings. When you want a search-optimised, SEO-ready website built to rank on Google and AI search, that is delivered together through <strong>Website4U + SEO4U</strong>.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Connect chat, social, or email whenever needed</strong><p>Every site includes direct enquiry forms and a WhatsApp chat button. When inquiry volume grows, add WhatsApp4U for team inbox automation, SMO4U for steady social media, or Marketing4U for email follow-up.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Get Free Consultation <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
    </div>

    <figure class="w4u-split-figure reveal" style="--delay:80ms" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--right w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-scale.jpg' ) ); ?>" width="960" height="720" alt="Founder checking a mobile-first business website alongside desktop storefront view." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-split-badge--left w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>5-in-1 Ecosystem Ready</strong><small>Start With One · Add Anytime</small></div>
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
        <span class="eyebrow">04 · WHAT WEBSITE4U DELIVERS</span>
        <h2 class="section-title" id="bento-title">Thoughtful building blocks. <span class="text-gradient">One dependable website.</span></h2>
      </div>
      <p class="section-copy">Every Website4U project is scoped honestly around your stage of business — from a single focused page for a young startup to a multi-product storefront or company website.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-card--hero w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-web"/></svg></span>
            <span class="w4u-bento-kicker">01 · Core Website Foundation</span><span class="w4u-bento-pill">Website4U</span>
          </div>
          <h3>Business, SME &amp; corporate websites</h3>
          <p>Warm, structured websites that explain your services in plain language, build instant credibility with first-time visitors, and guide buyers calmly toward an enquiry.</p>
          <div class="w4u-bento-vitals" aria-hidden="true"><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Mobile-First Layouts</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:96%"></b></i><small>Comfortable on every phone screen.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Business-Tailored Content</span><strong>✓</strong></div><i class="w4u-bvital-bar w4u-bvital-bar--cyan"><b style="--bw:95%"></b></i><small>Pages shaped around what you offer.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Direct WhatsApp &amp; Forms</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:100%"></b></i><small>Simple ways for buyers to reach you.</small></div></div><div class="w4u-bento-tags"><span>SME &amp; Startup Friendly</span><span>Easy Page Editing</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-target"/></svg></span>
            <span class="w4u-bento-kicker">02 · Focused Launches</span>
          </div>
          <h3>Startup &amp; campaign landing pages</h3>
          <p>Testing a new startup idea, seasonal offer, or single service? A focused landing page keeps attention on one clear promise and one effortless action.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Clear Offer &amp; Story</span><strong>✓ Included</strong></div><div><span>Focused headline, real proof points, and a short enquiry path built around one goal.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <span class="w4u-bento-kicker">03 · Catalogues &amp; Stores</span>
          </div>
          <h3>E-commerce &amp; product showcases</h3>
          <p>Move beyond scattered chat photos with neat product categories, clear pricing or quote options, and smooth UPI and card payments.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Organised Catalogue</span><strong>✓ Included</strong></div><div><span>Product details, variants, and direct checkout or bulk quote requests in one place.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
            <span class="w4u-bento-kicker">04 · Everyday Comfort</span>
          </div>
          <h3>Fast mobile reading &amp; redesigns</h3>
          <p>Have an older website that feels cluttered on phones? We refresh layouts, trim heavy files, and make navigation feel effortless again.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Phone-First Speed</span><strong>✓ Included</strong></div><div><span>Light images, clean menus, and smooth loading even on everyday mobile networks.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-shield"/></svg></span>
            <span class="w4u-bento-kicker">05 · 5-in-1 Ecosystem Path</span>
          </div>
          <h3>Grow into other channels anytime</h3>
          <p>Start with Website4U alone, or pair it with other Build4U solutions whenever your next stage arrives.</p>
          <div class="w4u-bento-payload" aria-hidden="true"><code>SEO-ready site: Website4U + SEO4U</code><code>Team chat desk: + WhatsApp4U</code><code>Social presence: + SMO4U</code><code>Email follow-up: + Marketing4U</code></div>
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
        <h2 class="section-title" id="cases-title">How SMEs, startups &amp; industries <span class="text-gradient">use Website4U.</span></h2>
      </div>
      <p class="section-copy">Every business comes to us with a practical everyday problem — from a small SME tired of forwarding PDF brochures to an established factory needing clearer product enquiries. Browse eight real-world scenarios across SMEs, startups, and core industries.</p>
    </header>

    <div class="w4u-cases-grid reveal" style="--delay:80ms" data-coverflow="cases">
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">01 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-case-1.svg' ) ); ?>" width="800" height="500" alt="Growing family SME first business website problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">SME · FIRST DIGITAL HOME</span>
          <h3>Family SME moving beyond PDF brochures</h3>
          <p>A 15-year-old trading SME had loyal local buyers, but out-of-city prospects hesitated because there was no proper website to verify the company.</p>
          <div class="w4u-case-tags"><span>Growing SME</span><span>Business credibility</span><span>Clear enquiry path</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Whenever new buyers asked for company details, the owner had to forward heavy PDF files on personal chat, and many prospects quietly dropped off.<br><strong>Solution:</strong> A clean 6-page Website4U build with content written around their real product lines, company story, and a direct enquiry form — giving them confidence today and a clean base to add SEO4U later.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">02 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-case-2.svg' ) ); ?>" width="800" height="500" alt="Early-stage startup launch website problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">STARTUP · PRODUCT LAUNCH</span>
          <h3>Early startup explaining a new offering</h3>
          <p>A young B2B startup needed to explain a new service clearly to early customers and investors without spending months building an oversized portal.</p>
          <div class="w4u-case-tags"><span>Startup launch</span><span>Focused story</span><span>Demo booking</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Visitors landed on a rushed one-screen page filled with buzzwords and left unsure what the startup actually delivered or how to book a walkthrough.<br><strong>Solution:</strong> A crisp, plain-English launch website showing the problem solved, how onboarding works in three steps, and a friction-free demo request form ready to pair with Marketing4U as leads grow.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">03 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-case-3.svg' ) ); ?>" width="800" height="500" alt="Small retail MSME online storefront problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">MSME &amp; D2C · ONLINE STORE</span>
          <h3>Regional brand moving from chat orders to a store</h3>
          <p>A growing regional retail MSME was taking every order manually over phone messages, losing hours daily checking stock, sizes, and UPI screenshots.</p>
          <div class="w4u-case-tags"><span>MSME storefront</span><span>UPI &amp; cards</span><span>Live catalogue</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Customers had to message back and forth just to ask prices and availability, so weekend and evening buyers often abandoned their purchase.<br><strong>Solution:</strong> An easy-to-browse online store with clear product photos, variant choices, and instant UPI/card checkout — with the option to connect WhatsApp4U for automated order updates.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">04 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-case-4.svg' ) ); ?>" width="800" height="500" alt="Manufacturing catalogue and RFQ website problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">MANUFACTURING &amp; INDUSTRIAL</span>
          <h3>Industrial catalogue with clear spec enquiries</h3>
          <p>An engineering manufacturer fielded dozens of incomplete phone enquiries because procurement teams could not see grades, dimensions, or capacities online.</p>
          <div class="w4u-case-tags"><span>Manufacturing</span><span>Spec tables</span><span>RFQ form</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Sales engineers spent half their week repeating basic size and material specifications before a quotation could even begin.<br><strong>Solution:</strong> Organised division and product pages with readable specification tables and a guided quotation form that captures material, quantity, and delivery city upfront.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">05 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-case-5.svg' ) ); ?>" width="800" height="500" alt="Healthcare clinic patient website problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">HEALTHCARE &amp; CLINICS</span>
          <h3>Clinic website that calms patient questions</h3>
          <p>A multi-specialty clinic wanted patients and families to easily see doctor timings, treatments offered, and visit instructions on their phones.</p>
          <div class="w4u-case-tags"><span>Healthcare</span><span>Doctor timings</span><span>Visit request</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> The front desk phone rang non-stop with simple questions about consultation hours, clinic address, and which specialist handled which concern.<br><strong>Solution:</strong> Reassuring, plain-language treatment pages, clear doctor schedules, map directions, and a one-tap appointment request that reduces reception congestion.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">06 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-case-6.svg' ) ); ?>" width="800" height="500" alt="Coaching institute admissions website problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">EDUCATION &amp; COACHING</span>
          <h3>Course finder and batch admissions desk</h3>
          <p>A coaching academy published clear batch schedules, syllabus highlights, and fee structures so parents and students could enquire or reserve seats calmly.</p>
          <div class="w4u-case-tags"><span>Education</span><span>Batch details</span><span>Counsellor enquiry</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> During admission season, parents struggled to compare online and classroom batches, leading to missed calls and rushed counselling conversations.<br><strong>Solution:</strong> Clean course pages showing timings, mode, and fee milestones, paired with a simple counselling callback form sorted by course stream.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">07 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-case-7.svg' ) ); ?>" width="800" height="500" alt="Professional services CA and advisory website problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">PROFESSIONAL SERVICES</span>
          <h3>Structured client intake for an advisory firm</h3>
          <p>A chartered accountancy and advisory practice replaced messy email threads with clear service pages and a polite client intake form.</p>
          <div class="w4u-case-tags"><span>CA &amp; legal</span><span>Service clarity</span><span>Organised intake</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Prospective SME and startup clients were unsure whether the firm handled GST, compliance, or startup registrations, sending vague enquiries without context.<br><strong>Solution:</strong> Plain-language practice pages and a guided consultation form that routes each request to the right partner with complete context.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">08 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/website4u-case-8.svg' ) ); ?>" width="800" height="500" alt="Hospitality and boutique stay direct booking website problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">HOSPITALITY &amp; LOCAL SERVICES</span>
          <h3>Direct stay enquiries without portal commissions</h3>
          <p>A boutique retreat created its own warm visual website so returning families and corporate groups could check rooms and book directly.</p>
          <div class="w4u-case-tags"><span>Hospitality</span><span>Room showcase</span><span>Direct booking</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Third-party travel portals took steep commissions and gave guests very little feel for the property’s quiet environment and group packages.<br><strong>Solution:</strong> Room galleries, transparent seasonal tariffs, and a direct booking and enquiry desk that keeps guest relationships directly with the host.</p>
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
      <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20see%20verified%20Website4U%20results." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
    </div>
  </div>
</section><!-- ==========================================================================
     SECTION 06: Craft & Standards (#device-lab)
     ========================================================================== -->
<section class="w4u-section w4u-standards" id="device-lab" aria-labelledby="standards-title">
  <div class="container">
    <header class="w4u-head w4u-head--dark reveal">
      <div>
        <span class="eyebrow eyebrow--light">06 · CRAFT &amp; EVERYDAY STANDARDS</span>
        <h2 class="section-title section-title--light" id="standards-title">Comfortable on phones, clear to read, <span class="w4u-cyan-grad">and ready to grow.</span></h2>
      </div>
      <p class="section-copy">A good business website does not need flashy gimmicks. It needs to open quickly on your customer’s phone, explain your work in simple words, and stay easy for your team to maintain.</p>
    </header>

    <div class="w4u-standards-grid reveal" style="--delay:80ms">
      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">01 · MOBILE-FIRST</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Built for Everyday Smartphones</h3>
        <p class="w4u-std-summary">Most Indian buyers check a website on their phone first, so every page is designed for thumb-friendly reading and tapping.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Layouts tested on compact phone screens before desktop</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Readable text sizes without pinching or horizontal scrolling</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>One-tap call, enquiry form, and WhatsApp buttons where buyers expect them</li></ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">02 · BUSINESS CONTENT</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Content Shaped Around Your Business</h3>
        <p class="w4u-std-summary">Pages and copy are prepared clearly around your offerings — and ready to pair with SEO4U whenever you want search rankings.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Service and product pages organised around real buyer questions</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Fast loading images and spam-protected enquiry forms</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Pair Website4U + SEO4U anytime when you want an SEO-ready website</li></ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">03 · 5-IN-1 ECOSYSTEM</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Ready to Connect as You Grow</h3>
        <p class="w4u-std-summary">Start with Website4U alone today, knowing you will never have to rebuild from scratch when adding other channels later.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Clean foundation that connects smoothly with SEO4U, WhatsApp4U, SMO4U, and Marketing4U</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Maintainable setup without heavy, fragile plugin clutter</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Simple analytics view so you can see real enquiries clearly</li></ul>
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
        <h2 class="section-title" id="hbento-title">A website you truly own, <span class="text-gradient">supported by a partner when needed.</span></h2>
      </div>
      <p class="section-copy">Many small businesses worry about getting stuck with an agency just to change a phone number or renew a domain. We keep ownership 100% in your name from day one.</p>
    </header>

    <div class="w4u-bento-grid w4u-hbento-grid reveal" style="--delay:80ms" data-spot-group>
      <!-- Row 1, Left: Info Card -->
      <article class="w4u-bento-card w4u-hbento-info w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-code"/></svg></span>
            <span class="w4u-bento-kicker">01 · Complete Ownership</span>
          </div>
          <h3>Your domain, your hosting, your website.</h3>
          <p>Your domain registration, hosting account, payment gateway, and website files stay registered in your own business name — with clear handover notes and zero vendor lock-in.</p>
          <div class="w4u-hbento-metrics" aria-hidden="true">
            <div><strong>100%</strong><span>In your own name</span></div><div><strong>5-in-1</strong><span>Ecosystem ready</span></div><div><strong>Zero</strong><span>Vendor lock-in</span></div>
          </div>
          <ul class="w4u-hbento-checks">
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Domain, hosting &amp; payment accounts stay under your control</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Content organised clearly according to your business offerings</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Easy editing fields so routine text or photo updates stay simple</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Ready to connect SEO4U, WhatsApp4U, SMO4U, or Marketing4U anytime</li>
          </ul>
        </div>
      </article>

      <!-- Row 1, Right: Bespoke Architectural Graphic Illustration Card -->
      <article class="w4u-bento-card w4u-hbento-graphic w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner w4u-hbento-graphic-inner">
          <div class="w4u-hbento-ghead">
            <span class="w4u-hbento-gbadge"><i></i>Connected Website Flow</span>
            <span class="w4u-hbento-gmeta">Visitor → Clear Pages → Direct Enquiry</span>
          </div>
          <div class="w4u-hbento-art">
            <svg viewBox="-12 -6 692 348" role="img" aria-label="Website4U blueprint showing desktop and mobile pages connected through Website4U business hub to business-tailored content, direct UPI and quote requests, and WhatsApp chat entry">
              <defs>
                <linearGradient id="w4uHbCore" x1="278" y1="110" x2="394" y2="226" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#06B6E8"/><stop offset="100%" stop-color="#006D9C"/>
                </linearGradient>
                <linearGradient id="w4uHbWireIn" x1="206" y1="168" x2="278" y2="168" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#38BDF8" stop-opacity=".55"/><stop offset="100%" stop-color="#00D2FF"/>
                </linearGradient>
                <linearGradient id="w4uHbWireOut" x1="394" y1="168" x2="448" y2="168" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#00D2FF"/><stop offset="100%" stop-color="#34D399"/>
                </linearGradient>
                <radialGradient id="w4uHbHalo" cx="336" cy="168" r="112" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#00D2FF" stop-opacity=".32"/><stop offset="100%" stop-color="#00D2FF" stop-opacity="0"/>
                </radialGradient>
              </defs>

              <g opacity=".08" stroke="#7DD3FC" stroke-width="1">
                <path d="M22 84H640M22 168H640M22 252H640"/>
                <path d="M206 28V308M336 28V308M448 28V308"/>
              </g>
              <circle cx="336" cy="168" r="110" fill="url(#w4uHbHalo)"/>

              <g fill="none" stroke-linecap="round">
                <path d="M 206 168 H 278" stroke="#183B63" stroke-width="4"/>
                <path id="w4uHbWireIn-path" d="M 206 168 H 278" stroke="url(#w4uHbWireIn)" stroke-width="2.4"/>
                <path d="M 394 150 C 426 150, 428 75, 448 75" stroke="#183B63" stroke-width="4"/>
                <path id="w4uHbWireOut-top" d="M 394 150 C 426 150, 428 75, 448 75" stroke="url(#w4uHbWireOut)" stroke-width="2.3"/>
                <path d="M 394 168 H 448" stroke="#183B63" stroke-width="4"/>
                <path id="w4uHbWireOut-mid" d="M 394 168 H 448" stroke="url(#w4uHbWireOut)" stroke-width="2.4"/>
                <path d="M 394 186 C 426 186, 428 261, 448 261" stroke="#183B63" stroke-width="4"/>
                <path id="w4uHbWireOut-bot" d="M 394 186 C 426 186, 428 261, 448 261" stroke="url(#w4uHbWireOut)" stroke-width="2.3"/>
              </g>

              <circle r="4.2" fill="#38BDF8"><animateMotion dur="1.9s" repeatCount="indefinite" path="M 206 168 H 278"/></circle>
              <circle r="4" fill="#38BDF8"><animateMotion dur="2.2s" begin="0.15s" repeatCount="indefinite" path="M 394 150 C 426 150, 428 75, 448 75"/></circle>
              <circle r="4" fill="#34D399"><animateMotion dur="2.0s" begin="0.55s" repeatCount="indefinite" path="M 394 168 H 448"/></circle>
              <circle r="4" fill="#34D399"><animateMotion dur="2.3s" begin="0.95s" repeatCount="indefinite" path="M 394 186 C 426 186, 428 261, 448 261"/></circle>

              <!-- Left Zone: Desktop Storefront + Docked Mobile Vitals Card -->
              <g>
                <filter id="w4uHbPhoneShadow" x="-20%" y="-15%" width="145%" height="145%">
                  <feDropShadow dx="0" dy="10" stdDeviation="8" flood-color="#020A18" flood-opacity=".55"/>
                </filter>
                <rect x="22" y="46" width="184" height="244" rx="20" fill="#102544"/>
                <rect x="22" y="46" width="184" height="32" rx="20" fill="#17345D"/>
                <rect x="22" y="62" width="184" height="16" fill="#17345D"/>
                <circle cx="40" cy="62" r="3.6" fill="#FB7185"/>
                <circle cx="52" cy="62" r="3.6" fill="#FBBF24"/>
                <circle cx="64" cy="62" r="3.6" fill="#34D399"/>
                <rect x="80" y="55" width="110" height="15" rx="7.5" fill="#0B1B33"/>
                <text x="135" y="65.5" text-anchor="middle" fill="#93C5FD" font-family="Inter,sans-serif" font-size="8.8" font-weight="600">yourbrand.in</text>
                <rect x="36" y="94" width="112" height="10" rx="5" fill="#7DD3FC"/>
                <rect x="36" y="112" width="154" height="8" rx="4" fill="#35557F"/>
                <rect x="36" y="126" width="126" height="8" rx="4" fill="#35557F"/>
                <rect x="36" y="150" width="88" height="68" rx="11" fill="#16355F"/>
                <text x="46" y="169" fill="#BAE6FD" font-family="Inter,sans-serif" font-size="8.5" font-weight="700">Enquiry Form</text>
                <rect x="46" y="178" width="68" height="9" rx="4.5" fill="#254B7C"/>
                <rect x="46" y="193" width="54" height="9" rx="4.5" fill="#254B7C"/>
                <rect x="36" y="230" width="88" height="32" rx="9" fill="#00A8E8"/>
                <text x="80" y="249.5" text-anchor="middle" fill="#FFFFFF" font-family="Inter,sans-serif" font-size="9.2" font-weight="700">Send Brief →</text>
                <g filter="url(#w4uHbPhoneShadow)">
                  <rect x="134" y="150" width="60" height="112" rx="13" fill="#FFFFFF"/>
                  <rect x="153" y="158" width="22" height="3.2" rx="1.6" fill="#CBD5E1"/>
                  <rect x="142" y="169" width="44" height="28" rx="8" fill="#E0F2FE"/>
                  <text x="164" y="187.5" text-anchor="middle" fill="#0284C7" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">99</text>
                  <rect x="142" y="206" width="44" height="7" rx="3.5" fill="#E2E8F0"/>
                  <rect x="142" y="218" width="32" height="7" rx="3.5" fill="#E2E8F0"/>
                  <rect x="142" y="235" width="44" height="18" rx="6" fill="#10B981"/>
                  <text x="164" y="247" text-anchor="middle" fill="#FFFFFF" font-family="Inter,sans-serif" font-size="8" font-weight="700">4G Fast</text>
                </g>
                <circle cx="206" cy="168" r="5" fill="#0B1F3A"/>
                <circle cx="206" cy="168" r="3.2" fill="#38BDF8"/>
              </g>

              <!-- Center Zone: Routing / Entity Core Hub -->
              <g>
                <rect x="270" y="102" width="132" height="132" rx="30" fill="#00D2FF" fill-opacity=".09"/>
                <rect x="278" y="110" width="116" height="116" rx="26" fill="url(#w4uHbCore)"/>
                <rect x="317" y="125" width="38" height="38" rx="12" fill="rgba(255,255,255,.2)"/>
                <use href="#i-web" x="326" y="134" width="20" height="20" color="#FFFFFF"/>
                <text x="336" y="185" text-anchor="middle" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="13" font-weight="700">Website4U</text>
                <text x="336" y="203" text-anchor="middle" fill="#D4F1FF" font-family="Inter,sans-serif" font-size="10" font-weight="600">Business Hub</text>
                <circle cx="278" cy="168" r="4.8" fill="#08243E"/><circle cx="278" cy="168" r="3" fill="#00D2FF"/>
                <circle cx="394" cy="150" r="3.2" fill="#00D2FF"/><circle cx="394" cy="168" r="3.4" fill="#34D399"/><circle cx="394" cy="186" r="3.2" fill="#34D399"/>
              </g>

              <!-- Node: Business-Ready Pages -->
              <g>
                <rect x="448" y="38" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="56" width="38" height="38" rx="12" fill="#173866"/>
                <use href="#i-layers" x="473" y="66" width="18" height="18" color="#7DD3FC"/>
                <text x="513" y="71" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Business Content</text>
                <text x="513" y="89" fill="#93C5FD" font-family="Inter,sans-serif" font-size="10.5">Clear Pages · +SEO4U Option</text>
                <circle cx="448" cy="75" r="4.8" fill="#0A1E3A"/>
                <circle cx="448" cy="75" r="3" fill="#38BDF8"/>
              </g>

              <!-- Node: Direct UPI &amp; Quotes -->
              <g>
                <rect x="448" y="131" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="149" width="38" height="38" rx="12" fill="#133D4E"/>
                <use href="#i-bolt" x="473" y="159" width="18" height="18" color="#5EEAD4"/>
                <text x="513" y="164" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Enquiries &amp; Orders</text>
                <text x="513" y="182" fill="#6EE7B7" font-family="Inter,sans-serif" font-size="10.5">Forms · Quotes · UPI/Cards</text>
                <circle cx="448" cy="168" r="4.8" fill="#0A1E3A"/>
                <circle cx="448" cy="168" r="3" fill="#34D399"/>
              </g>

              <!-- Node: WhatsApp Entry -->
              <g>
                <rect x="448" y="224" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="242" width="38" height="38" rx="12" fill="#133D4E"/>
                <use href="#i-whatsapp" x="473" y="252" width="18" height="18" color="#00D2FF"/>
                <text x="513" y="257" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Direct Chat Button</text>
                <text x="513" y="275" fill="#7DD3FC" font-family="Inter,sans-serif" font-size="10.5">1-Tap Chat · +WhatsApp4U</text>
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
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-globe"/></svg></span>
            <span class="w4u-bento-kicker">02 · Clear Search Boundary</span>
          </div>
          <h3>Business Content &amp; SEO4U Path</h3>
          <p>Website4U prepares content according to your business; add SEO4U whenever you want an SEO-ready website built to rank.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Website4U</span><i>+</i><b>SEO4U When Ready</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
            <span class="w4u-bento-kicker">03 · Easy Maintenance</span>
          </div>
          <h3>Simple Page Updates</h3>
          <p>Edit service details, timings, or product photos calmly without worrying about breaking your page layout.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Clear Fields</span><i>→</i><b>Stress-Free Edits</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-users"/></svg></span>
            <span class="w4u-bento-kicker">04 · Launch &amp; Care</span>
          </div>
          <h3>Friendly Walkthrough &amp; Support</h3>
          <p>We guide your team through every page at launch, and <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'about' ) ); ?>">our Build4U team</a> stays available for ongoing maintenance whenever you want help.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Team Walkthrough</span><i>→</i><b>Ongoing Care Option</b></div>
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
      <h2 class="section-title" id="faq-title">Honest answers <span class="text-gradient">before you start.</span></h2>
      <p class="section-copy">Simple, plain-language answers to what SMEs, startups, and business owners ask us most before building or refreshing a website.</p>

      <div class="w4u-pfaq-concierge">
        <div class="w4u-pfaq-status"><i></i>Build4U guidance desk online</div>
        <strong>Not sure if you need a new website or another solution first?</strong>
        <p>Ask for a free digital presence check. If your current website is already decent and starting directly with <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>">SEO4U</a>, <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-whatsapp4u' ) ); ?>">WhatsApp4U</a>, <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-smo4u' ) ); ?>">SMO4U</a>, or <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>">Marketing4U</a> makes better sense, we will tell you honestly.</p>
        <div class="w4u-pfaq-actions">
          <a class="btn btn-primary" href="#contact">Get Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
          <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20Website4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
        </div>
      </div>
    </aside>

    <div class="w4u-pfaq-list reveal" style="--delay:80ms" data-faq-list>
      <article class="faq w4u-pfaq-item open">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="true" aria-controls="website-faq-answer-1">
            <span class="w4u-pfaq-num">01</span>
            <span class="w4u-pfaq-question">Do I have to buy all five solutions, or can I start only with Website4U?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="website-faq-answer-1" aria-hidden="false">
          <div>
            <p>You can start only with Website4U — or with any single solution your business needs right now. Our 5-in-1 ecosystem is completely modular, meaning there is never pressure to bundle everything at once. Whenever you decide to add search visibility, WhatsApp automation, social media, or email follow-up later, your website is already built to connect smoothly.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="website-faq-answer-2">
            <span class="w4u-pfaq-num">02</span>
            <span class="w4u-pfaq-question">Does Website4U include an SEO-ready website on its own?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="website-faq-answer-2" aria-hidden="true" inert>
          <div>
            <p>We keep this completely clear so expectations stay honest: Website4U prepares a fast, well-structured website with pages and content written according to your business so visitors understand your offerings easily. When you want an SEO-ready website researched and optimised for Google rankings, local search, and AI answers, that is delivered through <strong>Website4U + <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>">SEO4U</a></strong> — either combined from day one or added later.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="website-faq-answer-3">
            <span class="w4u-pfaq-num">03</span>
            <span class="w4u-pfaq-question">We are a small SME or early-stage startup — can we start small and expand later?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="website-faq-answer-3" aria-hidden="true" inert>
          <div>
            <p>Yes, and we encourage it. Many SMEs and young startups begin with a focused 4-to-6 page business website or a single launch page that fits their current stage, then add new product sections, online payments, or connected channels as customer enquiries grow.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="website-faq-answer-4">
            <span class="w4u-pfaq-num">04</span>
            <span class="w4u-pfaq-question">Who prepares the content if we only have rough notes or an old brochure?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="website-faq-answer-4" aria-hidden="true" inert>
          <div>
            <p>Most business owners are busy running operations and do not have polished website text sitting ready. Share your rough notes, product list, or existing brochure in a short call, and we organise clear, natural website content according to your business so buyers immediately understand what you offer.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="website-faq-answer-5">
            <span class="w4u-pfaq-num">05</span>
            <span class="w4u-pfaq-question">Can you refresh our old website and connect enquiries to WhatsApp?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="website-faq-answer-5" aria-hidden="true" inert>
          <div>
            <p>Yes. We regularly redesign outdated websites to make them comfortable on mobile phones and easier to navigate. Every Website4U build includes clean enquiry forms and direct WhatsApp click-to-chat buttons, and if your team later needs automated replies or a shared multi-agent inbox, WhatsApp4U plugs right in.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="website-faq-answer-6">
            <span class="w4u-pfaq-num">06</span>
            <span class="w4u-pfaq-question">Will the domain name, hosting, and website stay in our own name?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="website-faq-answer-6" aria-hidden="true" inert>
          <div>
            <p>Always. We help you choose and set up reliable domain and hosting accounts directly in your own business name. You keep full ownership of your domain, hosting, and website files from day one, with optional ongoing support from our team whenever you want a helping hand.</p>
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
        <h2>Start with a clear, welcoming website built around your real business.</h2>
        <p>Launch Website4U on its own with mobile-friendly pages and content tailored to your offerings — and connect SEO4U, WhatsApp4U, SMO4U, or Marketing4U whenever your next stage calls for them.</p>
      </div>
      <div class="w4u-launchpad-actions">
        <a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20Website4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
