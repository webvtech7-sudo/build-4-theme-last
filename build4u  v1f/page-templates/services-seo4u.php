<?php
/**
 * Template Name: Build4U Service: SEO4U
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
build4u_use_page( 'services-seo4u' );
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
     HERO BANNER: SEO4U Hero & Connected Search-to-Growth Ecosystem (.tech-hero)
     ========================================================================== -->
<section class="tech-hero tech-hero--eco" aria-labelledby="tech-title">
  <div class="container tech-hero-inner">
    <div class="tech-hero-split">
      <div class="tech-hero-copy">
        <span class="eyebrow reveal">SEO4U &middot; PART OF THE 5-IN-1 ECOSYSTEM</span>
        <h1 class="tech-hero-sub reveal" id="tech-title" style="--delay:60ms">Help the Right Buyers Find You Across Google, Maps &amp; AI Search.</h1>
        <p class="tech-hero-lede reveal" style="--delay:120ms">Every day, customers search for services and suppliers just like yours — not only on Google Search and Maps, but also through direct question boxes and AI assistants. SEO4U brings all five modern search methods together in calm, honest work. Start with SEO4U alone on your existing website, pair <strong>Website4U + SEO4U</strong> for a brand-new SEO-ready website, and connect WhatsApp4U, SMO4U, or Marketing4U only when you want them.</p>
        <p class="tech-hero-lede tech-hero-lede--tagline reveal" style="--delay:150ms"><b>Start with what you need today. Add the rest whenever you grow.</b></p>

        <div class="tech-hero-actions reveal" style="--delay:180ms">
          <a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
          <a class="btn btn-outline-light" href="#search-methods">Explore All 5 Search Methods <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
        </div>
      </div>

      <div class="tech-stage tech-stage--eco reveal" style="--delay:140ms" data-seo-eco>
        <div class="eco-section" aria-label="SEO4U connected digital ecosystem">
          <div class="controls-bar" role="region" aria-label="Interactive SEO4U ecosystem controls">
            <span class="controls-hint">
              <span class="controls-hint-dot" aria-hidden="true"></span>
              Tap or click any connected solution to toggle on/off
            </span>
            <div class="preset-pills" role="group" aria-label="Quick ecosystem presets">
              <button type="button" class="preset-pill is-active" data-preset="all" aria-pressed="true">All Solutions</button>
              <button type="button" class="preset-pill" data-preset="seo" aria-pressed="false">SEO4U Only</button>
              <button type="button" class="preset-pill" data-preset="website" aria-pressed="false">SEO + Website</button>
              <button type="button" class="preset-pill" data-preset="leads" aria-pressed="false">Search to Leads</button>
            </div>
          </div>

          <div class="desktop-diagram-wrap">
            <svg class="ecosystem-svg" viewBox="20 34 1108 568" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Directed ecosystem diagram highlighting SEO4U as the core discovery solution alongside SMO4U, driving visitors to Website4U, which connects with WhatsApp4U and Marketing4U">
              <defs>
                <filter id="seoEcoShadowSoft" x="-20%" y="-20%" width="140%" height="140%">
                  <feDropShadow dx="0" dy="8" stdDeviation="10" flood-color="#0b1626" flood-opacity="0.12" />
                </filter>
                <filter id="seoEcoCoreBadgeGlow" x="-35%" y="-45%" width="170%" height="190%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#155eea" flood-opacity="0.40" />
                </filter>
                <filter id="seoEcoHeroGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="4" stdDeviation="16" flood-color="#155eea" flood-opacity="0.34" />
                </filter>
                <filter id="seoEcoWebGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="12" flood-color="#0077b6" flood-opacity="0.26" />
                </filter>
                <filter id="seoEcoSmoGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#6d4aff" flood-opacity="0.24" />
                </filter>
                <filter id="seoEcoWaGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#16a34a" flood-opacity="0.24" />
                </filter>
                <filter id="seoEcoMktGlow" x="-25%" y="-25%" width="150%" height="150%">
                  <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#ea580c" flood-opacity="0.24" />
                </filter>

                <linearGradient id="seoEcoGradCorePill" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0b3fa0" />
                  <stop offset="55%" stop-color="#155eea" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="seoEcoGradHero" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0b3fa0" />
                  <stop offset="52%" stop-color="#155eea" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="seoEcoGradWeb" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#0b3fa0" />
                  <stop offset="55%" stop-color="#0077b6" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="seoEcoGradWebExisting" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#475569" />
                  <stop offset="100%" stop-color="#334155" />
                </linearGradient>
                <linearGradient id="seoEcoGradSmo" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#8b5cf6" />
                  <stop offset="100%" stop-color="#6d4aff" />
                </linearGradient>
                <linearGradient id="seoEcoGradWa" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#25d366" />
                  <stop offset="100%" stop-color="#128c7e" />
                </linearGradient>
                <linearGradient id="seoEcoGradMkt" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#fb923c" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>

                <linearGradient id="seoEcoArrowSeo" x1="386" y1="166" x2="508" y2="236" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#38bdf8" />
                  <stop offset="50%" stop-color="#0096c7" />
                  <stop offset="100%" stop-color="#155eea" />
                </linearGradient>
                <linearGradient id="seoEcoArrowSmo" x1="364" y1="466" x2="502" y2="368" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#a78bfa" />
                  <stop offset="100%" stop-color="#6d4aff" />
                </linearGradient>
                <linearGradient id="seoEcoArrowWaOut" x1="654" y1="248" x2="790" y2="162" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#0096c7" />
                  <stop offset="100%" stop-color="#128c7e" />
                </linearGradient>
                <linearGradient id="seoEcoArrowWaIn" x1="842" y1="234" x2="676" y2="282" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#25d366" />
                  <stop offset="100%" stop-color="#0096c7" />
                </linearGradient>
                <linearGradient id="seoEcoArrowMktIn" x1="842" y1="406" x2="676" y2="336" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#fdba74" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>
                <linearGradient id="seoEcoArrowMktOut" x1="652" y1="368" x2="790" y2="474" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#fb923c" />
                  <stop offset="100%" stop-color="#ea580c" />
                </linearGradient>

                <marker id="seoEcoHeadSeo" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#155eea" />
                </marker>
                <marker id="seoEcoHeadSeoSm" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="5" markerHeight="5" orient="auto">
                  <path d="M1,1 L9,5 L1,9 Z" fill="#0077b6" />
                </marker>
                <marker id="seoEcoHeadSmo" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#6d4aff" />
                </marker>
                <marker id="seoEcoHeadWaGreen" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#128c7e" />
                </marker>
                <marker id="seoEcoHeadWaTeal" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#0096c7" />
                </marker>
                <marker id="seoEcoHeadMkt" viewBox="0 0 12 12" refX="7" refY="6" markerWidth="6" markerHeight="6" orient="auto">
                  <path d="M1,1 L11,6 L1,11 L3.5,6 Z" fill="#ea580c" />
                </marker>
                <marker id="seoEcoHeadGray" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="5" markerHeight="5" orient="auto">
                  <path d="M1,1 L9,5 L1,9 Z" fill="#94a3b8" />
                </marker>
              </defs>

              <!-- ============================================================
                   TOP JOURNEY STAGE HEADERS (01 Discovery -> 02 Website -> 03 Chat & Follow-Up)
                   ============================================================ -->
              <g class="svg-stage-headers" aria-hidden="true">
                <rect x="190" y="38" width="212" height="26" rx="13" fill="#eff6ff" />
                <text x="296" y="56" text-anchor="middle" class="svg-zone-pill svg-zone-pill--seo">01 &middot; DISCOVERY</text>

                <rect x="478" y="38" width="204" height="26" rx="13" fill="#e0f2fe" />
                <text x="580" y="56" text-anchor="middle" class="svg-zone-pill svg-zone-pill--web">02 &middot; WEBSITE HUB</text>

                <rect x="752" y="38" width="224" height="26" rx="13" fill="#ecfdf5" />
                <text x="864" y="56" text-anchor="middle" class="svg-zone-pill svg-zone-pill--wa">03 &middot; CHAT &amp; RETAIN</text>
              </g>

              <!-- ============================================================
                   CONNECTOR 1: SEO4U -> Website (Always Active Core Flow + Technical Arc)
                   ============================================================ -->
              <g class="svg-arrow-group" id="seo-arrow-core">
                <path id="seo-path-visitors" class="arrow-stroke" d="M 386 170 L 432 170 Q 466 170 486 200 L 508 236" stroke="url(#seoEcoArrowSeo)" stroke-width="11" stroke-linecap="round" marker-end="url(#seoEcoHeadSeo)" />
                <circle class="flow-dot" r="4.3" fill="#ffffff" opacity="0.97">
                  <animateMotion dur="2.3s" repeatCount="indefinite">
                    <mpath href="#seo-path-visitors" />
                  </animateMotion>
                </circle>
                <circle class="flow-dot" r="3.7" fill="#e0f2fe" opacity="0.92">
                  <animateMotion dur="2.3s" begin="1.15s" repeatCount="indefinite">
                    <mpath href="#seo-path-visitors" />
                  </animateMotion>
                </circle>
                <text x="454" y="132" text-anchor="middle" class="svg-arrow-label">Brings search &amp;</text>
                <text x="454" y="150" text-anchor="middle" class="svg-arrow-label">AI visitors</text>

                <path id="seo-path-tech" d="M 380 220 Q 430 258 488 278" stroke="#0077b6" stroke-width="2.5" stroke-dasharray="6 5" stroke-linecap="round" fill="none" marker-end="url(#seoEcoHeadSeoSm)" />
                <text x="424" y="286" text-anchor="middle" class="svg-arrow-sublabel">Audits &amp; optimises</text>
                <text x="424" y="303" text-anchor="middle" class="svg-arrow-sublabel">website pages</text>
              </g>

              <!-- ============================================================
                   CONNECTOR 2: SMO4U -> Website + Brand Signal Synergy with SEO4U
                   ============================================================ -->
              <g class="svg-arrow-group" id="seo-arrow-smo">
                <path d="M 296 404 L 296 294" stroke="#8b5cf6" stroke-width="2.2" stroke-dasharray="5 5" stroke-linecap="round" fill="none" />
                <rect x="228" y="336" width="136" height="24" rx="12" fill="#f5f3ff" stroke="#ddd6fe" stroke-width="1.2" />
                <text x="296" y="353" text-anchor="middle" class="svg-micro-tag svg-micro-tag--smo">Brand signals</text>

                <path id="seo-path-smo" class="arrow-stroke" d="M 364 466 L 418 466 Q 454 466 474 426 L 502 368" stroke="url(#seoEcoArrowSmo)" stroke-width="10" stroke-linecap="round" marker-end="url(#seoEcoHeadSmo)" />
                <circle class="flow-dot" r="4" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.7s" repeatCount="indefinite">
                    <mpath href="#seo-path-smo" />
                  </animateMotion>
                </circle>
                <text x="432" y="494" text-anchor="middle" class="svg-arrow-label">Sends social</text>
                <text x="432" y="512" text-anchor="middle" class="svg-arrow-label">visitors</text>
              </g>

              <!-- ============================================================
                   CONNECTOR 3: Website <-> WhatsApp4U (Bidirectional Chat & Support)
                   ============================================================ -->
              <g class="svg-arrow-group" id="seo-arrow-wa">
                <path id="seo-path-wa-out" class="arrow-stroke" d="M 654 248 L 686 196 Q 704 162 740 162 L 790 162" stroke="url(#seoEcoArrowWaOut)" stroke-width="10" stroke-linecap="round" marker-end="url(#seoEcoHeadWaGreen)" />
                <path id="seo-path-wa-in" class="arrow-stroke" d="M 842 234 L 842 256 Q 842 282 812 282 L 676 282" stroke="url(#seoEcoArrowWaIn)" stroke-width="10" stroke-linecap="round" marker-end="url(#seoEcoHeadWaTeal)" />
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.6s" repeatCount="indefinite">
                    <mpath href="#seo-path-wa-out" />
                  </animateMotion>
                </circle>
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.6s" begin="1.3s" repeatCount="indefinite">
                    <mpath href="#seo-path-wa-in" />
                  </animateMotion>
                </circle>
                <text x="746" y="218" text-anchor="middle" class="svg-arrow-label">Instant chat</text>
                <text x="746" y="236" text-anchor="middle" class="svg-arrow-label">&amp; enquiries</text>
              </g>

              <!-- ============================================================
                   CONNECTOR 4: Website <-> Marketing4U (Bidirectional Email Follow-Up)
                   ============================================================ -->
              <g class="svg-arrow-group" id="seo-arrow-mkt">
                <path id="seo-path-mkt-in" class="arrow-stroke" d="M 842 406 L 842 362 Q 842 336 812 336 L 676 336" stroke="url(#seoEcoArrowMktIn)" stroke-width="10" stroke-linecap="round" marker-end="url(#seoEcoHeadMkt)" />
                <path id="seo-path-mkt-out" class="arrow-stroke" d="M 652 368 L 688 434 Q 706 474 742 474 L 790 474" stroke="url(#seoEcoArrowMktOut)" stroke-width="10" stroke-linecap="round" marker-end="url(#seoEcoHeadMkt)" />
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.8s" repeatCount="indefinite">
                    <mpath href="#seo-path-mkt-out" />
                  </animateMotion>
                </circle>
                <circle class="flow-dot" r="3.9" fill="#ffffff" opacity="0.95">
                  <animateMotion dur="2.8s" begin="1.4s" repeatCount="indefinite">
                    <mpath href="#seo-path-mkt-in" />
                  </animateMotion>
                </circle>
                <text x="750" y="396" text-anchor="middle" class="svg-arrow-label">Email follow-up</text>
                <text x="750" y="414" text-anchor="middle" class="svg-arrow-label">&amp; repeat sales</text>
              </g>

              <!-- ============================================================
                   NODE 1 (CORE HERO): SEO4U — Search & AI Discovery Engine (Prominent Core Solution!)
                   ============================================================ -->
              <g id="seo-hub-core">
                <circle cx="296" cy="192" r="102" fill="none" stroke="#93c5fd" stroke-width="1.8" opacity="0.9" />
                <circle class="hub-pulse-ring" cx="296" cy="192" r="91" fill="#dbeafe" fill-opacity="0.52" stroke="#155eea" stroke-opacity="0.32" stroke-width="1.8" />

                <!-- Prominent Highlighted CORE SOLUTION Pill Directly Over SEO4U (No Star) -->
                <g filter="url(#seoEcoCoreBadgeGlow)">
                  <rect x="200" y="74" width="192" height="32" rx="16" fill="url(#seoEcoGradCorePill)" stroke="#7dd3fc" stroke-width="1.5" />
                  <text x="296" y="95" text-anchor="middle" class="svg-core-pill-text">CORE SOLUTION</text>
                </g>

                <circle cx="296" cy="192" r="78" fill="url(#seoEcoGradHero)" filter="url(#seoEcoHeroGlow)" />
                <circle cx="296" cy="192" r="69" fill="none" stroke="#7dd3fc" stroke-opacity="0.52" stroke-width="1.6" stroke-dasharray="12 7" />
                <circle cx="296" cy="123" r="3.4" fill="#7dd3fc" />
                <circle cx="365" cy="192" r="3.4" fill="#7dd3fc" />
                <circle cx="227" cy="192" r="3.4" fill="#7dd3fc" />

                <!-- Mini Search / SERP / Local / AI Discovery UI inside SEO4U Hero Medallion -->
                <g transform="translate(246, 152)">
                  <rect x="0" y="0" width="100" height="80" rx="9" fill="#ffffff" stroke="#0b1626" stroke-width="1.5" />
                  <path d="M0 9 C0 4 4 0 9 0 H91 C96 0 100 4 100 9 V15 H0 Z" fill="#dbeafe" />
                  <circle cx="9" cy="7.5" r="2.3" fill="#ef4444" />
                  <circle cx="16.5" cy="7.5" r="2.3" fill="#f59e0b" />
                  <circle cx="24" cy="7.5" r="2.3" fill="#22c55e" />
                  <rect x="33" y="4.8" width="58" height="5.4" rx="2.7" fill="#ffffff" />

                  <!-- Search Query Bar -->
                  <rect x="7" y="20" width="86" height="14" rx="7" fill="#f1f5f9" stroke="#0096c7" stroke-width="1.2" />
                  <circle cx="15.5" cy="26.5" r="3.2" fill="none" stroke="#155eea" stroke-width="1.6" />
                  <line x1="18" y1="29" x2="20.5" y2="31.5" stroke="#155eea" stroke-width="1.6" stroke-linecap="round" />
                  <rect x="25" y="25" width="44" height="3.8" rx="1.9" fill="#0b3fa0" />
                  <path d="M84 22.5 L85.3 25.7 L88.5 27 L85.3 28.3 L84 31.5 L82.7 28.3 L79.5 27 L82.7 25.7 Z" fill="#0096c7" />

                  <!-- Featured Organic Result + Local Pin -->
                  <rect x="7" y="39" width="52" height="34" rx="5" fill="#eff6ff" />
                  <rect x="12" y="44" width="32" height="4.5" rx="2.2" fill="#155eea" />
                  <rect x="12" y="52" width="42" height="3.2" rx="1.6" fill="#64748b" />
                  <rect x="12" y="58" width="35" height="3.2" rx="1.6" fill="#94a3b8" />
                  <circle cx="15" cy="66.5" r="2.8" fill="#0096c7" />
                  <rect x="20.5" y="65" width="24" height="3" rx="1.5" fill="#0077b6" />

                  <!-- Compounding Organic Visibility Bars + Trend Line -->
                  <rect x="65" y="58" width="6.5" height="15" rx="2" fill="#f59e0b" />
                  <rect x="74.5" y="50" width="6.5" height="23" rx="2" fill="#22c55e" />
                  <rect x="84" y="41" width="6.5" height="32" rx="2" fill="#155eea" />
                  <path d="M65 55 L75 47 L81 49 L90 38" stroke="#0b3fa0" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                </g>

                <!-- Left-aligned Hero Copy for SEO4U -->
                <rect x="78" y="116" width="108" height="34" rx="17" fill="url(#seoEcoGradHero)" filter="url(#seoEcoShadowSoft)" />
                <text x="132" y="139" text-anchor="middle" class="svg-pill-text">SEO4U</text>

                <text x="186" y="168" text-anchor="end" class="svg-subhead">GET FOUND ON</text>
                <text x="186" y="186" text-anchor="end" class="svg-subhead">GOOGLE &amp; AI</text>
                <text x="186" y="207" text-anchor="end" class="svg-body">Brings buyers searching</text>
                <text x="186" y="225" text-anchor="end" class="svg-body">on Google, Maps &amp; AI</text>
                <text x="186" y="243" text-anchor="end" class="svg-body">straight to your site.</text>

                <rect x="42" y="254" width="144" height="24" rx="12" fill="#eff6ff" stroke="#93c5fd" stroke-width="1.2" />
                <text x="114" y="271" text-anchor="middle" class="svg-micro-tag">Crawl &middot; Index &middot; Rank</text>
              </g>

              <!-- ============================================================
                   NODE 2 (DESTINATION HUB): Website4U — Smart Toggle (Website4U <-> Your Website)
                   ============================================================ -->
              <g class="svg-service-group svg-web-hub-group" id="seo-node-web" data-service="web" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle Website4U or use your existing website">
                <rect id="seo-web-tag-bg" x="492" y="174" width="176" height="24" rx="12" fill="#e0f2fe" stroke="#bae6fd" stroke-width="1.2" />
                <text id="seo-web-tag-text" x="580" y="191" text-anchor="middle" class="svg-micro-tag">Website4U &middot; Connected</text>

                <g class="svg-medallion-lift">
                  <circle id="seo-web-outer-ring" cx="580" cy="304" r="94" fill="none" stroke="#bae6fd" stroke-width="1.5" opacity="0.82" />
                  <circle id="seo-web-main-circle" cx="580" cy="304" r="82" fill="url(#seoEcoGradWeb)" filter="url(#seoEcoWebGlow)" />
                  <circle id="seo-web-inner-dash" cx="580" cy="304" r="73" fill="none" stroke="#7dd3fc" stroke-opacity="0.46" stroke-width="1.5" stroke-dasharray="12 7" />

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

                <rect id="seo-web-pill-bg" x="504" y="408" width="152" height="36" rx="18" fill="url(#seoEcoGradWeb)" filter="url(#seoEcoShadowSoft)" />
                <text id="seo-web-pill-text" x="580" y="432" text-anchor="middle" class="svg-pill-text">Website4U</text>

                <text id="seo-web-subhead" x="580" y="464" text-anchor="middle" class="svg-subhead">YOUR WEBSITE HUB</text>
                <text id="seo-web-body-1" x="580" y="485" text-anchor="middle" class="svg-body">SEO-ready pages where</text>
                <text id="seo-web-body-2" x="580" y="503" text-anchor="middle" class="svg-body">visitors explore your</text>
                <text id="seo-web-body-3" x="580" y="521" text-anchor="middle" class="svg-body">offerings &amp; enquire.</text>
              </g>

              <!-- ============================================================
                   NODE 3 (COMPANION DISCOVERY): SMO4U — Social Media Optimisation
                   ============================================================ -->
              <g class="svg-service-group" id="seo-node-smo" data-service="smo" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle SMO4U">
                <path d="M 186 384 Q 234 384 252 412" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#seoEcoHeadGray)" />
                <circle cx="80" cy="384" r="8.5" fill="#64748b" />
                <path d="M 80 380 V 388 M 76 384 H 84" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="94" y="389" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="296" cy="474" r="64" fill="#ffffff" stroke="url(#seoEcoGradSmo)" stroke-width="4" filter="url(#seoEcoSmoGlow)" />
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

                <rect x="114" y="412" width="102" height="32" rx="16" fill="url(#seoEcoGradSmo)" />
                <text x="165" y="434" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">SMO4U</text>
                <text x="216" y="464" text-anchor="end" class="svg-subhead">GROW ON SOCIAL</text>
                <text x="216" y="482" text-anchor="end" class="svg-subhead">MEDIA</text>
                <text x="216" y="503" text-anchor="end" class="svg-body">Builds brand presence</text>
                <text x="216" y="521" text-anchor="end" class="svg-body">and guides social</text>
                <text x="216" y="539" text-anchor="end" class="svg-body">visitors to your site.</text>
              </g>

              <!-- ============================================================
                   NODE 4 (INSTANT CONVERSATION): WhatsApp4U — WhatsApp Business API
                   ============================================================ -->
              <g class="svg-service-group" id="seo-node-wa" data-service="wa" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle WhatsApp4U">
                <path d="M 974 82 Q 928 82 906 108" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#seoEcoHeadGray)" />
                <circle cx="990" cy="82" r="8.5" fill="#64748b" />
                <path d="M 990 78 V 86 M 986 82 H 994" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="1004" y="87" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="864" cy="166" r="64" fill="#ffffff" stroke="url(#seoEcoGradWa)" stroke-width="4" filter="url(#seoEcoWaGlow)" />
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

                <rect x="944" y="110" width="140" height="32" rx="16" fill="url(#seoEcoGradWa)" />
                <text x="1014" y="132" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">WhatsApp4U</text>
                <text x="944" y="162" text-anchor="start" class="svg-subhead">CHAT &amp; CLOSE</text>
                <text x="944" y="180" text-anchor="start" class="svg-subhead">FASTER</text>
                <text x="944" y="201" text-anchor="start" class="svg-body">Turns search visitors</text>
                <text x="944" y="219" text-anchor="start" class="svg-body">into instant WhatsApp</text>
                <text x="944" y="237" text-anchor="start" class="svg-body">enquiries &amp; support.</text>
              </g>

              <!-- ============================================================
                   NODE 5 (NURTURE & RETENTION): Marketing4U — Email Marketing
                   ============================================================ -->
              <g class="svg-service-group" id="seo-node-mkt" data-service="mkt" tabindex="0" role="button" aria-pressed="true" aria-label="Toggle Marketing4U">
                <path d="M 974 384 Q 928 384 906 412" stroke="#94a3b8" stroke-width="1.6" stroke-dasharray="5 5" fill="none" marker-end="url(#seoEcoHeadGray)" />
                <circle cx="990" cy="384" r="8.5" fill="#64748b" />
                <path d="M 990 380 V 388 M 986 384 H 994" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                <text x="1004" y="389" class="svg-add-text">Add anytime</text>

                <g class="svg-medallion-lift">
                  <circle cx="864" cy="474" r="64" fill="#ffffff" stroke="url(#seoEcoGradMkt)" stroke-width="4" filter="url(#seoEcoMktGlow)" />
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

                <rect x="944" y="412" width="140" height="32" rx="16" fill="url(#seoEcoGradMkt)" />
                <text x="1014" y="434" text-anchor="middle" class="svg-pill-text svg-pill-text--sm">Marketing4U</text>
                <text x="944" y="464" text-anchor="start" class="svg-subhead">BRING CUSTOMERS</text>
                <text x="944" y="482" text-anchor="start" class="svg-subhead">BACK</text>
                <text x="944" y="503" text-anchor="start" class="svg-body">Opt-in email follow-ups</text>
                <text x="944" y="521" text-anchor="start" class="svg-body">that nurture leads into</text>
                <text x="944" y="539" text-anchor="start" class="svg-body">repeat buyers.</text>
              </g>
            </svg>
          </div>

          <!-- ================================================================
               MOBILE SEARCH-TO-GROWTH ECOSYSTEM ILLUSTRATION (<= 820px)
               ================================================================ -->
          <div class="w4u-meco-card" aria-label="SEO4U Search-to-Growth Ecosystem — Get found on Google, Maps and AI answers">
            <div class="w4u-meco-head">
              <strong class="w4u-meco-title">SEO4U &bull; SEARCH-TO-GROWTH ECOSYSTEM</strong>
              <span class="w4u-meco-sub">GET FOUND ON GOOGLE, MAPS &amp; AI ANSWERS</span>
            </div>

            <div class="w4u-meco-stage">
              <svg class="w4u-meco-svg" viewBox="0 0 540 964" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Vertical SEO4U Search-to-Growth ecosystem diagram showing SEO4U as the Core Solution at the top discovery layer alongside SMO4U, driving visitors to Website4U, which connects with Marketing4U and WhatsApp4U">
                <defs>
                  <filter id="smShadowSoft" x="-20%" y="-20%" width="140%" height="140%">
                    <feDropShadow dx="0" dy="6" stdDeviation="8" flood-color="#0b1626" flood-opacity="0.14" />
                  </filter>
                  <filter id="smCoreGlow" x="-25%" y="-35%" width="150%" height="170%">
                    <feDropShadow dx="0" dy="5" stdDeviation="9" flood-color="#155eea" flood-opacity="0.36" />
                  </filter>
                  <filter id="smHeroGlow" x="-25%" y="-25%" width="150%" height="150%">
                    <feDropShadow dx="0" dy="8" stdDeviation="14" flood-color="#155eea" flood-opacity="0.32" />
                  </filter>
                  <filter id="smWebGlow" x="-25%" y="-25%" width="150%" height="150%">
                    <feDropShadow dx="0" dy="7" stdDeviation="12" flood-color="#0077b6" flood-opacity="0.25" />
                  </filter>
                  <filter id="smNodeShadow" x="-25%" y="-25%" width="150%" height="150%">
                    <feDropShadow dx="0" dy="6" stdDeviation="9" flood-color="#0b1626" flood-opacity="0.11" />
                  </filter>

                  <linearGradient id="smGradCore" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0b3fa0" />
                    <stop offset="55%" stop-color="#155eea" />
                    <stop offset="100%" stop-color="#0096c7" />
                  </linearGradient>
                  <linearGradient id="smGradHero" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0b3fa0" />
                    <stop offset="52%" stop-color="#155eea" />
                    <stop offset="100%" stop-color="#0096c7" />
                  </linearGradient>
                  <linearGradient id="smGradWeb" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#0b3fa0" />
                    <stop offset="55%" stop-color="#0077b6" />
                    <stop offset="100%" stop-color="#0096c7" />
                  </linearGradient>
                  <linearGradient id="smGradSmo" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#8b5cf6" />
                    <stop offset="100%" stop-color="#6d4aff" />
                  </linearGradient>
                  <linearGradient id="smGradMkt" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#fb923c" />
                    <stop offset="100%" stop-color="#ea580c" />
                  </linearGradient>
                  <linearGradient id="smGradWa" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#34d399" />
                    <stop offset="100%" stop-color="#16a34a" />
                  </linearGradient>

                  <linearGradient id="smArrowSeo" x1="184" y1="158" x2="248" y2="360" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#38bdf8" />
                    <stop offset="50%" stop-color="#0096c7" />
                    <stop offset="100%" stop-color="#155eea" />
                  </linearGradient>
                  <linearGradient id="smArrowSmo" x1="364" y1="158" x2="292" y2="360" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#a78bfa" />
                    <stop offset="100%" stop-color="#6d4aff" />
                  </linearGradient>
                  <linearGradient id="smArrowMktUp" x1="118" y1="684" x2="174" y2="540" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#fb923c" />
                    <stop offset="100%" stop-color="#ea580c" />
                  </linearGradient>
                  <linearGradient id="smArrowMktDown" x1="248" y1="664" x2="192" y2="744" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#fb923c" />
                    <stop offset="100%" stop-color="#ea580c" />
                  </linearGradient>
                  <linearGradient id="smArrowWaUp" x1="422" y1="684" x2="366" y2="540" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#34d399" />
                    <stop offset="100%" stop-color="#0d9488" />
                  </linearGradient>
                  <linearGradient id="smArrowWaDown" x1="292" y1="664" x2="348" y2="744" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#0096c7" />
                    <stop offset="100%" stop-color="#0d9488" />
                  </linearGradient>

                  <marker id="smHeadSeo" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#155eea" />
                  </marker>
                  <marker id="smHeadSmo" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#6d4aff" />
                  </marker>
                  <marker id="smHeadMkt" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#ea580c" />
                  </marker>
                  <marker id="smHeadWa" viewBox="0 0 12 12" refX="6.5" refY="6" markerWidth="3.1" markerHeight="3.1" orient="auto">
                    <path d="M1,1 L11,6 L1,11 L3.2,6 Z" fill="#0d9488" />
                  </marker>
                  <marker id="smHeadGray" viewBox="0 0 10 10" refX="6" refY="5" markerWidth="4.6" markerHeight="4.6" orient="auto">
                    <path d="M1,1 L9,5 L1,9 Z" fill="#94a3b8" />
                  </marker>
                </defs>

                <!-- BRAND SIGNALS SYNERGY LINK: SEO4U <-> SMO4U -->
                <g aria-hidden="true">
                  <path d="M 184 98 L 364 98" stroke="#8b5cf6" stroke-width="2" stroke-dasharray="5 5" stroke-linecap="round" fill="none" />
                  <rect x="220" y="86" width="108" height="24" rx="12" fill="#f5f3ff" />
                  <text x="274" y="102.5" text-anchor="middle" class="wm-micro-tag wm-micro-tag--smo">Brand signals</text>
                </g>

                <!-- UPPER FLOW ARROWS: SEO4U (Core) & SMO4U -> Website4U Hub -->
                <g class="wm-arrow-group">
                  <path id="smPathSeo" d="M 182 158 L 222 158 Q 248 158 248 184 L 248 352" stroke="url(#smArrowSeo)" stroke-width="10.5" stroke-linecap="round" marker-end="url(#smHeadSeo)" />
                  <circle class="wm-flow-dot" r="3.9" fill="#ffffff" opacity="0.96">
                    <animateMotion dur="2.3s" repeatCount="indefinite">
                      <mpath href="#smPathSeo" />
                    </animateMotion>
                  </circle>
                  <text x="205" y="204" text-anchor="middle" class="wm-arrow-label">Brings</text>
                  <text x="205" y="220" text-anchor="middle" class="wm-arrow-label">search &amp;</text>
                  <text x="205" y="236" text-anchor="middle" class="wm-arrow-label">AI visitors</text>
                </g>

                <g class="wm-arrow-group">
                  <path id="smPathSmo" d="M 366 158 L 318 158 Q 292 158 292 184 L 292 352" stroke="url(#smArrowSmo)" stroke-width="9.5" stroke-linecap="round" marker-end="url(#smHeadSmo)" />
                  <circle class="wm-flow-dot" r="3.7" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.7s" repeatCount="indefinite">
                      <mpath href="#smPathSmo" />
                    </animateMotion>
                  </circle>
                  <text x="336" y="204" text-anchor="middle" class="wm-arrow-label">Sends</text>
                  <text x="336" y="220" text-anchor="middle" class="wm-arrow-label">social</text>
                  <text x="336" y="236" text-anchor="middle" class="wm-arrow-label">visitors</text>
                </g>

                <!-- LOWER FLOW ARROWS: Website4U <-> Marketing4U & WhatsApp4U -->
                <g class="wm-arrow-group">
                  <path id="smPathMktUp" d="M 118 684 L 118 596 Q 118 564 150 550 L 168 542" stroke="url(#smArrowMktUp)" stroke-width="9.5" stroke-linecap="round" marker-end="url(#smHeadMkt)" />
                  <path id="smPathMktDown" d="M 248 664 L 248 718 Q 248 744 222 744 L 202 744" stroke="url(#smArrowMktDown)" stroke-width="9.5" stroke-linecap="round" marker-end="url(#smHeadMkt)" />
                  <circle class="wm-flow-dot" r="3.6" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.8s" repeatCount="indefinite">
                      <mpath href="#smPathMktDown" />
                    </animateMotion>
                  </circle>
                  <circle class="wm-flow-dot" r="3.6" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.8s" begin="1.4s" repeatCount="indefinite">
                      <mpath href="#smPathMktUp" />
                    </animateMotion>
                  </circle>
                  <text x="202" y="688" text-anchor="middle" class="wm-arrow-label">Email follow-up</text>
                  <text x="202" y="704" text-anchor="middle" class="wm-arrow-label">&amp; repeat sales</text>
                </g>

                <g class="wm-arrow-group">
                  <path id="smPathWaUp" d="M 422 684 L 422 596 Q 422 564 390 550 L 372 542" stroke="url(#smArrowWaUp)" stroke-width="9.5" stroke-linecap="round" marker-end="url(#smHeadWa)" />
                  <path id="smPathWaDown" d="M 292 664 L 292 718 Q 292 744 318 744 L 338 744" stroke="url(#smArrowWaDown)" stroke-width="9.5" stroke-linecap="round" marker-end="url(#smHeadWa)" />
                  <circle class="wm-flow-dot" r="3.6" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.6s" repeatCount="indefinite">
                      <mpath href="#smPathWaDown" />
                    </animateMotion>
                  </circle>
                  <circle class="wm-flow-dot" r="3.6" fill="#ffffff" opacity="0.95">
                    <animateMotion dur="2.6s" begin="1.3s" repeatCount="indefinite">
                      <mpath href="#smPathWaUp" />
                    </animateMotion>
                  </circle>
                  <text x="338" y="688" text-anchor="middle" class="wm-arrow-label">Instant chat</text>
                  <text x="338" y="704" text-anchor="middle" class="wm-arrow-label">&amp; enquiries</text>
                </g>

                <!-- TOP-LEFT HERO HUB (CORE SOLUTION): SEO4U -->
                <g id="sm-hub-seo">
                  <circle cx="118" cy="158" r="80" fill="none" stroke="#93c5fd" stroke-width="1.6" opacity="0.88" />
                  <circle cx="118" cy="158" r="73" fill="#dbeafe" fill-opacity="0.52" stroke="#155eea" stroke-opacity="0.32" stroke-width="1.6" />

                  <g filter="url(#smCoreGlow)">
                    <rect x="30" y="34" width="176" height="32" rx="16" fill="url(#smGradCore)" />
                    <text x="118" y="55" text-anchor="middle" class="wm-core-pill-text">CORE SOLUTION</text>
                  </g>

                  <circle cx="118" cy="158" r="65" fill="url(#smGradHero)" filter="url(#smHeroGlow)" />
                  <circle cx="118" cy="158" r="57" fill="none" stroke="#7dd3fc" stroke-opacity="0.52" stroke-width="1.4" stroke-dasharray="10 6" />
                  <circle cx="61" cy="158" r="3" fill="#7dd3fc" />
                  <circle cx="175" cy="158" r="3" fill="#7dd3fc" />

                  <!-- Mini Search / SERP / Local / AI Discovery UI -->
                  <g transform="translate(75, 124)">
                    <rect x="0" y="0" width="86" height="68" rx="7" fill="#ffffff" stroke="#0b1626" stroke-width="1.4" />
                    <path d="M0 7 C0 3.2 3.2 0 7 0 H79 C82.8 0 86 3.2 86 7 V13 H0 Z" fill="#dbeafe" />
                    <circle cx="8" cy="6.5" r="2" fill="#ef4444" />
                    <circle cx="14.5" cy="6.5" r="2" fill="#f59e0b" />
                    <circle cx="21" cy="6.5" r="2" fill="#22c55e" />
                    <rect x="29" y="4.2" width="49" height="4.6" rx="2.3" fill="#ffffff" />

                    <rect x="6" y="17" width="74" height="12" rx="6" fill="#f1f5f9" stroke="#0096c7" stroke-width="1.1" />
                    <circle cx="13.5" cy="22.8" r="2.7" fill="none" stroke="#155eea" stroke-width="1.5" />
                    <line x1="15.5" y1="24.8" x2="17.8" y2="27" stroke="#155eea" stroke-width="1.5" stroke-linecap="round" />
                    <rect x="22" y="21.2" width="38" height="3.2" rx="1.6" fill="#0b3fa0" />
                    <path d="M72 19 L73.1 21.8 L75.9 22.9 L73.1 24 L72 26.8 L70.9 24 L68.1 22.9 L70.9 21.8 Z" fill="#0096c7" />

                    <rect x="6" y="33" width="44" height="29" rx="4.5" fill="#eff6ff" />
                    <rect x="10" y="37.5" width="27" height="3.8" rx="1.9" fill="#155eea" />
                    <rect x="10" y="44" width="35" height="2.8" rx="1.4" fill="#64748b" />
                    <rect x="10" y="49.5" width="29" height="2.8" rx="1.4" fill="#94a3b8" />
                    <circle cx="13" cy="56.5" r="2.4" fill="#0096c7" />
                    <rect x="17.5" y="55.2" width="20" height="2.6" rx="1.3" fill="#0077b6" />

                    <rect x="56" y="49" width="5.5" height="13" rx="1.8" fill="#f59e0b" />
                    <rect x="64" y="42" width="5.5" height="20" rx="1.8" fill="#22c55e" />
                    <rect x="72" y="34.5" width="5.5" height="27.5" rx="1.8" fill="#155eea" />
                    <path d="M56 46.5 L64.5 39.5 L70 41 L77.5 32" stroke="#0b3fa0" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                  </g>

                  <rect x="64" y="214" width="108" height="32" rx="16" fill="url(#smGradHero)" filter="url(#smShadowSoft)" />
                  <text x="118" y="235.5" text-anchor="middle" class="wm-pill-text">SEO4U</text>

                  <text x="118" y="266" text-anchor="middle" class="wm-subhead">GET FOUND ON</text>
                  <text x="118" y="284" text-anchor="middle" class="wm-subhead">GOOGLE &amp; AI</text>
                  <text x="118" y="304" text-anchor="middle" class="wm-body">Brings buyers searching</text>
                  <text x="118" y="321" text-anchor="middle" class="wm-body">on Google, Maps &amp; AI</text>
                  <text x="118" y="338" text-anchor="middle" class="wm-body">straight to your site.</text>
                </g>

                <!-- TOP-RIGHT COMPANION DISCOVERY: SMO4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-smo4u' ) ); ?>" aria-label="Explore SMO4U — Grow on social media">
                  <g id="sm-node-smo">
                    <circle cx="404" cy="24" r="9" fill="#5b708b" />
                    <path d="M 404 20 V 28 M 400 24 H 408" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <text x="418" y="29" class="wm-add-text">Add anytime</text>
                    <path d="M 498 38 Q 496 60 476 64" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4" fill="none" marker-end="url(#smHeadGray)" />

                    <rect x="373" y="48" width="98" height="32" rx="16" fill="url(#smGradSmo)" filter="url(#smShadowSoft)" />
                    <text x="422" y="69.5" text-anchor="middle" class="wm-pill-text">SMO4U</text>

                    <g class="wm-medallion">
                      <circle cx="422" cy="158" r="60" fill="#ffffff" stroke="url(#smGradSmo)" stroke-width="3.6" filter="url(#smNodeShadow)" />
                      <circle cx="422" cy="158" r="51" fill="#f5f3ff" stroke="#a78bfa" stroke-width="1.8" />
                      <g transform="translate(384, 121)">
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

                    <text x="422" y="242" text-anchor="middle" class="wm-subhead">GROW ON</text>
                    <text x="422" y="260" text-anchor="middle" class="wm-subhead">SOCIAL MEDIA</text>
                    <text x="422" y="280" text-anchor="middle" class="wm-body">Builds brand presence</text>
                    <text x="422" y="297" text-anchor="middle" class="wm-body">and guides social</text>
                    <text x="422" y="314" text-anchor="middle" class="wm-body">visitors to your site.</text>
                  </g>
                </a>

                <!-- MIDDLE DESTINATION HUB: Website4U (or Existing Website) -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-website4u' ) ); ?>" aria-label="Explore Website4U — Your website hub">
                  <g id="sm-node-web">
                    <rect x="172" y="368" width="196" height="24" rx="12" fill="#e0f2fe" />
                    <text x="270" y="384.5" text-anchor="middle" class="wm-micro-tag">Website4U &middot; Or Existing Site</text>

                    <g class="wm-medallion">
                      <circle cx="270" cy="480" r="82" fill="none" stroke="#bae6fd" stroke-width="1.5" opacity="0.86" />
                      <circle cx="270" cy="480" r="70" fill="url(#smGradWeb)" filter="url(#smWebGlow)" />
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
                        <rect x="13" y="38" width="18" height="2.8" rx="1.4" fill="#93c5fd" />
                        <rect x="55" y="23.5" width="30" height="19" rx="3.5" fill="#e0f2fe" />
                        <path d="M58 39.5 L65.5 31 L71.5 36.5 L77.5 29 L82.5 39.5 Z" fill="#0096c7" />
                        <rect x="7" y="51.5" width="25" height="18.5" rx="3" fill="#eff6ff" />
                        <circle cx="19.5" cy="58" r="3.3" fill="#155eea" />
                        <rect x="11.5" y="64" width="16" height="2.4" rx="1.2" fill="#94a3b8" />
                        <rect x="36.5" y="51.5" width="25" height="18.5" rx="3" fill="#f5f3ff" />
                        <circle cx="49" cy="58" r="3.3" fill="#6d4aff" />
                        <rect x="41" y="64" width="16" height="2.4" rx="1.2" fill="#94a3b8" />
                        <rect x="66" y="51.5" width="25" height="18.5" rx="3" fill="#ecfdf5" />
                        <circle cx="78.5" cy="58" r="3.3" fill="#16a34a" />
                        <rect x="70.5" y="64" width="16" height="2.4" rx="1.2" fill="#94a3b8" />
                      </g>
                    </g>

                    <rect x="202" y="538" width="136" height="32" rx="16" fill="url(#smGradWeb)" filter="url(#smShadowSoft)" />
                    <text x="270" y="559.5" text-anchor="middle" class="wm-pill-text wm-pill-text--lg">Website4U</text>

                    <text x="270" y="593" text-anchor="middle" class="wm-subhead">YOUR WEBSITE HUB</text>
                    <text x="270" y="612" text-anchor="middle" class="wm-body">SEO-ready pages where</text>
                    <text x="270" y="629" text-anchor="middle" class="wm-body">visitors explore your</text>
                    <text x="270" y="646" text-anchor="middle" class="wm-body">offerings &amp; enquire.</text>
                  </g>
                </a>

                <!-- BOTTOM-LEFT SPOKE: Marketing4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>" aria-label="Explore Marketing4U — Bring customers back">
                  <g id="sm-node-mkt">
                    <circle cx="34" cy="636" r="9" fill="#5b708b" />
                    <path d="M 34 632 V 640 M 30 636 H 38" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <text x="48" y="641" class="wm-add-text">Add</text>
                    <text x="26" y="658" class="wm-add-text">anytime</text>
                    <path d="M 44 666 Q 48 686 64 696" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4" fill="none" marker-end="url(#smHeadGray)" />

                    <g class="wm-medallion">
                      <circle cx="118" cy="744" r="60" fill="#ffffff" stroke="url(#smGradMkt)" stroke-width="3.6" filter="url(#smNodeShadow)" />
                      <circle cx="118" cy="744" r="51" fill="#fff7ed" stroke="#fb923c" stroke-width="1.8" />
                      <g transform="translate(82, 707)">
                        <path d="M8 21 H38 L27.5 38 V51 L18.5 47.5 V38 Z" fill="#ea580c" stroke="#7c2d12" stroke-width="1.5" stroke-linejoin="round" />
                        <circle cx="23" cy="59" r="7" fill="#fbbf24" stroke="#7c2d12" stroke-width="1.4" />
                        <path d="M20 59 L22.2 61.2 L26.4 57" stroke="#7c2d12" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                        <rect x="42" y="13" width="23" height="16" rx="3" fill="#ffffff" stroke="#7c2d12" stroke-width="1.5" />
                        <path d="M43 15 L53.5 22.5 L64 15" stroke="#ea580c" stroke-width="1.5" fill="none" />
                        <circle cx="53.5" cy="49.5" r="12" fill="#ffffff" stroke="#ea580c" stroke-width="1.9" />
                        <path d="M48.8 47.5 A5.5 5.5 0 0 1 58.2 46.8 M58.2 51.5 A5.5 5.5 0 0 1 48.8 52.2" stroke="#ea580c" stroke-width="1.9" stroke-linecap="round" fill="none" />
                      </g>
                    </g>

                    <rect x="53" y="814" width="130" height="32" rx="16" fill="url(#smGradMkt)" filter="url(#smShadowSoft)" />
                    <text x="118" y="835.5" text-anchor="middle" class="wm-pill-text">Marketing4U</text>

                    <text x="118" y="864" text-anchor="middle" class="wm-subhead">BRING CUSTOMERS</text>
                    <text x="118" y="882" text-anchor="middle" class="wm-subhead">BACK</text>
                    <text x="118" y="902" text-anchor="middle" class="wm-body">Opt-in email follow-ups</text>
                    <text x="118" y="919" text-anchor="middle" class="wm-body">that nurture leads into</text>
                    <text x="118" y="936" text-anchor="middle" class="wm-body">repeat buyers.</text>
                  </g>
                </a>

                <!-- BOTTOM-RIGHT SPOKE: WhatsApp4U -->
                <a class="w4u-meco-link" href="<?php echo esc_url( build4u_page_url( 'services-whatsapp4u' ) ); ?>" aria-label="Explore WhatsApp4U — Chat and close faster">
                  <g id="sm-node-wa">
                    <circle cx="468" cy="636" r="9" fill="#5b708b" />
                    <path d="M 468 632 V 640 M 464 636 H 472" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" />
                    <text x="482" y="641" class="wm-add-text">Add</text>
                    <text x="460" y="658" class="wm-add-text">anytime</text>
                    <path d="M 496 666 Q 492 686 476 696" stroke="#94a3b8" stroke-width="1.5" stroke-dasharray="4 4" fill="none" marker-end="url(#smHeadGray)" />

                    <g class="wm-medallion">
                      <circle cx="422" cy="744" r="60" fill="#ffffff" stroke="url(#smGradWa)" stroke-width="3.6" filter="url(#smNodeShadow)" />
                      <circle cx="422" cy="744" r="51" fill="#ecfdf5" stroke="#34d399" stroke-width="1.8" />
                      <g transform="translate(386, 704)">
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

                    <rect x="357" y="814" width="130" height="32" rx="16" fill="url(#smGradWa)" filter="url(#smShadowSoft)" />
                    <text x="422" y="835.5" text-anchor="middle" class="wm-pill-text">WhatsApp4U</text>

                    <text x="422" y="864" text-anchor="middle" class="wm-subhead">CHAT &amp; CLOSE</text>
                    <text x="422" y="882" text-anchor="middle" class="wm-subhead">FASTER</text>
                    <text x="422" y="902" text-anchor="middle" class="wm-body">Turns search visitors</text>
                    <text x="422" y="919" text-anchor="middle" class="wm-body">into instant WhatsApp</text>
                    <text x="422" y="936" text-anchor="middle" class="wm-body">enquiries &amp; support.</text>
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
     SECTION 01: FIVE MODERN SEARCH METHODS — SEO, GEO, AIO, SXO & AEO (#search-methods)
     ========================================================================== -->
<section class="w4u-section seo-methods-section" id="search-methods" aria-labelledby="search-methods-title" data-seo-methods>
  <div class="container">
    <header class="w4u-head reveal">
      <div>
        <span class="eyebrow">01 &middot; FIVE FAMOUS MODERN SEARCH METHODS</span>
        <h2 class="section-title" id="search-methods-title">Search has changed. <span class="text-gradient">We prepare your business for all five ways people look.</span></h2>
      </div>
      <p class="section-copy">A few years ago, people only typed two or three keywords into Google. Today, SME buyers, startup customers, and industry procurement teams search on Google, read AI summaries, ask full voice questions, and compare mobile pages in seconds. Here is what each of today’s five famous search methods means in simple words — and why all five matter together inside SEO4U.</p>
    </header>

    <div class="seo-methods-shell reveal" style="--delay:80ms">
      <div class="seo-methods-toolbar">
        <div class="seo-methods-toolbar-left">
          <span class="seo-methods-dots" aria-hidden="true">
            <i style="background:#00708F"></i>
            <i style="background:#0096C7"></i>
            <i style="background:#0284C7"></i>
            <i style="background:#0E7490"></i>
            <i style="background:#00B4D8"></i>
          </span>
          <strong class="seo-methods-toolbar-title">5-Method SEO4U Framework &mdash; Tap any card below to see how each method supports the others</strong>
        </div>
        <button type="button" class="seo-methods-reset" data-method-reset hidden>View All 5 Together</button>
      </div>

      <div class="seo-methods-synergy" data-method-note aria-live="polite">
        <span class="seo-methods-synergy-dot" aria-hidden="true"></span>
        <p><strong>How all 5 work as one:</strong> SEO, GEO, AIO, SXO, and AEO are not five separate bills — they work together on the same clear pages so buyers find you on Google, see you recommended in AI answers, and contact you effortlessly.</p>
      </div>

      <div class="seo-methods-grid" role="list" aria-label="Five connected search optimisation methods" data-spot-group>
        <!-- 01: SEO -->
        <article class="seo-method-card w4u-spot" role="listitem" data-method="seo" style="--m-acc:#00708F; --m-bg:#EDF6FB;" tabindex="0" aria-pressed="false">
          <div class="seo-method-top">
            <span class="seo-method-pill">01 &middot; SEO</span>
            <span class="seo-method-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.8-3.8"/><path d="m8.5 12.5 2-2.2 1.8 1.6 2.5-3"/></svg></span>
          </div>
          <span class="seo-method-fullname">Search Engine Optimisation</span>
          <h3 class="seo-method-title">Show Up Clearly on Google Search &amp; Maps</h3>
          <p class="seo-method-desc"><strong>What it means:</strong> Preparing your website pages, headings, technical health, and Google Business Profile so search engines clearly read and rank your offerings. <strong>Why it matters:</strong> People searching on Google already want a solution today — appearing naturally brings steady enquiries without paying per click.</p>
          <div class="seo-method-focus"><strong>Best for:</strong> Google organic rankings, local city searches &amp; Maps visibility.</div>
        </article>

        <!-- 02: GEO -->
        <article class="seo-method-card w4u-spot" role="listitem" data-method="geo" style="--m-acc:#0096C7; --m-bg:#EAF6FC;" tabindex="0" aria-pressed="false">
          <div class="seo-method-top">
            <span class="seo-method-pill">02 &middot; GEO</span>
            <span class="seo-method-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 2.1 6.3L20.5 12l-6.4 2.2L12 20.5l-2.1-6.3L3.5 12l6.4-2.7L12 3Z"/></svg></span>
          </div>
          <span class="seo-method-fullname">Generative Engine Optimisation</span>
          <h3 class="seo-method-title">Get Named in AI Search Summaries</h3>
          <p class="seo-method-desc"><strong>What it means:</strong> Writing clear, factual, proof-backed service pages with real specifics so AI tools like Google AI Overviews, ChatGPT, Gemini, and Perplexity feel confident quoting your brand. <strong>Why it matters:</strong> More buyers now read AI-generated comparisons before clicking any website link.</p>
          <div class="seo-method-focus"><strong>Best for:</strong> AI Overview citations, brand mentions &amp; buyer shortlists.</div>
        </article>

        <!-- 03: AIO -->
        <article class="seo-method-card w4u-spot" role="listitem" data-method="aio" style="--m-acc:#0284C7; --m-bg:#E6F4FB;" tabindex="0" aria-pressed="false">
          <div class="seo-method-top">
            <span class="seo-method-pill">03 &middot; AIO</span>
            <span class="seo-method-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg></span>
          </div>
          <span class="seo-method-fullname">AI Optimisation</span>
          <h3 class="seo-method-title">Make Your Business Facts Unmistakable to AI</h3>
          <p class="seo-method-desc"><strong>What it means:</strong> Keeping your business facts — services, products, cities served, and clean background data labels — consistent across your site so AI systems never misread what you do. <strong>Why it matters:</strong> When AI clearly understands who you serve and where you operate, it matches you to the right buyers.</p>
          <div class="seo-method-focus"><strong>Best for:</strong> Clear business identity, structured facts &amp; accurate AI matching.</div>
        </article>

        <!-- 04: SXO -->
        <article class="seo-method-card seo-method-card--wide w4u-spot" role="listitem" data-method="sxo" style="--m-acc:#0E7490; --m-bg:#EBF8FB;" tabindex="0" aria-pressed="false">
          <div class="seo-method-top">
            <span class="seo-method-pill">04 &middot; SXO</span>
            <span class="seo-method-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></span>
          </div>
          <span class="seo-method-fullname">Search Experience Optimisation</span>
          <h3 class="seo-method-title">Turn Search Clicks Into Comfortable Enquiries</h3>
          <p class="seo-method-desc"><strong>What it means:</strong> Caring for the human experience right after someone clicks from search — fast loading on phones, calm readable sections, clear proof, and simple enquiry or WhatsApp buttons. <strong>Why it matters:</strong> High rankings do not help your business if visitors arrive on a slow, confusing page and leave without reaching out.</p>
          <div class="seo-method-focus"><strong>Best for:</strong> Mobile comfort, lower bounce rates &amp; turning visitors into enquiries.</div>
        </article>

        <!-- 05: AEO -->
        <article class="seo-method-card seo-method-card--wide w4u-spot" role="listitem" data-method="aeo" style="--m-acc:#0077B6; --m-bg:#EAF6FD;" tabindex="0" aria-pressed="false">
          <div class="seo-method-top">
            <span class="seo-method-pill">05 &middot; AEO</span>
            <span class="seo-method-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 2.8-3 2.8"/><line x1="12" y1="16.5" x2="12.01" y2="16.5"/></svg></span>
          </div>
          <span class="seo-method-fullname">Answer Engine Optimisation</span>
          <h3 class="seo-method-title">Win Direct Question Boxes &amp; Voice Searches</h3>
          <p class="seo-method-desc"><strong>What it means:</strong> Answering the exact everyday questions buyers ask — about pricing factors, timelines, comparisons, and suitability — in short, helpful paragraphs and FAQs on your pages. <strong>Why it matters:</strong> Customers increasingly type or speak complete questions, and AEO places your direct answer right at the top.</p>
          <div class="seo-method-focus"><strong>Best for:</strong> Featured answer snippets, “People Also Ask” boxes &amp; voice search.</div>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 01: PROFESSIONAL SEO FOR BUSINESS GROWTH — Split Showcase (#split-craft)
     ========================================================================== -->
<section class="w4u-section w4u-split" id="split-craft" aria-labelledby="split-craft-title">
  <div class="container w4u-split-grid">
    <figure class="w4u-split-figure reveal" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--left w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/seo4u-craft.jpg' ) ); ?>" width="960" height="720" alt="Search strategists reviewing Google, Maps, and AI search visibility for an Indian business." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>Search for Real Buyers</strong><small>Google · Maps · AI Answers</small></div>
      </figcaption>
    </figure>

    <div class="w4u-split-copy reveal" style="--delay:80ms">
      <span class="eyebrow">02 · START WITH YOUR CURRENT SITE OR A NEW ONE</span>
      <h2 class="section-title" id="split-craft-title">Thoughtful search work built on <span class="text-gradient">how your customers actually ask.</span></h2>
      <p class="section-copy">You do not need to buy a whole package to begin improving search visibility. If you already have a working website, SEO4U audits and improves it step by step. And if you are building from scratch and want a true SEO-ready website from day one, we pair <strong><a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-website4u' ) ); ?>">Website4U</a> + SEO4U</strong> seamlessly inside <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'home' ) ); ?>">our 5-in-1 ecosystem</a>.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Real buyer phrases, not empty traffic</strong><p>Whether you run a local SME, an early startup, or an industrial plant, we focus on the practical questions and searches people type right before asking for a quote or appointment.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Clean behind-the-scenes health</strong><p>We fix hidden indexing blocks, messy page titles, slow mobile images, and missing business labels so both Google and AI search tools understand your pages effortlessly.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Get Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 02: End-to-End Flowchart (#connected)
     ========================================================================== -->
<section class="w4u-section w4u-flow-section" id="connected" aria-labelledby="connected-title" data-fc-default="&lt;strong&gt;Step-by-step SEO4U journey:&lt;/strong&gt; Hover or tap any stage above to see how we audit your site, study real buyer questions, improve pages across all 5 search methods, and report clearly.">
  <div class="w4u-flow-ambient w4u-flow-ambient--tl" aria-hidden="true"></div>
  <div class="w4u-flow-ambient w4u-flow-ambient--br" aria-hidden="true"></div>
  <div class="container">
    <header class="w4u-flow-head reveal">
      <span class="eyebrow eyebrow--center">03 · HOW SEO4U WORKS MONTH BY MONTH</span>
      <h2 class="section-title" id="connected-title">From an honest health check to <span class="text-gradient">steady, compounding enquiries.</span></h2>
      <p class="section-copy">Good search visibility is calm, methodical work. Here is how we move your website forward without mysterious jargon or risky shortcuts.</p>
    </header>

    <div class="w4u-fc-canvas reveal" style="--delay:80ms">
      <div class="w4u-fc-desktop">
        <svg viewBox="0 0 1360 420" role="img" aria-label="Step-by-step SEO4U process: 01 SEO Audit leads to 02 Keyword Research, then 03 Competitor Analysis, then 04 On-Page SEO, then 05A Technical SEO and 05B SEO Monitoring">
          <defs>
            <linearGradient id="seoFcGrad" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#155EEA"/>
              <stop offset="100%" stop-color="#0096C7"/>
            </linearGradient>
            <linearGradient id="seoFcDiamondGrad" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#155EEA"/>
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

            <!-- Arrow: On-Page -->
            <g class="w4u-fc-edge" data-fc-edge="2">
              <rect class="w4u-fc-edge-pill" x="761" y="178" width="56" height="20" rx="10"/>
              <text class="w4u-fc-edge-label" x="789" y="191.5" text-anchor="middle">On-Page</text>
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
              <rect x="1044" y="194" width="32" height="32" rx="7" transform="rotate(45 1060 210)" fill="url(#seoFcDiamondGrad)"/>
              <use href="#i-bolt" x="1051" y="201" width="18" height="18" class="w4u-fc-diamond-ico"/>
            </g>
          </g>

          <!-- STAGE 01: AUDIT -->
          <g class="w4u-fc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · SEO Audit:&lt;/strong&gt; Identify technical issues, indexing problems, and content opportunities." tabindex="0">
            <rect class="w4u-fc-halo" x="14" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="16" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="34" y="122">Step 01</text>
            <rect x="34" y="150" width="46" height="46" rx="14" fill="#E8F3FF"/>
            <use href="#i-search" x="45" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="34" y="222">Audit</text>
            <text class="w4u-fc-desc" x="34" y="240">Identify technical</text>
            <text class="w4u-fc-desc" x="34" y="254">issues, indexing problems,</text>
            <text class="w4u-fc-desc" x="34" y="268">and content opportunities.</text>
            
            
            <circle class="w4u-fc-port" cx="222" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 02: RESEARCH -->
          <g class="w4u-fc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · Keyword Research:&lt;/strong&gt; Discover relevant keywords based on search intent and competition." tabindex="0">
            <rect class="w4u-fc-halo" x="282" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="284" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="302" y="122">Step 02</text>
            <rect x="302" y="150" width="46" height="46" rx="14" fill="#E6F6FA"/>
            <use href="#i-target" x="313" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--cyan"/>
            <text class="w4u-fc-title" x="302" y="222">Research</text>
            <text class="w4u-fc-desc" x="302" y="240">Discover relevant</text>
            <text class="w4u-fc-desc" x="302" y="254">keywords based on search</text>
            <text class="w4u-fc-desc" x="302" y="268">intent and competition.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="284" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="490" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 03: ANALYSIS -->
          <g class="w4u-fc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · Competitor Analysis:&lt;/strong&gt; Evaluate competing websites, content gaps, and ranking opportunities." tabindex="0">
            <rect class="w4u-fc-halo" x="550" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="552" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="570" y="122">Step 03</text>
            <rect x="570" y="150" width="46" height="46" rx="14" fill="#E8F3FF"/>
            <use href="#i-chart" x="581" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="570" y="222">Analysis</text>
            <text class="w4u-fc-desc" x="570" y="240">Evaluate competing</text>
            <text class="w4u-fc-desc" x="570" y="254">websites, content gaps,</text>
            <text class="w4u-fc-desc" x="570" y="268">and ranking opportunities.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="552" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="758" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 04: ON-PAGE -->
          <g class="w4u-fc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · On-Page SEO:&lt;/strong&gt; Optimize metadata, headings, page content, and internal linking." tabindex="0">
            <rect class="w4u-fc-halo" x="818" y="94" width="210" height="232" rx="24" opacity="0"/>
            <rect class="w4u-fc-card" x="820" y="96" width="206" height="228" rx="22"/>
            <text class="w4u-fc-stepnum" x="838" y="122">Step 04</text>
            <rect x="838" y="150" width="46" height="46" rx="14" fill="#E6F6FA"/>
            <use href="#i-layers" x="849" y="161" width="24" height="24" class="w4u-fc-ico w4u-fc-ico--deep"/>
            <text class="w4u-fc-title" x="838" y="222">On-Page</text>
            <text class="w4u-fc-desc" x="838" y="240">Optimize metadata,</text>
            <text class="w4u-fc-desc" x="838" y="254">headings, page content,</text>
            <text class="w4u-fc-desc" x="838" y="268">and internal linking.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="820" cy="210" r="3.4"/>
            <circle class="w4u-fc-port" cx="1026" cy="210" r="3.8"/>
          </g>

          <!-- STAGE 05A (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Technical SEO:&lt;/strong&gt; Improve crawling, indexing, site structure, and Core Web Vitals." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="36" width="256" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="38" width="248" height="132" rx="20"/>
            <text class="w4u-fc-stepnum" x="1118" y="66">Step 05A</text>
            <rect x="1118" y="86" width="42" height="42" rx="13" fill="#E7F7EF"/>
            <use href="#i-bolt" x="1128" y="96" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--green"/>
            <text class="w4u-fc-title" x="1172" y="100">Technical</text>
            <text class="w4u-fc-desc" x="1172" y="118">Improve crawling,</text>
            <text class="w4u-fc-desc" x="1172" y="131">indexing, site structure,</text>
            <text class="w4u-fc-desc" x="1172" y="144">and Core Web Vitals.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="104" r="3.4"/>
          </g>

          <!-- STAGE 05B (BRANCH) -->
          <g class="w4u-fc-node" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · SEO Monitoring:&lt;/strong&gt; Track organic clicks, impressions, visibility, and performance trends." tabindex="0">
            <rect class="w4u-fc-halo" x="1098" y="248" width="256" height="136" rx="22" opacity="0"/>
            <rect class="w4u-fc-card" x="1100" y="250" width="248" height="132" rx="20"/>
            <text class="w4u-fc-stepnum" x="1118" y="278">Step 05B</text>
            <rect x="1118" y="298" width="42" height="42" rx="13" fill="#E8F3FF"/>
            <use href="#i-bell" x="1128" y="308" width="22" height="22" class="w4u-fc-ico w4u-fc-ico--blue"/>
            <text class="w4u-fc-title" x="1172" y="312">Monitoring</text>
            <text class="w4u-fc-desc" x="1172" y="330">Track organic clicks,</text>
            <text class="w4u-fc-desc" x="1172" y="343">impressions, visibility,</text>
            <text class="w4u-fc-desc" x="1172" y="356">and performance trends.</text>
            
            <circle class="w4u-fc-port w4u-fc-port--in" cx="1100" cy="316" r="3.4"/>
          </g>
        </svg>
      </div>

      <!-- Tablet & Mobile Vertical Flowchart -->
      <div class="w4u-fc-mobile" aria-label="Step-by-step SEO4U SEO optimization process">
        <div class="w4u-mfc-node" data-fc-step="0" data-fc-step-caption="&lt;strong&gt;01 · SEO Audit:&lt;/strong&gt; Identify technical issues, indexing problems, and content opportunities.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-search"/></svg></span>
            <div><strong>Audit</strong><small>Identify technical issues, indexing problems, and content opportunities.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Research</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="1" data-fc-step-caption="&lt;strong&gt;02 · Keyword Research:&lt;/strong&gt; Discover relevant keywords based on search intent and competition.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--cyan"><svg aria-hidden="true"><use href="#i-target"/></svg></span>
            <div><strong>Research</strong><small>Discover relevant keywords based on search intent and competition.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">Analysis</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="2" data-fc-step-caption="&lt;strong&gt;03 · Competitor Analysis:&lt;/strong&gt; Evaluate competing websites, content gaps, and ranking opportunities.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <div><strong>Analysis</strong><small>Evaluate competing websites, content gaps, and ranking opportunities.</small></div>
          </div>
        </div>
        <div class="w4u-mfc-arrow" aria-hidden="true">
          <span class="w4u-mfc-line"></span>
          <span class="w4u-mfc-label">On-Page</span>
          <span class="w4u-mfc-tip"></span>
        </div>
        <div class="w4u-mfc-node" data-fc-step="3" data-fc-step-caption="&lt;strong&gt;04 · On-Page SEO:&lt;/strong&gt; Optimize metadata, headings, page content, and internal linking.">
          <div class="w4u-mfc-body">
            <span class="w4u-mfc-ico w4u-mfc-ico--deep"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
            <div><strong>On-Page</strong><small>Optimize metadata, headings, page content, and internal linking.</small></div>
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
              <linearGradient id="seoMfcStrandL" x1="180" y1="0" x2="87" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#155EEA"/><stop offset="100%" stop-color="#0096C7"/>
              </linearGradient>
              <linearGradient id="seoMfcStrandR" x1="180" y1="0" x2="273" y2="54" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#155EEA"/><stop offset="100%" stop-color="#0B3FA0"/>
              </linearGradient>
            </defs>
            <path d="M 180 0 V 14 Q 180 26 168 26 H 99 Q 87 26 87 38 V 49" stroke="url(#seoMfcStrandL)" stroke-width="2.4" stroke-linecap="round"/>
            <path d="M 180 0 V 14 Q 180 26 192 26 H 261 Q 273 26 273 38 V 49" stroke="url(#seoMfcStrandR)" stroke-width="2.4" stroke-linecap="round"/>
            <circle cx="180" cy="14" r="3.2" fill="#155EEA"/>
            <polygon points="81.5,47 87,56 92.5,47" fill="#0096C7"/>
            <polygon points="267.5,47 273,56 278.5,47" fill="#0B3FA0"/>
            <circle r="3.8" fill="#0096C7"><animateMotion dur="2.3s" repeatCount="indefinite" path="M 180 0 V 14 Q 180 26 168 26 H 99 Q 87 26 87 38 V 49"/></circle>
            <circle r="3.8" fill="#0B3FA0"><animateMotion dur="2.3s" repeatCount="indefinite" path="M 180 0 V 14 Q 180 26 192 26 H 261 Q 273 26 273 38 V 49"/></circle>
          </svg>
        </div>

        <div class="w4u-mfc-branches">
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--green" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05A · Technical SEO:&lt;/strong&gt; Improve crawling, indexing, site structure, and Core Web Vitals.">
            <span class="w4u-mfc-port w4u-mfc-port--green" aria-hidden="true"></span>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--green"><svg aria-hidden="true"><use href="#i-bolt"/></svg></span>
              <div><strong>Technical</strong><small>Improve crawling, indexing, site structure, and Core Web Vitals.</small></div>
            </div>
          </div>
          <div class="w4u-mfc-node w4u-mfc-node--branch w4u-mfc-node--blue" data-fc-step="4" data-fc-step-caption="&lt;strong&gt;05B · SEO Monitoring:&lt;/strong&gt; Track organic clicks, impressions, visibility, and performance trends.">
            <span class="w4u-mfc-port w4u-mfc-port--blue" aria-hidden="true"></span>
            <div class="w4u-mfc-body">
              <span class="w4u-mfc-ico w4u-mfc-ico--blue"><svg aria-hidden="true"><use href="#i-bell"/></svg></span>
              <div><strong>Monitoring</strong><small>Track organic clicks, impressions, visibility, and performance trends.</small></div>
            </div>
          </div>
        </div>
      </div>

      <div class="w4u-fc-statusbar" aria-live="polite">
        <span class="w4u-fc-live-dot" aria-hidden="true"></span>
        <p data-fc-caption><strong>Step-by-step SEO4U journey:</strong> Hover or tap any stage above to see how we audit your site, study real buyer questions, improve pages across all 5 search methods, and report clearly.</p>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     SECTION 03: CUSTOM SEARCH ENGINE OPTIMIZATION STRATEGIES — Reverse Split Showcase (#split-scale)
     ========================================================================== -->
<section class="w4u-section w4u-split w4u-split--reverse" id="split-scale" aria-labelledby="split-scale-title">
  <div class="container w4u-split-grid">
    <div class="w4u-split-copy reveal">
      <span class="eyebrow">04 · HONEST WORK &amp; 5-IN-1 CONNECTION</span>
      <h2 class="section-title" id="split-scale-title">No empty ranking promises. <span class="text-gradient">Just calm work you can actually read.</span></h2>
      <p class="section-copy">Nobody owns Google or AI search engines, so <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'about' ) ); ?>">our team at Build4U</a> never makes false “#1 in 15 days” promises. Instead, we show you exactly which pages we improved, which questions buyers are finding you for, and how those visits turn into real calls and enquiries — while keeping your search growth ready to connect with the rest of Build4U’s 5-in-1 ecosystem.</p>
      <div class="w4u-split-points">
        <div class="w4u-split-point w4u-tilt"><strong>Plain-English monthly updates</strong><p>Receive a simple, honest summary showing real search clicks, local map actions, AI answer readiness, and enquiries — never a 40-page spreadsheet of confusing numbers.</p></div>
        <div class="w4u-split-point w4u-tilt"><strong>Connect enquiries whenever volume grows</strong><p>Start with SEO4U alone today. When search traffic brings more daily conversations, connect WhatsApp4U for instant team replies or Marketing4U for polite email follow-up.</p></div>
      </div>
      <a class="btn btn-secondary" href="#contact" style="margin-top:24px">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
    </div>

    <figure class="w4u-split-figure reveal" style="--delay:80ms" data-parallax-media>
      <div class="w4u-split-frame w4u-split-frame--right w4u-tilt">
        <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/seo4u-scale.jpg' ) ); ?>" width="960" height="720" alt="Business owner and SEO strategist reviewing a plain-language monthly search growth summary." loading="lazy" decoding="async">
      </div>
      <figcaption class="w4u-split-badge w4u-split-badge--left w4u-tilt">
        <span class="w4u-split-dot"></span>
        <div><strong>5-Method Search Care</strong><small>SEO · GEO · AIO · SXO · AEO</small></div>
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
        <span class="eyebrow">05 · WHAT WE WORK ON</span>
        <h2 class="section-title" id="bento-title">Practical building blocks for <span class="text-gradient">lasting search &amp; AI visibility.</span></h2>
      </div>
      <p class="section-copy">Every SEO4U plan combines technical clarity, helpful buyer answers, and smooth page experience — whether on your current website or paired with Website4U.</p>
    </header>

    <div class="w4u-bento-grid reveal" style="--delay:80ms" data-spot-group>
      <article class="w4u-bento-card w4u-bento-card--hero w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-search"/></svg></span>
            <span class="w4u-bento-kicker">01 · Complete Search Audit</span><span class="w4u-bento-pill">SEO4U Core</span>
          </div>
          <h3>Honest website &amp; search health check</h3>
          <p>We uncover what is quietly holding your pages back — from pages Google cannot index properly to thin descriptions that AI tools skip over — and prioritise fixes by real business impact.</p>
          <div class="w4u-bento-vitals" aria-hidden="true"><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Google &amp; Maps (SEO)</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:96%"></b></i><small>Organic &amp; local discoverability.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>AI &amp; Answer Readiness (GEO · AIO · AEO)</span><strong>✓</strong></div><i class="w4u-bvital-bar w4u-bvital-bar--cyan"><b style="--bw:94%"></b></i><small>Clear facts &amp; direct buyer Q&amp;As.</small></div><div class="w4u-bvital"><div class="w4u-bvital-head"><span>Visitor Comfort (SXO)</span><strong>✓</strong></div><i class="w4u-bvital-bar"><b style="--bw:100%"></b></i><small>Smooth mobile path to enquiry.</small></div></div><div class="w4u-bento-tags"><span>Works on Existing Sites</span><span>Or Pair Website4U + SEO4U</span></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-layers"/></svg></span>
            <span class="w4u-bento-kicker">02 · Buyer Intent &amp; AEO</span>
          </div>
          <h3>Keyword &amp; question research</h3>
          <p>We map both short commercial searches and full conversational questions your SME, startup, or industry buyers ask before choosing a vendor.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Direct Answer Blocks</span><strong>✓ Included</strong></div><div><span>Service headings and FAQs written naturally for Google snippets and AI summaries.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-globe"/></svg></span>
            <span class="w4u-bento-kicker">03 · Technical &amp; AIO Clarity</span>
          </div>
          <h3>Clean indexing &amp; structured facts</h3>
          <p>We tidy sitemaps, mobile speed, broken links, and background business data so search engines and AI systems read every page without confusion.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Technical &amp; AIO Health</span><strong>✓ Included</strong></div><div><span>Clean indexing, fast mobile loading, and consistent business details.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-cursor"/></svg></span>
            <span class="w4u-bento-kicker">04 · GEO &amp; SXO Pages</span>
          </div>
          <h3>Helpful pages that convert</h3>
          <p>We refine service pages and helpful guides so AI Overviews trust your expertise and human readers find an easy next step to contact you.</p>
          <div class="w4u-bento-ledger" aria-hidden="true"><div><span>Proof &amp; Experience</span><strong>✓ Included</strong></div><div><span>Human-friendly content with clear call, form, and WhatsApp actions.</span><strong>✓</strong></div></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-pin"/></svg></span>
            <span class="w4u-bento-kicker">05 · Local &amp; 5-in-1 Growth</span>
          </div>
          <h3>Local Maps &amp; ecosystem links</h3>
          <p>Show up strongly for nearby city searches and connect growing search enquiries to the rest of your channels.</p>
          <div class="w4u-bento-payload" aria-hidden="true"><code>Standalone: SEO4U on your site</code><code>New build: Website4U + SEO4U</code><code>Fast replies: + WhatsApp4U</code><code>Brand &amp; nurture: SMO4U · Marketing4U</code></div>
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
        <span class="eyebrow">06 · REAL PROBLEMS &amp; PRACTICAL SOLUTIONS</span>
        <h2 class="section-title" id="cases-title">How SMEs, startups &amp; industries <span class="text-gradient">grow with SEO4U.</span></h2>
      </div>
      <p class="section-copy">See how different businesses solve real search visibility problems using SEO, GEO, AIO, SXO, and AEO — whether improving an existing website or pairing Website4U + SEO4U.</p>
    </header>

    <div class="w4u-cases-grid reveal" style="--delay:80ms" data-coverflow="cases">
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">01 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/seo4u-case-1.svg' ) ); ?>" width="800" height="500" alt="Growing SME regional search visibility problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">SME · REGIONAL DISCOVERY</span>
          <h3>Growing SME invisible beyond referrals</h3>
          <p>A well-respected B2B trading SME relied completely on word-of-mouth while younger competitors captured daily Google searches across neighbouring cities.</p>
          <div class="w4u-case-tags"><span>SME growth</span><span>SEO + Local</span><span>Service pages</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Their website listed all products on one generic page, so Google never showed them when buyers searched for specific supplies in their state.<br><strong>Solution:</strong> Dedicated category pages, clear city coverage details (SEO + AIO), and an updated Google Business Profile that began bringing steady out-of-town quote enquiries.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">02 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/seo4u-case-2.svg' ) ); ?>" width="800" height="500" alt="Startup AI search and GEO visibility problem and solution visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">STARTUP · GEO &amp; AIO VISIBILITY</span>
          <h3>Startup getting cited in AI &amp; Google comparisons</h3>
          <p>An early-stage software and services startup depended on costly ads because buyers asking AI tools and Google for comparisons never saw their name.</p>
          <div class="w4u-case-tags"><span>Startup</span><span>GEO + AIO</span><span>Comparison answers</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Their site used vague startup slogans without concrete use cases or structured business facts, so neither Google nor AI Overviews understood who they served.<br><strong>Solution:</strong> Clear use-case pages, consistent AIO structured facts, and direct GEO comparison guides that helped buyers discover them organically without burning ad budget.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">03 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/seo4u-case-3.svg' ) ); ?>" width="800" height="500" alt="MSME improving existing website with SEO4U standalone visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">MSME · EXISTING WEBSITE RESCUE</span>
          <h3>Fixing search blocks without rebuilding the site</h3>
          <p>A small packaging MSME already had a 2-year-old website that looked fine visually, yet brought zero search enquiries every month.</p>
          <div class="w4u-case-tags"><span>MSME</span><span>SEO4U standalone</span><span>Technical fix</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Hidden leftover settings from their old developer were blocking key pages from Google indexing, and page titles simply said “Home” and “Products”.<br><strong>Solution:</strong> Starting with SEO4U alone — no costly rebuild — we unlocked indexing, rewrote titles around buyer searches, and improved SXO enquiry buttons on their existing site.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">04 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/seo4u-case-4.svg' ) ); ?>" width="800" height="500" alt="Manufacturing catalogue technical SEO and specification search visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">MANUFACTURING &amp; INDUSTRIAL</span>
          <h3>Industrial catalogue ranking for exact specs</h3>
          <p>A precision component manufacturer wanted procurement engineers searching specific material grades and pressure ratings to find their spec pages directly.</p>
          <div class="w4u-case-tags"><span>Manufacturing</span><span>SEO + AIO</span><span>Spec search</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> All technical details were locked inside downloadable PDF images that search engines and AI assistants could barely read.<br><strong>Solution:</strong> Clean HTML specification tables on each product page, internal links across product families, and fast RFQ forms so engineers could request quotes right away.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">05 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/seo4u-case-5.svg' ) ); ?>" width="800" height="500" alt="Healthcare clinic local maps and patient AEO answers visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">HEALTHCARE &amp; CLINICS</span>
          <h3>Local Maps &amp; patient question answers for a clinic</h3>
          <p>A specialty clinic wanted nearby families searching treatment symptoms and “specialist near me” to find their doctors ahead of generic directories.</p>
          <div class="w4u-case-tags"><span>Healthcare</span><span>Local SEO + AEO</span><span>Google Maps</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Directory portals outranked the clinic in its own neighbourhood, and patients asking common treatment questions found no reassuring answers on the clinic site.<br><strong>Solution:</strong> Verified Google Business Profile optimisation, doctor-reviewed AEO question blocks on each treatment page, and one-tap call and visit booking.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">06 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/seo4u-case-6.svg' ) ); ?>" width="800" height="500" alt="Education coaching institute AEO and SXO admissions search visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">EDUCATION &amp; COACHING</span>
          <h3>Answering student &amp; parent questions before admission</h3>
          <p>A training institute turned year-round syllabus, eligibility, and fee-structure searches into steady counselling enquiries.</p>
          <div class="w4u-case-tags"><span>Education</span><span>AEO + SXO</span><span>Admissions</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Students searched specific exam and career questions months before admissions, but the institute only had a brief “Contact Us” brochure page.<br><strong>Solution:</strong> Helpful, plain-language AEO course guides and FAQs paired with SXO mobile batch cards that invite students to chat with a counsellor on WhatsApp.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">07 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/seo4u-case-7.svg' ) ); ?>" width="800" height="500" alt="Retail and D2C online store mobile speed and SXO search visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">RETAIL &amp; D2C E-COMMERCE</span>
          <h3>Faster mobile category pages that shoppers stay on</h3>
          <p>A growing online store improved both collection rankings and checkout completion by combining technical SEO with SXO mobile speed care.</p>
          <div class="w4u-case-tags"><span>Retail &amp; D2C</span><span>SEO + SXO</span><span>Mobile speed</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Heavy unoptimised banners slowed mobile loading past 7 seconds, hurting search rankings and causing shoppers to close the tab early.<br><strong>Solution:</strong> Lightweight images, clean collection descriptions written for real buyer searches, and smoother mobile product cards that lifted completed orders.</p>
          </div>
        </div>
      </article>
      <article class="w4u-case-card w4u-tilt">
        <div class="w4u-case-media">
          <span class="w4u-case-num">08 / 08</span>
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/seo4u-case-8.svg' ) ); ?>" width="800" height="500" alt="Professional services CA and advisory search authority visual" loading="lazy" decoding="async">
        </div>
        <div class="w4u-case-body">
          <span class="w4u-kicker">PROFESSIONAL SERVICES</span>
          <h3>Advisory firm winning high-trust business searches</h3>
          <p>A CA and compliance firm built calm, authoritative pages answering real GST, audit, and company-registration questions for founders.</p>
          <div class="w4u-case-tags"><span>CA &amp; legal</span><span>GEO + AEO</span><span>High-intent leads</span></div>
          <button class="w4u-drawer-btn" type="button" aria-expanded="false" data-case-toggle>See problem &amp; solution <svg aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
          <div class="w4u-case-drawer" hidden>
            <p><strong>Problem:</strong> Founders asking Google and AI assistants about compliance steps landed on national aggregator sites instead of a trusted local practice.<br><strong>Solution:</strong> Clear practice pages and plain-language checklists structured with GEO and AEO clarity, turning readers into direct consultation requests.</p>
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
      <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20see%20verified%20SEO4U%20results." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
    </div>
  </div>
</section><!-- ==========================================================================
     SECTION 06: Craft & Standards (#device-lab)
     ========================================================================== -->
<section class="w4u-section w4u-standards" id="device-lab" aria-labelledby="standards-title">
  <div class="container">
    <header class="w4u-head w4u-head--dark reveal">
      <div>
        <span class="eyebrow eyebrow--light">07 · OUR SEARCH PRINCIPLES</span>
        <h2 class="section-title section-title--light" id="standards-title">Clean, ethical search work <span class="w4u-cyan-grad">that protects your brand.</span></h2>
      </div>
      <p class="section-copy">Spammy shortcuts and fake backlinks may promise overnight spikes, but they hurt real businesses long term. We stick strictly to ethical, human-first work across all five search methods.</p>
    </header>

    <div class="w4u-standards-grid reveal" style="--delay:80ms">
      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">01 · TECHNICAL &amp; AIO</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Clean Indexing &amp; Business Clarity</h3>
        <p class="w4u-std-summary">Helping Google crawlers and AI assistants read your pages without confusion or broken links.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Clean sitemaps, headings, and page URLs</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Fast mobile page speed and comfortable SXO reading</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Consistent AIO structured business details</li></ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">02 · HUMAN &amp; GEO CONTENT</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Helpful Pages Without Stuffing</h3>
        <p class="w4u-std-summary">Natural, well-organised pages written for real buyers — never awkward keyword repetition.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Direct AEO answers to real customer questions</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Proof-backed GEO service pages AI search can cite</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Zero spammy link schemes or risky shortcuts</li></ul>
      </article>

      <article class="w4u-std-card w4u-tilt" data-std-card>
        <div class="w4u-std-top">
          <span class="w4u-std-num">03 · PLAIN REPORTING</span>
          <button class="w4u-std-toggle" type="button" aria-expanded="false" data-std-btn>View standard</button>
        </div>
        <h3>Honest Monthly Conversations</h3>
        <p class="w4u-std-summary">Reports written in simple language so any founder or SME owner sees what moved and why.</p>
        <ul class="w4u-std-list" hidden><li><svg aria-hidden="true"><use href="#i-check"/></svg>Real Google Search Console clicks and map calls</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Clear view of enquiries generated from search</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Agreed next-month priorities explained simply</li></ul>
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
        <span class="eyebrow">08 · OWNERSHIP &amp; 5-IN-1 CONTINUITY</span>
        <h2 class="section-title" id="hbento-title">Every improvement stays on <span class="text-gradient">your website, in your name.</span></h2>
      </div>
      <p class="section-copy">Unlike paid ads that vanish the hour you pause spending, every clearer page, local listing, and answer block we build remains a lasting asset owned by your business.</p>
    </header>

    <div class="w4u-bento-grid w4u-hbento-grid reveal" style="--delay:80ms" data-spot-group>
      <!-- Row 1, Left: Info Card -->
      <article class="w4u-bento-card w4u-hbento-info w4u-bento-span-5 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-search"/></svg></span>
            <span class="w4u-bento-kicker">01 · Full Data &amp; Content Ownership</span>
          </div>
          <h3>Your Search Console, your pages, your growth.</h3>
          <p>Google Search Console, Google Business Profile, analytics, and every word of content we write remain registered directly to your business accounts.</p>
          <div class="w4u-hbento-metrics" aria-hidden="true">
            <div><strong>100%</strong><span>In your own accounts</span></div><div><strong>5-in-1</strong><span>Search methods</span></div><div><strong>Zero</strong><span>Risky link tricks</span></div>
          </div>
          <ul class="w4u-hbento-checks">
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Direct owner access to Search Console &amp; Business Profile</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Works on your current website or with Website4U + SEO4U</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>All written guides, FAQs, and page updates belong to you</li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg>Connect WhatsApp4U, SMO4U, or Marketing4U anytime</li>
          </ul>
        </div>
      </article>

      <!-- Row 1, Right: Bespoke Architectural Graphic Illustration Card -->
      <article class="w4u-bento-card w4u-hbento-graphic w4u-bento-span-7 w4u-spot">
        <div class="w4u-bento-inner w4u-hbento-graphic-inner">
          <div class="w4u-hbento-ghead">
            <span class="w4u-hbento-gbadge"><i></i>Live Architecture Blueprint</span>
            <span class="w4u-hbento-gmeta">Clean URL → Entity Core → SERP · AI</span>
          </div>
          <div class="w4u-hbento-art">
            <svg viewBox="-12 -6 692 348" role="img" aria-label="SEO4U architecture showing a clean site URL and semantic HTML frame connected through the SEO4U Entity and Crawl Core to a Google SERP number one rich snippet, an AI Overview citation graph and an attributed organic enquiry">
              <defs>
                <linearGradient id="seoHbCore" x1="278" y1="110" x2="394" y2="226" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#155EEA"/><stop offset="100%" stop-color="#0096C7"/>
                </linearGradient>
                <linearGradient id="seoHbWireIn" x1="206" y1="168" x2="278" y2="168" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#38BDF8" stop-opacity=".55"/><stop offset="100%" stop-color="#00D2FF"/>
                </linearGradient>
                <linearGradient id="seoHbWireOut" x1="394" y1="168" x2="448" y2="168" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#00D2FF"/><stop offset="100%" stop-color="#34D399"/>
                </linearGradient>
                <radialGradient id="seoHbHalo" cx="336" cy="168" r="112" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#00D2FF" stop-opacity=".32"/><stop offset="100%" stop-color="#00D2FF" stop-opacity="0"/>
                </radialGradient>
              </defs>

              <g opacity=".08" stroke="#7DD3FC" stroke-width="1">
                <path d="M22 84H640M22 168H640M22 252H640"/>
                <path d="M206 28V308M336 28V308M448 28V308"/>
              </g>
              <circle cx="336" cy="168" r="110" fill="url(#seoHbHalo)"/>

              <g fill="none" stroke-linecap="round">
                <path d="M 206 168 H 278" stroke="#183B63" stroke-width="4"/>
                <path id="seoHbWireIn-path" d="M 206 168 H 278" stroke="url(#seoHbWireIn)" stroke-width="2.4"/>
                <path d="M 394 150 C 426 150, 428 75, 448 75" stroke="#183B63" stroke-width="4"/>
                <path id="seoHbWireOut-top" d="M 394 150 C 426 150, 428 75, 448 75" stroke="url(#seoHbWireOut)" stroke-width="2.3"/>
                <path d="M 394 168 H 448" stroke="#183B63" stroke-width="4"/>
                <path id="seoHbWireOut-mid" d="M 394 168 H 448" stroke="url(#seoHbWireOut)" stroke-width="2.4"/>
                <path d="M 394 186 C 426 186, 428 261, 448 261" stroke="#183B63" stroke-width="4"/>
                <path id="seoHbWireOut-bot" d="M 394 186 C 426 186, 428 261, 448 261" stroke="url(#seoHbWireOut)" stroke-width="2.3"/>
              </g>

              <circle r="4.2" fill="#38BDF8"><animateMotion dur="1.9s" repeatCount="indefinite" path="M 206 168 H 278"/></circle>
              <circle r="4" fill="#38BDF8"><animateMotion dur="2.2s" begin="0.15s" repeatCount="indefinite" path="M 394 150 C 426 150, 428 75, 448 75"/></circle>
              <circle r="4" fill="#34D399"><animateMotion dur="2.0s" begin="0.55s" repeatCount="indefinite" path="M 394 168 H 448"/></circle>
              <circle r="4" fill="#34D399"><animateMotion dur="2.3s" begin="0.95s" repeatCount="indefinite" path="M 394 186 C 426 186, 428 261, 448 261"/></circle>

              <!-- Left Zone: Clean Site URL + Semantic HTML Frame -->
              <g>
                <rect x="22" y="46" width="184" height="244" rx="20" fill="#102545"/>
                <rect x="22" y="46" width="184" height="32" rx="20" fill="#173866"/>
                <rect x="22" y="62" width="184" height="16" fill="#173866"/>
                <circle cx="40" cy="62" r="3.6" fill="#FB7185"/>
                <circle cx="52" cy="62" r="3.6" fill="#FBBF24"/>
                <circle cx="64" cy="62" r="3.6" fill="#34D399"/>
                <rect x="80" y="55" width="110" height="15" rx="7.5" fill="#0B1B33"/>
                <text x="135" y="65.5" text-anchor="middle" fill="#93C5FD" font-family="Inter,sans-serif" font-size="8.8" font-weight="600">yourbrand.in/services</text>
                <rect x="36" y="94" width="112" height="10" rx="5" fill="#7DD3FC"/>
                <rect x="36" y="112" width="154" height="8" rx="4" fill="#35557F"/>
                <rect x="36" y="126" width="126" height="8" rx="4" fill="#35557F"/>
                <rect x="36" y="150" width="152" height="66" rx="11" fill="#16355F"/>
                <text x="46" y="169" fill="#BAE6FD" font-family="Inter,sans-serif" font-size="8.5" font-weight="700">H1 · Service title</text>
                <rect x="46" y="178" width="132" height="9" rx="4.5" fill="#254B7C"/>
                <rect x="46" y="193" width="98" height="9" rx="4.5" fill="#254B7C"/>
                <rect x="36" y="230" width="152" height="32" rx="9" fill="#155EEA"/>
                <text x="112" y="249.5" text-anchor="middle" fill="#FFFFFF" font-family="Inter,sans-serif" font-size="9.2" font-weight="700">Get a quote →</text>
                <circle cx="206" cy="168" r="5" fill="#0B1F3A"/>
                <circle cx="206" cy="168" r="3.2" fill="#38BDF8"/>
              </g>

              <!-- Center Zone: Routing / Entity Core Hub -->
              <g>
                <rect x="270" y="102" width="132" height="132" rx="30" fill="#00D2FF" fill-opacity=".09"/>
                <rect x="278" y="110" width="116" height="116" rx="26" fill="url(#seoHbCore)"/>
                <rect x="317" y="125" width="38" height="38" rx="12" fill="rgba(255,255,255,.2)"/>
                <use href="#i-search" x="326" y="134" width="20" height="20" color="#FFFFFF"/>
                <text x="336" y="185" text-anchor="middle" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="13" font-weight="700">Entity Core</text>
                <text x="336" y="203" text-anchor="middle" fill="#D4F1FF" font-family="Inter,sans-serif" font-size="10" font-weight="600">Crawl · Schema · AI</text>
                <circle cx="278" cy="168" r="4.8" fill="#08243E"/><circle cx="278" cy="168" r="3" fill="#00D2FF"/>
                <circle cx="394" cy="150" r="3.2" fill="#00D2FF"/><circle cx="394" cy="168" r="3.4" fill="#34D399"/><circle cx="394" cy="186" r="3.2" fill="#34D399"/>
              </g>

              <!-- Node: Google SERP #1 -->
              <g>
                <rect x="448" y="38" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="56" width="38" height="38" rx="12" fill="#173866"/>
                <use href="#i-search" x="473" y="66" width="18" height="18" color="#7DD3FC"/>
                <text x="513" y="71" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Google SERP #1</text>
                <text x="513" y="89" fill="#93C5FD" font-family="Inter,sans-serif" font-size="10.5">Rich Snippet · Sitelinks</text>
                <circle cx="448" cy="75" r="4.8" fill="#0A1E3A"/>
                <circle cx="448" cy="75" r="3" fill="#38BDF8"/>
              </g>

              <!-- Node: AI Overview -->
              <g>
                <rect x="448" y="131" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="149" width="38" height="38" rx="12" fill="#133D4E"/>
                <use href="#i-spark" x="473" y="159" width="18" height="18" color="#5EEAD4"/>
                <text x="513" y="164" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">AI Overview</text>
                <text x="513" y="182" fill="#6EE7B7" font-family="Inter,sans-serif" font-size="10.5">Citation · Entity Graph</text>
                <circle cx="448" cy="168" r="4.8" fill="#0A1E3A"/>
                <circle cx="448" cy="168" r="3" fill="#00D2FF"/>
              </g>

              <!-- Node: Enquiry Captured -->
              <g>
                <rect x="448" y="224" width="192" height="74" rx="18" fill="#102545"/>
                <rect x="463" y="242" width="38" height="38" rx="12" fill="#133D4E"/>
                <use href="#i-chart" x="473" y="252" width="18" height="18" color="#00D2FF"/>
                <text x="513" y="257" fill="#FFFFFF" font-family="IBM Plex Sans,sans-serif" font-size="12" font-weight="700">Enquiry Captured</text>
                <text x="513" y="275" fill="#7DD3FC" font-family="Inter,sans-serif" font-size="10.5">Calls · Forms · WhatsApp</text>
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
            <span class="w4u-bento-kicker">02 · Existing or New Site</span>
          </div>
          <h3>Works With What You Have</h3>
          <p>Improve your current website with SEO4U alone, or pair Website4U + SEO4U when building a brand-new SEO-ready site.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Current Site</span><i>or</i><b>Website4U + SEO4U</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-pin"/></svg></span>
            <span class="w4u-bento-kicker">03 · Local &amp; AI Trust</span>
          </div>
          <h3>Google Maps &amp; AI Readiness</h3>
          <p>Keep your local profile, reviews, and business facts accurate so nearby buyers and AI tools recommend you confidently.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Google Maps</span><i>+</i><b>GEO · AIO · AEO</b></div>
        </div>
      </article>

      <article class="w4u-bento-card w4u-bento-card--accent w4u-bento-span-4 w4u-spot">
        <div class="w4u-bento-inner">
          <div class="w4u-bento-top">
            <span class="w4u-bento-ico"><svg aria-hidden="true"><use href="#i-chart"/></svg></span>
            <span class="w4u-bento-kicker">04 · Clear Monthly View</span>
          </div>
          <h3>Enquiry-Focused Reporting</h3>
          <p>Track search clicks, answer appearances, and real customer enquiries in simple words every single month.</p>
          <div class="w4u-hbento-pill" aria-hidden="true"><span>Search Visits</span><i>→</i><b>Real Enquiries</b></div>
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
      <span class="eyebrow">09 · FREQUENTLY ASKED QUESTIONS</span>
      <h2 class="section-title" id="faq-title">Honest answers <span class="text-gradient">before you invest.</span></h2>
      <p class="section-copy">Plain-language answers to what Indian SMEs, startups, and industry owners ask us most about modern search and our 5-method approach.</p>

      <div class="w4u-pfaq-concierge">
        <div class="w4u-pfaq-status"><i></i>SEO4U guidance desk online</div>
        <strong>Wondering why your current website is not showing up?</strong>
        <p>Ask for a free search and digital presence check. We will inspect your website in plain language and tell you honestly whether starting with SEO4U alone is enough or if another small fix comes first.</p>
        <div class="w4u-pfaq-actions">
          <a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
          <a class="btn btn-secondary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20SEO4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
        </div>
      </div>
    </aside>

    <div class="w4u-pfaq-list reveal" style="--delay:80ms" data-faq-list>
      <article class="faq w4u-pfaq-item open">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="true" aria-controls="seo-faq-answer-1">
            <span class="w4u-pfaq-num">01</span>
            <span class="w4u-pfaq-question">Why do you include 5 search methods (SEO, GEO, AIO, SXO, and AEO) instead of old-style SEO alone?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="seo-faq-answer-1" aria-hidden="false">
          <div>
            <p>Because customer habits have evolved. Traditional <strong>SEO</strong> helps you rank on Google Search and Maps; <strong>GEO</strong> helps AI summaries like Google AI Overviews and ChatGPT cite your brand; <strong>AIO</strong> keeps your business facts unmistakable to AI models; <strong>AEO</strong> wins direct question and voice answers; and <strong>SXO</strong> makes sure visitors enjoy a fast, reassuring mobile page that turns clicks into enquiries. Doing all five together prepares your business for how people actually search today.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="seo-faq-answer-2">
            <span class="w4u-pfaq-num">02</span>
            <span class="w4u-pfaq-question">Can I start only with SEO4U on my existing website without rebuilding it?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="seo-faq-answer-2" aria-hidden="true" inert>
          <div>
            <p>Yes. Build4U’s 5-in-1 ecosystem lets you start with any single solution you need. If you already have a working website, SEO4U can audit and improve your current pages directly. If you are building a brand-new site and want an SEO-ready website from launch, we pair <strong>Website4U + SEO4U</strong>.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="seo-faq-answer-3">
            <span class="w4u-pfaq-num">03</span>
            <span class="w4u-pfaq-question">How long does ethical search optimisation realistically take?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="seo-faq-answer-3" aria-hidden="true" inert>
          <div>
            <p>Technical fixes and Google Business Profile improvements often show early signs within a few weeks, while steady organic movement and AI citations typically build between six and twelve weeks and compound month after month. We prefer giving you an honest timeline upfront rather than a 15-day promise nobody can keep.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="seo-faq-answer-4">
            <span class="w4u-pfaq-num">04</span>
            <span class="w4u-pfaq-question">Does SEO4U make sense for small SMEs, local businesses, and early startups?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="seo-faq-answer-4" aria-hidden="true" inert>
          <div>
            <p>Very much so. You do not need to outspend national giants on broad one-word keywords. By targeting specific city searches, niche startup use cases, and direct buyer questions (AEO and GEO), smaller businesses regularly attract high-intent buyers who are ready to talk.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="seo-faq-answer-5">
            <span class="w4u-pfaq-num">05</span>
            <span class="w4u-pfaq-question">Do you promise guaranteed #1 rankings on Google?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="seo-faq-answer-5" aria-hidden="true" inert>
          <div>
            <p>No — and any agency promising guaranteed #1 rankings is either targeting keywords nobody searches or taking shortcuts that risk penalties. We guarantee thorough research, clean technical work, original buyer-focused writing, and transparent monthly reporting.</p>
          </div>
        </div>
      </article>

      <article class="faq w4u-pfaq-item">
        <h3>
          <button class="faq-q w4u-pfaq-q" type="button" aria-expanded="false" aria-controls="seo-faq-answer-6">
            <span class="w4u-pfaq-num">06</span>
            <span class="w4u-pfaq-question">How can SEO4U connect with WhatsApp, social media, or email later?</span>
            <span class="w4u-pfaq-orb" aria-hidden="true"><svg class="icon"><use href="#i-chevron-down"/></svg></span>
          </button>
        </h3>
        <div class="faq-a w4u-pfaq-a" id="seo-faq-answer-6" aria-hidden="true" inert>
          <div>
            <p>As SEO4U brings more qualified visitors to your pages, you can add <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-whatsapp4u' ) ); ?>">WhatsApp4U</a> so mobile visitors start an instant team chat, <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-smo4u' ) ); ?>">SMO4U</a> so buyers checking your social profiles see active proof, or <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>">Marketing4U</a> so quote enquiries receive warm email follow-ups automatically.</p>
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
        <h2>Be easy to find when real buyers search on Google, Maps, and AI assistants.</h2>
        <p>Start with SEO4U on your current website or pair Website4U + SEO4U for a new SEO-ready foundation — backed by SEO, GEO, AIO, SXO, and AEO working together.</p>
      </div>
      <div class="w4u-launchpad-actions">
        <a class="btn btn-primary" href="#contact">Get Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        <a class="btn btn-outline-light" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20an%20SEO4U%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</section>
</main>
<?php get_footer(); ?>
