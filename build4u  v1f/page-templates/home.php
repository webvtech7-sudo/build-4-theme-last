<?php
/**
 * Template Name: Build4U Home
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
build4u_use_page( 'home' );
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
  <symbol id="i-facebook" viewBox="0 0 24 24"><path d="M14 21v-8h3l.5-4H14V7c0-1.2.4-2 2-2h2V1.5c-.4-.1-1.7-.2-3-.2-3 0-5 1.8-5 5.2V9H7v4h3v8h4Z" fill="currentColor"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24"><path d="M4 4h4.6l4 5.6L17.4 4H20l-6.2 7.2L20.5 20h-4.6l-4.4-6.1L6.2 20H3.6l6.6-7.7L4 4Z" fill="currentColor"/></symbol>
  <symbol id="i-arrow-r" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-d" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-orbit" viewBox="0 0 24 24"><circle cx="12" cy="12" r="2.3" fill="currentColor"/><ellipse cx="12" cy="12" rx="9" ry="4.4" fill="none" stroke="currentColor" stroke-width="1.5" transform="rotate(-32 12 12)"/><ellipse cx="12" cy="12" rx="9" ry="4.4" fill="none" stroke="currentColor" stroke-width="1.5" transform="rotate(32 12 12)"/><circle cx="19.1" cy="7.4" r="1.3" fill="currentColor"/></symbol>
  <symbol id="i-mega" viewBox="0 0 24 24"><path d="M3 10v4h3l10 4V6L6 10H3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m6 14 2 5h3l-2-4M19 9.5a4 4 0 0 1 0 5M21 7a7 7 0 0 1 0 10" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-chat" viewBox="0 0 24 24"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l1.9-5.3a8.5 8.5 0 1 1 15.6-4.2Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 10h8M8 14h5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-zap" viewBox="0 0 24 24"><path d="m13 2-9 12h7l-1 8 10-13h-7l1-7Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-user-check" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 20v-1a6 6 0 0 1 6-6h2M15 17l2 2 4-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-star" viewBox="0 0 24 24"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol></defs></svg>

<!-- ==========================================================================
     SECTION 01 (HERO BANNER): Home Hero copy + interactive connected visual flow (#top)
     ========================================================================== -->
<section class="hero" id="top">
        <div class="hero-glow hero-glow--tl" aria-hidden="true"></div>
        <div class="hero-glow hero-glow--br" aria-hidden="true"></div>
        <div class="container">
          <div class="hero-head">
            <span class="chip" data-hero
              >Website · WhatsApp · SEO · Social · Email</span
            >

<h1 data-hero>
  Build. Connect. Get Found.
  <span class="grad-word">Engage. Grow.</span>
</h1>

            <p class="lead" data-hero>
Build your digital presence, reach the right audience, and turn connections into opportunities with five connected digital solutions. Start with one or combine them as your business grows.
            </p>
            <div class="hero-ctas" data-hero>
              <a href="#contact" class="btn btn-primary magnetic"
                >Enquire Now
                <svg aria-hidden="true"><use href="#i-arrow-r" /></svg
              ></a>
            </div>
            <ul class="hero-trust" data-hero>
              <li><svg aria-hidden="true"><use href="#i-check"/></svg>Direct consultation on WhatsApp</li>
              <li><svg aria-hidden="true"><use href="#i-check"/></svg>Website &amp; SEO audits on request</li>
              <li><svg aria-hidden="true"><use href="#i-check"/></svg>Plans sized for SMEs &amp; startups</li>
              <li><svg aria-hidden="true"><use href="#i-check"/></svg>Ongoing support once you launch</li>
            </ul>
          </div>

          <!-- Hero visual flow:
               Desktop (761px and up): horizontal browser-card connected ecosystem flow.
               Mobile (760px and below): vertical staggered-arch connected ecosystem flow. -->
          <div class="command-zone b4u-hf-zone" id="commandZone">
            <div class="diagram-col b4u-hf-col">
              <div class="diagram-wrap b4u-hf-wrap" id="diagramWrap">

                <!-- ============================================================
                     DESKTOP LIVING VISUAL FLOW (> 760px)
                     ============================================================ -->
                <div class="diagram b4u-hf-stage b4u-hf-stage--desktop" id="diagram">
                  <svg class="b4u-hf-svg b4u-hf-svg--desktop" viewBox="0 0 1360 652" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Your business at the centre, connected with Website4U, SEO4U, Marketing4U, SMO4U, WhatsApp4U, and the 5 in 1 unified ecosystem">
                    <defs>
                      <!-- Soft ambient card shadows -->
                      <filter id="hfD_cardShadow" x="-14%" y="-14%" width="128%" height="136%">
                        <feDropShadow dx="0" dy="14" stdDeviation="16" flood-color="#1E3A5F" flood-opacity="0.08" />
                        <feDropShadow dx="0" dy="3" stdDeviation="5" flood-color="#0F172A" flood-opacity="0.04" />
                      </filter>
                      <filter id="hfD_hubShadow" x="-18%" y="-18%" width="136%" height="144%">
                        <feDropShadow dx="0" dy="20" stdDeviation="24" flood-color="#4338CA" flood-opacity="0.11" />
                        <feDropShadow dx="0" dy="6" stdDeviation="10" flood-color="#0F172A" flood-opacity="0.05" />
                      </filter>
                      <filter id="hfD_pillShadow" x="-15%" y="-25%" width="130%" height="160%">
                        <feDropShadow dx="0" dy="4" stdDeviation="5" flood-color="#0F172A" flood-opacity="0.08" />
                      </filter>
                      <filter id="hfD_pulseGlow" x="-150%" y="-150%" width="400%" height="400%">
                        <feGaussianBlur stdDeviation="3.5" result="blur" />
                        <feMerge>
                          <feMergeNode in="blur" />
                          <feMergeNode in="SourceGraphic" />
                        </feMerge>
                      </filter>
                      <filter id="hfD_targetGlow" x="-40%" y="-40%" width="180%" height="180%">
                        <feDropShadow dx="0" dy="6" stdDeviation="8" flood-color="#6366F1" flood-opacity="0.32" />
                      </filter>

                      <!-- Ambient background aura gradients -->
                      <radialGradient id="hfD_auraHub" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#818CF8" stop-opacity="0.22" />
                        <stop offset="100%" stop-color="#818CF8" stop-opacity="0" />
                      </radialGradient>
                      <radialGradient id="hfD_auraBlue" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#60A5FA" stop-opacity="0.20" />
                        <stop offset="100%" stop-color="#60A5FA" stop-opacity="0" />
                      </radialGradient>
                      <radialGradient id="hfD_auraSky" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.18" />
                        <stop offset="100%" stop-color="#38BDF8" stop-opacity="0" />
                      </radialGradient>
                      <radialGradient id="hfD_auraViolet" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#A78BFA" stop-opacity="0.20" />
                        <stop offset="100%" stop-color="#A78BFA" stop-opacity="0" />
                      </radialGradient>
                      <radialGradient id="hfD_auraCoral" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#FB7185" stop-opacity="0.19" />
                        <stop offset="100%" stop-color="#FB7185" stop-opacity="0" />
                      </radialGradient>
                      <radialGradient id="hfD_auraMint" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#34D399" stop-opacity="0.19" />
                        <stop offset="100%" stop-color="#34D399" stop-opacity="0" />
                      </radialGradient>

                      <!-- UI & Icon gradients -->
                      <linearGradient id="hfD_targetGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#5B6CFA" />
                        <stop offset="100%" stop-color="#8B5CF6" />
                      </linearGradient>
                      <linearGradient id="hfD_hubWash" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FFFFFF" />
                        <stop offset="70%" stop-color="#FAFBFD" />
                        <stop offset="100%" stop-color="#F1F3FD" />
                      </linearGradient>
                      <linearGradient id="hfD_seoArea" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.34" />
                        <stop offset="100%" stop-color="#38BDF8" stop-opacity="0.02" />
                      </linearGradient>
                      <linearGradient id="hfD_smoArea" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#7C5CFA" stop-opacity="0.36" />
                        <stop offset="100%" stop-color="#7C5CFA" stop-opacity="0.03" />
                      </linearGradient>
                      <linearGradient id="hfD_igGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#FDBA74" />
                        <stop offset="50%" stop-color="#EC4899" />
                        <stop offset="100%" stop-color="#7C3AED" />
                      </linearGradient>
                      <linearGradient id="hfD_funnelCone" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#F6938D" />
                        <stop offset="100%" stop-color="#DC5B54" />
                      </linearGradient>
                      <linearGradient id="hfD_waBubble" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#34D399" />
                        <stop offset="100%" stop-color="#22C55E" />
                      </linearGradient>

                      <!-- Browser header clip paths -->
                      <clipPath id="hfD_clipWeb"><rect x="490" y="20" width="380" height="156" rx="20" /></clipPath>
                      <clipPath id="hfD_clipSeo"><rect x="24" y="128" width="370" height="156" rx="20" /></clipPath>
                      <clipPath id="hfD_clipSmo"><rect x="24" y="378" width="370" height="156" rx="20" /></clipPath>
                      <clipPath id="hfD_clipMkt"><rect x="966" y="128" width="370" height="156" rx="20" /></clipPath>
                      <clipPath id="hfD_clipWa"><rect x="966" y="378" width="370" height="156" rx="20" /></clipPath>
                    </defs>

                    <!-- Ambient Aura Layer -->
                    <g class="b4u-hf-auras" aria-hidden="true">
                      <ellipse cx="680" cy="336" rx="275" ry="155" fill="url(#hfD_auraHub)" />
                      <ellipse cx="680" cy="98" rx="220" ry="96" fill="url(#hfD_auraBlue)" />
                      <ellipse cx="209" cy="206" rx="215" ry="105" fill="url(#hfD_auraSky)" />
                      <ellipse cx="209" cy="456" rx="215" ry="105" fill="url(#hfD_auraViolet)" />
                      <ellipse cx="1151" cy="206" rx="215" ry="105" fill="url(#hfD_auraCoral)" />
                      <ellipse cx="1151" cy="456" rx="215" ry="105" fill="url(#hfD_auraMint)" />
                      <ellipse cx="680" cy="566" rx="225" ry="88" fill="url(#hfD_auraBlue)" />
                    </g>

                    <!-- ========================================================
                         DIRECTIONAL CONNECTORS & LIVE ENERGY PULSES
                         ======================================================== -->
                    <g class="b4u-hf-wires" aria-hidden="true">
                      <!-- 1. Website4U -> YOUR BUSINESS (Down) -->
                      <g class="b4u-hf-wire" data-hf-wire="web">
                        <path id="hfD_path_web" class="b4u-hf-track" d="M 680 176 L 680 227" stroke="#3B82C4" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 680 176 L 680 227" stroke="#60A5FA" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 672 219 L 680 229 L 688 219" stroke="#3B82C4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- 2. SEO4U -> YOUR BUSINESS (Right S-curve) -->
                      <g class="b4u-hf-wire" data-hf-wire="seo">
                        <path id="hfD_path_seo" class="b4u-hf-track" d="M 394 206 C 440 206, 430 294, 471 294" stroke="#388EBC" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 394 206 C 440 206, 430 294, 471 294" stroke="#38BDF8" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 463 286 L 473 294 L 463 302" stroke="#388EBC" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- 3. SMO4U -> YOUR BUSINESS (Right S-curve) -->
                      <g class="b4u-hf-wire" data-hf-wire="smo">
                        <path id="hfD_path_smo" class="b4u-hf-track" d="M 394 456 C 440 456, 430 378, 471 378" stroke="#7E6BC4" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 394 456 C 440 456, 430 378, 471 378" stroke="#A78BFA" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 463 370 L 473 378 L 463 386" stroke="#7E6BC4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- 4. MARKETING4U -> YOUR BUSINESS (Left S-curve) -->
                      <g class="b4u-hf-wire" data-hf-wire="mkt">
                        <path id="hfD_path_mkt" class="b4u-hf-track" d="M 966 206 C 920 206, 930 294, 889 294" stroke="#E0746E" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 966 206 C 920 206, 930 294, 889 294" stroke="#FDA4AF" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 897 286 L 887 294 L 897 302" stroke="#E0746E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- 5. WHATSAPP4U -> YOUR BUSINESS (Left S-curve) -->
                      <g class="b4u-hf-wire" data-hf-wire="wa">
                        <path id="hfD_path_wa" class="b4u-hf-track" d="M 966 456 C 920 456, 930 378, 889 378" stroke="#4CB782" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 966 456 C 920 456, 930 378, 889 378" stroke="#6EE7B7" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 897 370 L 887 378 L 897 386" stroke="#4CB782" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- 6. YOUR BUSINESS -> 5 IN 1 SOLUTION (Down) -->
                      <g class="b4u-hf-wire" data-hf-wire="suite">
                        <path id="hfD_path_suite" class="b4u-hf-track" d="M 680 438 L 680 491" stroke="#6E78B7" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 680 438 L 680 491" stroke="#818CF8" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 672 483 L 680 493 L 688 483" stroke="#6E78B7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- Traveling Glowing Pulse Dots -->
                      <circle class="b4u-hf-pulse" r="4.5" fill="#2563EB" filter="url(#hfD_pulseGlow)" data-hf-path="hfD_path_web" data-hf-wire-dot="web" />
                      <circle class="b4u-hf-pulse" r="4.5" fill="#0284C7" filter="url(#hfD_pulseGlow)" data-hf-path="hfD_path_seo" data-hf-wire-dot="seo" />
                      <circle class="b4u-hf-pulse" r="4.5" fill="#7C3AED" filter="url(#hfD_pulseGlow)" data-hf-path="hfD_path_smo" data-hf-wire-dot="smo" />
                      <circle class="b4u-hf-pulse" r="4.5" fill="#E11D48" filter="url(#hfD_pulseGlow)" data-hf-path="hfD_path_mkt" data-hf-wire-dot="mkt" />
                      <circle class="b4u-hf-pulse" r="4.5" fill="#16A34A" filter="url(#hfD_pulseGlow)" data-hf-path="hfD_path_wa" data-hf-wire-dot="wa" />
                      <circle class="b4u-hf-pulse" r="4.5" fill="#4F46E5" filter="url(#hfD_pulseGlow)" data-hf-path="hfD_path_suite" data-hf-wire-dot="suite" />
                    </g>

                    <!-- ========================================================
                         CARD 1 (TOP CENTER): Website4U
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="web" data-hf-theme="blue" data-hf-pos="top" tabindex="0" role="button" aria-label="Website4U: Build your digital foundation"
                       data-hf-badge="FOUNDATION" data-hf-metric="+100% active" data-hf-title="Website4U"
                       data-hf-detail="Fast, mobile-first business websites with pages and content prepared around your business. Start with Website4U alone and connect SEO4U or other solutions whenever needed."
                       data-hf-tags="Mobile-First Design|Business-Tailored Content|Start Standalone"
                       data-hf-link="<?php echo esc_url( build4u_page_url( 'services-website4u' ) ); ?>" data-hf-cta="Explore Website4U">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="490" y="20" width="380" height="156" rx="20" fill="#FFFFFF" stroke="#E2ECF8" stroke-width="1.4" filter="url(#hfD_cardShadow)" />
                        <g clip-path="url(#hfD_clipWeb)">
                          <rect x="490" y="20" width="380" height="34" fill="#EAF2FE" />
                          <line x1="490" y1="54" x2="870" y2="54" stroke="#DCE8F8" stroke-width="1" />
                        </g>
                        <!-- Browser traffic dots + URL bar + FOUNDATION pill -->
                        <circle cx="510" cy="37" r="4.3" fill="#F87171" />
                        <circle cx="523" cy="37" r="4.3" fill="#FBBF24" />
                        <circle cx="536" cy="37" r="4.3" fill="#34D399" />
                        <rect x="553" y="27" width="174" height="20" rx="10" fill="#FFFFFF" />
                        <rect x="561" y="32" width="11" height="10" rx="2" stroke="#64748B" stroke-width="1.3" />
                        <line x1="561" y1="35.2" x2="572" y2="35.2" stroke="#64748B" stroke-width="1.2" />
                        <rect x="738" y="26" width="118" height="22" rx="11" fill="#D2E4FF" />
                        <text x="797" y="40.8" text-anchor="middle" class="b4u-hf-pill-txt" fill="#1E4FAF">FOUNDATION</text>

                        <!-- Left Icon Tile -->
                        <rect x="508" y="75" width="60" height="60" rx="15" fill="#EFF6FF" stroke="#DBEAFE" stroke-width="1.2" />
                        <rect x="522" y="90" width="32" height="28" rx="5" stroke="#2563EB" stroke-width="2" fill="#FFFFFF" />
                        <line x1="522" y1="98" x2="554" y2="98" stroke="#2563EB" stroke-width="1.8" />
                        <line x1="528" y1="105" x2="541" y2="105" stroke="#3B82F6" stroke-width="2" stroke-linecap="round" />
                        <line x1="528" y1="111" x2="547" y2="111" stroke="#93C5FD" stroke-width="2" stroke-linecap="round" />

                        <!-- Center Copy -->
                        <text x="582" y="96" class="b4u-hf-title">Website4U</text>
                        <text x="582" y="119" class="b4u-hf-sub">build your digital</text>
                        <text x="582" y="137" class="b4u-hf-sub">foundation</text>

                        <!-- Right Mini UI Preview -->
                        <rect x="738" y="64" width="118" height="96" rx="12" fill="#F5F9FF" stroke="#E1ECF9" stroke-width="1.2" />
                        <circle cx="749" cy="74" r="2.2" fill="#3B82F6" />
                        <rect x="755" y="72" width="18" height="4" rx="2" fill="#BFDBFE" />
                        <rect x="832" y="72" width="14" height="4" rx="2" fill="#60A5FA" />
                        <rect x="747" y="88" width="34" height="4.5" rx="2.25" fill="#64748B" />
                        <rect x="747" y="96" width="28" height="3.5" rx="1.75" fill="#94A3B8" />
                        <rect x="747" y="103" width="31" height="3.5" rx="1.75" fill="#CBD5E1" />
                        <rect x="747" y="113" width="22" height="6" rx="3" fill="#3B82F6" />
                        <rect x="790" y="84" width="56" height="40" rx="6" fill="#DBEAFE" />
                        <circle cx="805" cy="95" r="4" fill="#3B82F6" />
                        <path d="M793 121 L808 105 L819 115 L831 100 L843 121 Z" fill="#3B82F6" />
                        <path d="M813 121 L828 103 L843 121 Z" fill="#1D4ED8" opacity="0.82" />
                        <!-- Metric Pill -->
                        <g class="b4u-hf-metric-float" filter="url(#hfD_pillShadow)">
                          <rect x="742" y="132" width="110" height="23" rx="11.5" fill="#FFFFFF" />
                          <path d="M751 146.5 L756 141.5 L759.5 144.5 L765 139 M761 139 H765 V143" stroke="#2563EB" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                          <text x="770" y="147.2" class="b4u-hf-metric-txt">+100% active</text>
                        </g>
                      </g>
                    </g>

                    <!-- ========================================================
                         CARD 2 (UPPER LEFT): SEO4U
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="seo" data-hf-theme="sky" data-hf-pos="left" tabindex="0" role="button" aria-label="SEO4U: Get found when customers search"
                       data-hf-badge="VISIBILITY" data-hf-metric="Rank #1" data-hf-title="SEO4U"
                       data-hf-detail="Research-led SEO, GEO, AIO, SXO and AEO so buyers find you across Google Search, Maps and AI answers. Works on your existing website or alongside Website4U."
                       data-hf-tags="SEO &middot; GEO &middot; AIO &middot; SXO &middot; AEO|Works on Existing Sites|Local &amp; AI Search"
                       data-hf-link="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>" data-hf-cta="Explore SEO4U">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="24" y="128" width="370" height="156" rx="20" fill="#FFFFFF" stroke="#E0EDF8" stroke-width="1.4" filter="url(#hfD_cardShadow)" />
                        <g clip-path="url(#hfD_clipSeo)">
                          <rect x="24" y="128" width="370" height="34" fill="#E8F4FC" />
                          <line x1="24" y1="162" x2="394" y2="162" stroke="#D8EAF8" stroke-width="1" />
                        </g>
                        <circle cx="44" cy="145" r="4.3" fill="#F87171" />
                        <circle cx="57" cy="145" r="4.3" fill="#FBBF24" />
                        <circle cx="70" cy="145" r="4.3" fill="#34D399" />
                        <rect x="86" y="135" width="186" height="20" rx="10" fill="#FFFFFF" />
                        <circle cx="97" cy="144.5" r="3.6" stroke="#64748B" stroke-width="1.3" />
                        <line x1="99.8" y1="147.2" x2="102.5" y2="149.8" stroke="#64748B" stroke-width="1.3" stroke-linecap="round" />
                        <text x="108" y="148.6" class="b4u-hf-url-txt">google.com/search</text>
                        <rect x="282" y="134" width="98" height="22" rx="11" fill="#CCE7FA" />
                        <text x="331" y="148.8" text-anchor="middle" class="b4u-hf-pill-txt" fill="#155B8A">VISIBILITY</text>

                        <!-- Left Icon Tile -->
                        <rect x="42" y="183" width="60" height="60" rx="15" fill="#EFF7FD" stroke="#D8ECFA" stroke-width="1.2" />
                        <circle cx="69" cy="210" r="11" stroke="#2574A9" stroke-width="2.2" fill="#FFFFFF" />
                        <line x1="77.2" y1="218.2" x2="85" y2="226" stroke="#2574A9" stroke-width="2.6" stroke-linecap="round" />

                        <!-- Center Copy -->
                        <text x="116" y="204" class="b4u-hf-title">SEO4U</text>
                        <text x="116" y="227" class="b4u-hf-sub">get found when</text>
                        <text x="116" y="245" class="b4u-hf-sub">customers search</text>

                        <!-- Right Mini Chart Preview -->
                        <rect x="268" y="172" width="112" height="96" rx="12" fill="#F6FAFE" stroke="#DFEEF9" stroke-width="1.2" />
                        <path d="M279 228 L298 214 L312 220 L332 199 L358 184 L358 236 L279 236 Z" fill="url(#hfD_seoArea)" />
                        <path class="b4u-hf-chart-line" d="M279 228 L298 214 L312 220 L332 199 L358 184" stroke="#2582C4" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M350 183 H359 V192" stroke="#2582C4" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                        <g class="b4u-hf-metric-float" filter="url(#hfD_pillShadow)">
                          <rect x="276" y="240" width="96" height="23" rx="11.5" fill="#FFFFFF" />
                          <path d="M286 254.5 L291 249.5 L294.5 252.5 L300 247 M296 247 H300 V251" stroke="#0284C7" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                          <text x="306" y="255.2" class="b4u-hf-metric-txt">Rank #1</text>
                        </g>
                      </g>
                    </g>

                    <!-- ========================================================
                         CARD 3 (LOWER LEFT): SMO4U
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="smo" data-hf-theme="violet" data-hf-pos="left" tabindex="0" role="button" aria-label="SMO4U: Strengthen your social presence"
                       data-hf-badge="SOCIAL ENGAGEMENT" data-hf-metric="142k Reach" data-hf-title="SMO4U"
                       data-hf-detail="Planned content calendars, cohesive visual branding and consistent engagement across Instagram, LinkedIn, Facebook and X."
                       data-hf-tags="Monthly Content Calendar|Multi-Platform Branding|Profile &amp; Reach Growth"
                       data-hf-link="<?php echo esc_url( build4u_page_url( 'services-smo4u' ) ); ?>" data-hf-cta="Explore SMO4U">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="24" y="378" width="370" height="156" rx="20" fill="#FFFFFF" stroke="#E5E0FA" stroke-width="1.4" filter="url(#hfD_cardShadow)" />
                        <g clip-path="url(#hfD_clipSmo)">
                          <rect x="24" y="378" width="370" height="34" fill="#EFEBFD" />
                          <line x1="24" y1="412" x2="394" y2="412" stroke="#E2DCFB" stroke-width="1" />
                        </g>
                        <circle cx="44" cy="395" r="4.3" fill="#F87171" />
                        <circle cx="57" cy="395" r="4.3" fill="#FBBF24" />
                        <circle cx="70" cy="395" r="4.3" fill="#34D399" />
                        <rect x="86" y="385" width="132" height="20" rx="10" fill="#FFFFFF" />
                        <circle cx="97" cy="394.5" r="3.6" stroke="#64748B" stroke-width="1.3" />
                        <line x1="99.8" y1="397.2" x2="102.5" y2="399.8" stroke="#64748B" stroke-width="1.3" stroke-linecap="round" />
                        <rect x="226" y="384" width="156" height="22" rx="11" fill="#DFD7FE" />
                        <text x="304" y="398.8" text-anchor="middle" class="b4u-hf-pill-txt" fill="#4C35A6">SOCIAL ENGAGEMENT</text>

                        <!-- Left Icon Tile -->
                        <rect x="42" y="433" width="60" height="60" rx="15" fill="#F3F0FF" stroke="#E4DEFE" stroke-width="1.2" />
                        <line x1="65" y1="461" x2="78" y2="453" stroke="#5E50C7" stroke-width="2" />
                        <line x1="65" y1="465" x2="78" y2="473" stroke="#5E50C7" stroke-width="2" />
                        <circle cx="62" cy="463" r="4.2" fill="#FFFFFF" stroke="#5E50C7" stroke-width="2" />
                        <circle cx="81" cy="451" r="4.2" fill="#FFFFFF" stroke="#5E50C7" stroke-width="2" />
                        <circle cx="81" cy="475" r="4.2" fill="#FFFFFF" stroke="#5E50C7" stroke-width="2" />

                        <!-- Center Copy -->
                        <text x="116" y="454" class="b4u-hf-title">SMO4U</text>
                        <text x="116" y="477" class="b4u-hf-sub">strengthen your</text>
                        <text x="116" y="495" class="b4u-hf-sub">social presence</text>

                        <!-- Right Social Reach Preview -->
                        <rect x="266" y="422" width="114" height="96" rx="12" fill="#F8F7FF" stroke="#E6E1FC" stroke-width="1.2" />
                        <!-- 4 Social Platform Badges -->
                        <circle cx="284" cy="441" r="9.5" fill="#1877F2" />
                        <text x="284" y="445.2" text-anchor="middle" fill="#FFFFFF" font-family="Inter,sans-serif" font-size="11.5" font-weight="700">f</text>
                        <circle cx="309" cy="441" r="9.5" fill="url(#hfD_igGrad)" />
                        <rect x="304.2" y="436.2" width="9.6" height="9.6" rx="2.8" stroke="#FFFFFF" stroke-width="1.3" />
                        <circle cx="309" cy="441" r="2.1" stroke="#FFFFFF" stroke-width="1.2" />
                        <circle cx="334" cy="441" r="9.5" fill="#EF4444" />
                        <path d="M332 437.8 L337.5 441 L332 444.2 Z" fill="#FFFFFF" />
                        <circle cx="359" cy="441" r="9.5" fill="#2E3A8C" />
                        <text x="359" y="444.5" text-anchor="middle" fill="#FFFFFF" font-family="Inter,sans-serif" font-size="8.5" font-weight="700">in</text>
                        <!-- Wave Chart -->
                        <path d="M275 483 C286 482, 292 474, 301 477 C311 480, 318 463, 329 469 C340 475, 352 454, 370 456 L370 489 L275 489 Z" fill="url(#hfD_smoArea)" />
                        <path class="b4u-hf-chart-line" d="M275 483 C286 482, 292 474, 301 477 C311 480, 318 463, 329 469 C340 475, 352 454, 370 456" stroke="#6366F1" stroke-width="2.3" stroke-linecap="round" />
                        <g class="b4u-hf-metric-float" filter="url(#hfD_pillShadow)">
                          <rect x="271" y="490" width="104" height="23" rx="11.5" fill="#FFFFFF" />
                          <circle cx="282" cy="501.5" r="2" fill="#6D4AFF" />
                          <circle cx="289" cy="498" r="2" fill="#6D4AFF" />
                          <circle cx="289" cy="505" r="2" fill="#6D4AFF" />
                          <path d="M283.5 500.7 L287.5 498.7 M283.5 502.3 L287.5 504.3" stroke="#6D4AFF" stroke-width="1.2" />
                          <text x="296" y="505.2" class="b4u-hf-metric-txt">142k Reach</text>
                        </g>
                      </g>
                    </g>

                    <!-- ========================================================
                         CARD 4 (CENTER TARGET CORE): YOUR BUSINESS
                         ======================================================== -->
                    <g class="b4u-hf-node b4u-hf-node--hub" data-hf-node="hub" data-hf-theme="indigo" data-hf-pos="center" tabindex="0" role="button" aria-label="Your Business at the centre: The Target Core"
                       data-hf-badge="THE TARGET CORE" data-hf-metric="5 Separate · 1 Ecosystem" data-hf-title="Your Business at the Centre"
                       data-hf-detail="Start with any single solution your business needs today — Website4U, SEO4U, SMO4U, Marketing4U or WhatsApp4U — and connect the others whenever you grow."
                       data-hf-tags="Start With Any One|Add Others When Needed|Unified 5-in-1 Ecosystem"
                       data-hf-link="#contact" data-hf-cta="Book Free Consultation">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-hub-surface" x="476" y="234" width="408" height="204" rx="26" fill="url(#hfD_hubWash)" stroke="#E3E7F7" stroke-width="1.5" filter="url(#hfD_hubShadow)" />

                        <!-- Glowing Target Bullseye + Arrow -->
                        <g class="b4u-hf-target-core" id="hubIcon" filter="url(#hfD_targetGlow)">
                          <circle class="b4u-hf-core-ripple" cx="680" cy="292" r="36" fill="none" stroke="#818CF8" stroke-width="1.6" opacity="0.35" />
                          <circle cx="680" cy="292" r="32" fill="#EEF0FF" stroke="url(#hfD_targetGrad)" stroke-width="6" />
                          <circle cx="680" cy="292" r="19" fill="#FFFFFF" stroke="url(#hfD_targetGrad)" stroke-width="5.5" />
                          <circle cx="680" cy="292" r="7.5" fill="url(#hfD_targetGrad)" />
                          <path d="M680 292 L713 259" stroke="#FFFFFF" stroke-width="6.5" stroke-linecap="round" />
                          <path d="M680 292 L713 259" stroke="url(#hfD_targetGrad)" stroke-width="3.6" stroke-linecap="round" />
                          <path d="M700 258 H714 V272" stroke="url(#hfD_targetGrad)" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round" />
                        </g>

                        <text x="680" y="362" text-anchor="middle" class="b4u-hf-hub-title">YOUR BUSINESS</text>
                        <text x="669" y="387" text-anchor="middle" class="b4u-hf-hub-sub">your business at the centre</text>
                        <!-- Small inline target crosshair -->
                        <g transform="translate(776, 382)" aria-hidden="true">
                          <circle cx="0" cy="0" r="6.5" stroke="#475569" stroke-width="1.4" />
                          <circle cx="0" cy="0" r="2.6" stroke="#475569" stroke-width="1.3" />
                          <line x1="0" y1="-9" x2="0" y2="-5" stroke="#475569" stroke-width="1.3" stroke-linecap="round" />
                          <line x1="0" y1="5" x2="0" y2="9" stroke="#475569" stroke-width="1.3" stroke-linecap="round" />
                          <line x1="-9" y1="0" x2="-5" y2="0" stroke="#475569" stroke-width="1.3" stroke-linecap="round" />
                          <line x1="5" y1="0" x2="9" y2="0" stroke="#475569" stroke-width="1.3" stroke-linecap="round" />
                        </g>

                        <!-- THE TARGET CORE Pill -->
                        <rect x="594" y="401" width="172" height="25" rx="12.5" fill="#ECEFFA" stroke="#DCE1F5" stroke-width="1" />
                        <circle cx="611" cy="413.5" r="3.5" fill="#7C5CFA" />
                        <text x="687" y="417.5" text-anchor="middle" class="b4u-hf-pill-txt" fill="#3E4B6E">THE TARGET CORE</text>
                      </g>
                    </g>

                    <!-- ========================================================
                         CARD 5 (UPPER RIGHT): MARKETING4U
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="mkt" data-hf-theme="coral" data-hf-pos="right" tabindex="0" role="button" aria-label="Marketing4U: Nurture leads into customers"
                       data-hf-badge="LEADS &amp; AUTOMATION" data-hf-metric="20 New Leads" data-hf-title="Marketing4U"
                       data-hf-detail="Targeted, consent-based email campaigns and automated follow-up sequences that nurture prospects into loyal repeat customers."
                       data-hf-tags="Automated Email Sequences|SPF &middot; DKIM &middot; DMARC|Lead &amp; Repeat Nurture"
                       data-hf-link="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>" data-hf-cta="Explore Marketing4U">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="966" y="128" width="370" height="156" rx="20" fill="#FFFFFF" stroke="#F8E2E2" stroke-width="1.4" filter="url(#hfD_cardShadow)" />
                        <g clip-path="url(#hfD_clipMkt)">
                          <rect x="966" y="128" width="370" height="34" fill="#FDECEC" />
                          <line x1="966" y1="162" x2="1336" y2="162" stroke="#FAD9D9" stroke-width="1" />
                        </g>
                        <circle cx="986" cy="145" r="4.3" fill="#F87171" />
                        <circle cx="999" cy="145" r="4.3" fill="#FBBF24" />
                        <circle cx="1012" cy="145" r="4.3" fill="#34D399" />
                        <rect x="1028" y="135" width="124" height="20" rx="10" fill="#FFFFFF" />
                        <circle cx="1039" cy="144.5" r="3.6" stroke="#64748B" stroke-width="1.3" />
                        <line x1="1041.8" y1="147.2" x2="1044.5" y2="149.8" stroke="#64748B" stroke-width="1.3" stroke-linecap="round" />
                        <rect x="1160" y="134" width="164" height="22" rx="11" fill="#FAD7D5" />
                        <text x="1242" y="148.8" text-anchor="middle" class="b4u-hf-pill-txt" fill="#9E3636">LEADS &amp; AUTOMATION</text>

                        <!-- Left Icon Tile -->
                        <rect x="984" y="183" width="60" height="60" rx="15" fill="#FEF2F2" stroke="#FADCDC" stroke-width="1.2" />
                        <circle cx="1014" cy="213" r="14" stroke="#DF6059" stroke-width="2" fill="#FFFFFF" />
                        <circle cx="1014" cy="213" r="8" stroke="#DF6059" stroke-width="2" />
                        <circle cx="1014" cy="213" r="3" fill="#DF6059" />
                        <path d="M1014 213 L1026 201 M1021 201 H1026 V206" stroke="#DF6059" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />

                        <!-- Center Copy -->
                        <text x="1056" y="204" class="b4u-hf-title b4u-hf-title--tight">MARKETING4U</text>
                        <text x="1056" y="227" class="b4u-hf-sub">nurture leads</text>
                        <text x="1056" y="245" class="b4u-hf-sub">into customers</text>

                        <!-- Right Conversion Funnel Preview -->
                        <rect x="1208" y="172" width="114" height="96" rx="12" fill="#FFF8F8" stroke="#FADEDE" stroke-width="1.2" />
                        <!-- 3 Incoming Lead Arrows -->
                        <g class="b4u-hf-funnel-drops" stroke="#DC5B54" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M1248 179 V188 M1245 185.5 L1248 188.5 L1251 185.5" />
                          <path d="M1263 177 V187 M1260 184.5 L1263 187.5 L1266 184.5" />
                          <path d="M1278 179 V188 M1275 185.5 L1278 188.5 L1281 185.5" />
                        </g>
                        <!-- 3D Funnel -->
                        <path d="M1240 194 L1286 194 L1268 217 V232 L1258 229 V217 Z" fill="url(#hfD_funnelCone)" />
                        <ellipse cx="1263" cy="194" rx="23" ry="5.5" fill="#F8AFA9" stroke="#E5736C" stroke-width="1" />
                        <!-- Outgoing Arrow -->
                        <path d="M1274 223 H1296 M1292 219.5 L1296.5 223 L1292 226.5" stroke="#DC5B54" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                        <g class="b4u-hf-metric-float" filter="url(#hfD_pillShadow)">
                          <rect x="1210" y="240" width="110" height="23" rx="11.5" fill="#FFFFFF" />
                          <path d="M1219 248 H1229 L1225.5 252.5 V256.5 L1222.5 255.5 V252.5 Z" fill="#E06059" />
                          <text x="1233" y="255.2" class="b4u-hf-metric-txt">20 New Leads</text>
                        </g>
                      </g>
                    </g>

                    <!-- ========================================================
                         CARD 6 (LOWER RIGHT): WHATSAPP4U
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="wa" data-hf-theme="emerald" data-hf-pos="right" tabindex="0" role="button" aria-label="WhatsApp4U: Turn conversations into business"
                       data-hf-badge="CHAT &amp; CLOSE" data-hf-metric="Instant Response" data-hf-title="WhatsApp4U"
                       data-hf-detail="Connect customer enquiries, sales, notifications and support on the official WhatsApp Business Platform with automated replies and a shared inbox."
                       data-hf-tags="Official WhatsApp API|Automated Templates|Shared Team Inbox"
                       data-hf-link="<?php echo esc_url( build4u_page_url( 'services-whatsapp4u' ) ); ?>" data-hf-cta="Explore WhatsApp4U">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="966" y="378" width="370" height="156" rx="20" fill="#FFFFFF" stroke="#DCF3E5" stroke-width="1.4" filter="url(#hfD_cardShadow)" />
                        <g clip-path="url(#hfD_clipWa)">
                          <rect x="966" y="378" width="370" height="34" fill="#E8F8EE" />
                          <line x1="966" y1="412" x2="1336" y2="412" stroke="#D4F0DF" stroke-width="1" />
                        </g>
                        <circle cx="986" cy="395" r="4.3" fill="#F87171" />
                        <circle cx="999" cy="395" r="4.3" fill="#FBBF24" />
                        <circle cx="1012" cy="395" r="4.3" fill="#34D399" />
                        <rect x="1028" y="385" width="160" height="20" rx="10" fill="#FFFFFF" />
                        <circle cx="1039" cy="394.5" r="3.6" stroke="#64748B" stroke-width="1.3" />
                        <line x1="1041.8" y1="397.2" x2="1044.5" y2="399.8" stroke="#64748B" stroke-width="1.3" stroke-linecap="round" />
                        <rect x="1198" y="384" width="126" height="22" rx="11" fill="#C7F0D6" />
                        <text x="1261" y="398.8" text-anchor="middle" class="b4u-hf-pill-txt" fill="#166534">CHAT &amp; CLOSE</text>

                        <!-- Left Icon Tile -->
                        <!-- Left Icon Tile -->
                        <rect x="984" y="433" width="60" height="60" rx="15"
                              fill="#ECFDF3" stroke="#D1FAE5" stroke-width="1.2" />

                        <!-- Actual WhatsApp Logo -->
                        <g transform="translate(997 446) scale(0.04722)">
                            <path
                              d="M360,0C161.18,0,0,161.18,0,360c0,65.41,17.45,126.75,47.94,179.61L0,720l187.02-44.21c51.34,28.18,110.28,44.21,172.98,44.21,198.82,0,360-161.18,360-360S558.82,0,360,0ZM360,655.52c-60.17,0-116.13-17.98-162.82-48.87l-110.49,28.14,30.99-105.61c-33.53-47.93-53.2-106.26-53.2-169.19,0-163.21,132.31-295.52,295.52-295.52s295.52,132.31,295.52,295.52-132.31,295.52-295.52,295.52Z"
                              fill="#00AC55"/>

                            <path
                              d="M444.35,407.52l87.1,41.06c4,1.88,6.56,5.94,6.2,10.34-.94,11.46-5.54,34.43-26.13,55.02-58.12,58.12-162.49-7.64-166.74-10.18-25.67-13.79-50.06-32.24-73.19-55.36-23.12-23.12-41.58-47.52-55.37-73.19-2.55-4.24-68.31-108.61-10.18-166.74,20.59-20.59,43.56-25.19,55.02-26.13,4.41-.36,8.46,2.2,10.34,6.2l41.07,87.1c1.94,4.12,1.09,9.02-2.13,12.24l-30.61,30.61c-6.62,6.62-8.56,16.93-4,25.11,11.17,20.03,26.19,39.32,43.59,57.07,17.75,17.4,37.04,32.43,57.07,43.59,8.18,4.56,18.48,2.62,25.11-4l30.61-30.61c3.22-3.22,8.12-4.08,12.24-2.13Z"
                              fill="#00AC55"/>
                        </g>

                        <!-- Center Copy -->
                        <text x="1056" y="454" class="b4u-hf-title b4u-hf-title--tight">WHATSAPP4U</text>
                        <text x="1056" y="477" class="b4u-hf-sub">turn conversations</text>
                        <text x="1056" y="495" class="b4u-hf-sub">into business</text>

                        <!-- Right Chat Preview -->
                        <rect x="1202" y="422" width="120" height="96" rx="12" fill="#F4FCF7" stroke="#D8F3E2" stroke-width="1.2" />
                        <!-- Incoming White Chat Bubble with Avatar -->
                        <g filter="url(#hfD_pillShadow)">
                          <rect x="1210" y="431" width="82" height="22" rx="8" fill="#FFFFFF" />
                        </g>
                        <circle cx="1221" cy="442" r="6.5" fill="#FDE68A" />
                        <circle cx="1221" cy="440.2" r="2.5" fill="#78350F" />
                        <path d="M1216.2 446.8 C1217.5 444.2 1224.5 444.2 1225.8 446.8" fill="#92400E" />
                        <rect x="1232" y="437.5" width="48" height="3.2" rx="1.6" fill="#CBD5E1" />
                        <rect x="1232" y="443.5" width="34" height="3.2" rx="1.6" fill="#E2E8F0" />
                        <!-- Outgoing Green Bubble -->
                        <rect class="b4u-hf-wa-out" x="1244" y="459" width="70" height="22" rx="8" fill="url(#hfD_waBubble)" />
                        <path d="M1311 477 L1317 481 L1313 473 Z" fill="#22C55E" />
                        <rect x="1252" y="465.5" width="52" height="3.2" rx="1.6" fill="#DCFCE7" />
                        <rect x="1252" y="471.5" width="38" height="3.2" rx="1.6" fill="#BBF7D0" />
                        <!-- Metric Pill -->
                        <g class="b4u-hf-metric-float" filter="url(#hfD_pillShadow)">
                          <rect x="1196" y="490" width="128" height="23" rx="11.5" fill="#FFFFFF" />
                          <rect x="1205" y="496.5" width="11" height="9" rx="2.5" fill="#22C55E" />
                          <line x1="1207.5" y1="500" x2="1213.5" y2="500" stroke="#FFFFFF" stroke-width="1.3" stroke-linecap="round" />
                          <line x1="1207.5" y1="502.5" x2="1211.5" y2="502.5" stroke="#FFFFFF" stroke-width="1.3" stroke-linecap="round" />
                          <text x="1220" y="505.2" class="b4u-hf-metric-txt">Instant Response</text>
                        </g>
                      </g>
                    </g>

                    <!-- ========================================================
                         CARD 7 (BOTTOM CENTER): 5 IN 1 SOLUTION
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="suite" data-hf-theme="slate" data-hf-pos="bottom" tabindex="0" role="button" aria-label="5 in 1 Solution: All connected in one unified ecosystem"
                       data-hf-badge="COMPLETE ECOSYSTEM" data-hf-metric="All 5 Connected" data-hf-title="5-in-1 Connected Ecosystem"
                       data-hf-detail="Start with one solution or combine all five — Website4U, SEO4U, SMO4U, Marketing4U and WhatsApp4U planned together under one roof."
                       data-hf-tags="Start With One|Grow With Five|One Digital Partner"
                       data-hf-link="#pillars-title" data-hf-cta="See All 5 Solutions">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="490" y="500" width="380" height="132" rx="20" fill="#FFFFFF" stroke="#E2E8F5" stroke-width="1.4" filter="url(#hfD_cardShadow)" />
                        <!-- Top-Right Overlapping Ecosystem Pill (Exact Image 2 Detail) -->
                        <rect x="692" y="489" width="166" height="24" rx="12" fill="#E6EEF9" stroke="#D5E2F4" stroke-width="1" />
                        <text x="775" y="504.5" text-anchor="middle" class="b4u-hf-pill-txt" fill="#2A4674">COMPLETE ECOSYSTEM</text>

                        <!-- Left 2x2 Grid Icon Tile -->
                        <rect x="508" y="536" width="60" height="60" rx="15" fill="#EFF2FD" stroke="#DDE3FA" stroke-width="1.2" />
                        <rect x="524" y="552" width="12" height="12" rx="3" stroke="#5A67D8" stroke-width="2" fill="#FFFFFF" />
                        <rect x="540" y="552" width="12" height="12" rx="3" stroke="#5A67D8" stroke-width="2" fill="#FFFFFF" />
                        <rect x="524" y="568" width="12" height="12" rx="3" stroke="#5A67D8" stroke-width="2" fill="#FFFFFF" />
                        <rect x="540" y="568" width="12" height="12" rx="3" stroke="#5A67D8" stroke-width="2" fill="#FFFFFF" />

                        <!-- Center Copy -->
                        <text x="582" y="555" class="b4u-hf-title">5 IN 1 SOLUTION</text>
                        <text x="582" y="578" class="b4u-hf-sub">all connected in one</text>
                        <text x="582" y="596" class="b4u-hf-sub">unified ecosystem</text>

                        <!-- Right Tilted Isometric 5-Node Board -->
                        <g transform="translate(804, 572) rotate(-13)" filter="url(#hfD_pillShadow)">
                          <rect x="-44" y="-38" width="88" height="76" rx="12" fill="#F8FAFF" stroke="#DCE6F7" stroke-width="1.4" />
                          <line x1="-24" y1="-20" x2="0" y2="0" stroke="#93C5FD" stroke-width="1.8" />
                          <line x1="24" y1="-20" x2="0" y2="0" stroke="#93C5FD" stroke-width="1.8" />
                          <line x1="-24" y1="20" x2="0" y2="0" stroke="#93C5FD" stroke-width="1.8" />
                          <line x1="24" y1="20" x2="0" y2="0" stroke="#93C5FD" stroke-width="1.8" />
                          <rect x="-33" y="-29" width="18" height="18" rx="5" fill="#3B82F6" />
                          <circle cx="-24" cy="-20" r="3.5" fill="#DBEAFE" />
                          <rect x="15" y="-29" width="18" height="18" rx="5" fill="#60A5FA" />
                          <circle cx="24" cy="-20" r="3.5" fill="#EFF6FF" />
                          <rect x="-33" y="11" width="18" height="18" rx="5" fill="#6366F1" />
                          <circle cx="-24" cy="20" r="3.5" fill="#E0E7FF" />
                          <rect x="15" y="11" width="18" height="18" rx="5" fill="#4F46E5" />
                          <circle cx="24" cy="20" r="3.5" fill="#E0E7FF" />
                          <rect x="-12" y="-12" width="24" height="24" rx="7" fill="#2563EB" stroke="#FFFFFF" stroke-width="1.6" />
                          <rect x="-5" y="-5" width="10" height="10" rx="2.5" stroke="#FFFFFF" stroke-width="1.5" />
                        </g>
                      </g>
                    </g>
                  </svg>
                </div>

                <!-- ============================================================
                     MOBILE LIVING VISUAL FLOW (<= 760px)
                     ============================================================ -->
                <div class="b4u-hf-stage b4u-hf-stage--mobile" id="diagramMobile">
                  <svg class="b4u-hf-svg b4u-hf-svg--mobile" viewBox="0 0 600 1036" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Your business at the centre, connected with Website4U, SEO4U, Marketing4U, SMO4U, WhatsApp4U, and the 5 in 1 unified ecosystem">
                    <defs>
                      <filter id="hfM_cardShadow" x="-14%" y="-10%" width="128%" height="128%">
                        <feDropShadow dx="0" dy="12" stdDeviation="14" flood-color="#1E3A5F" flood-opacity="0.08" />
                        <feDropShadow dx="0" dy="3" stdDeviation="4" flood-color="#0F172A" flood-opacity="0.04" />
                      </filter>
                      <filter id="hfM_hubShadow" x="-18%" y="-16%" width="136%" height="138%">
                        <feDropShadow dx="0" dy="18" stdDeviation="20" flood-color="#4338CA" flood-opacity="0.12" />
                        <feDropShadow dx="0" dy="4" stdDeviation="8" flood-color="#0F172A" flood-opacity="0.05" />
                      </filter>
                      <filter id="hfM_pillShadow" x="-15%" y="-25%" width="130%" height="160%">
                        <feDropShadow dx="0" dy="4" stdDeviation="5" flood-color="#0F172A" flood-opacity="0.09" />
                      </filter>
                      <filter id="hfM_pulseGlow" x="-150%" y="-150%" width="400%" height="400%">
                        <feGaussianBlur stdDeviation="3.2" result="blur" />
                        <feMerge>
                          <feMergeNode in="blur" />
                          <feMergeNode in="SourceGraphic" />
                        </feMerge>
                      </filter>
                      <filter id="hfM_targetGlow" x="-40%" y="-40%" width="180%" height="180%">
                        <feDropShadow dx="0" dy="5" stdDeviation="7" flood-color="#6366F1" flood-opacity="0.32" />
                      </filter>

                      <radialGradient id="hfM_auraHub" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#818CF8" stop-opacity="0.22" />
                        <stop offset="100%" stop-color="#818CF8" stop-opacity="0" />
                      </radialGradient>
                      <radialGradient id="hfM_auraCoral" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#FB7185" stop-opacity="0.18" />
                        <stop offset="100%" stop-color="#FB7185" stop-opacity="0" />
                      </radialGradient>
                      <radialGradient id="hfM_auraMint" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#34D399" stop-opacity="0.18" />
                        <stop offset="100%" stop-color="#34D399" stop-opacity="0" />
                      </radialGradient>
                      <radialGradient id="hfM_auraViolet" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#A78BFA" stop-opacity="0.18" />
                        <stop offset="100%" stop-color="#A78BFA" stop-opacity="0" />
                      </radialGradient>
                      <radialGradient id="hfM_auraBlue" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#60A5FA" stop-opacity="0.18" />
                        <stop offset="100%" stop-color="#60A5FA" stop-opacity="0" />
                      </radialGradient>

                      <linearGradient id="hfM_targetGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#5B6CFA" />
                        <stop offset="100%" stop-color="#8B5CF6" />
                      </linearGradient>
                      <linearGradient id="hfM_hubWash" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FFFFFF" />
                        <stop offset="70%" stop-color="#FAFBFD" />
                        <stop offset="100%" stop-color="#F1F3FD" />
                      </linearGradient>
                      <linearGradient id="hfM_seoArea" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.34" />
                        <stop offset="100%" stop-color="#38BDF8" stop-opacity="0.02" />
                      </linearGradient>
                      <linearGradient id="hfM_smoArea" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" stop-color="#7C5CFA" stop-opacity="0.36" />
                        <stop offset="100%" stop-color="#7C5CFA" stop-opacity="0.02" />
                      </linearGradient>
                      <linearGradient id="hfM_igGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#FDBA74" />
                        <stop offset="50%" stop-color="#EC4899" />
                        <stop offset="100%" stop-color="#7C3AED" />
                      </linearGradient>
                      <linearGradient id="hfM_funnelCone" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#F6938D" />
                        <stop offset="100%" stop-color="#DC5B54" />
                      </linearGradient>
                      <linearGradient id="hfM_waBubble" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#34D399" />
                        <stop offset="100%" stop-color="#22C55E" />
                      </linearGradient>
                    </defs>

                    <!-- Ambient Auras -->
                    <g aria-hidden="true">
                      <ellipse cx="300" cy="512" rx="190" ry="140" fill="url(#hfM_auraHub)" />
                      <ellipse cx="300" cy="140" rx="130" ry="130" fill="url(#hfM_auraBlue)" />
                      <ellipse cx="106" cy="256" rx="115" ry="130" fill="url(#hfM_auraBlue)" />
                      <ellipse cx="494" cy="256" rx="115" ry="130" fill="url(#hfM_auraCoral)" />
                      <ellipse cx="106" cy="768" rx="115" ry="130" fill="url(#hfM_auraViolet)" />
                      <ellipse cx="494" cy="768" rx="115" ry="130" fill="url(#hfM_auraMint)" />
                      <ellipse cx="300" cy="892" rx="135" ry="130" fill="url(#hfM_auraBlue)" />
                    </g>

                    <!-- ========================================================
                         MOBILE DIRECTIONAL CONNECTORS & PULSES (Exact Image 1)
                         ======================================================== -->
                    <g class="b4u-hf-wires" aria-hidden="true">
                      <!-- 1. Website4U -> YOUR BUSINESS (Down) -->
                      <g class="b4u-hf-wire" data-hf-wire="web">
                        <path id="hfM_path_web" class="b4u-hf-track" d="M 300 266 L 300 397" stroke="#3B82C4" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 300 266 L 300 397" stroke="#60A5FA" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 292 389 L 300 399 L 308 389" stroke="#3B82C4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- 2. SEO4U -> YOUR BUSINESS (Down then Right L-curve) -->
                      <g class="b4u-hf-wire" data-hf-wire="seo">
                        <path id="hfM_path_seo" class="b4u-hf-track" d="M 106 386 L 106 456 Q 106 478, 128 478 L 160 478" stroke="#388EBC" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 106 386 L 106 456 Q 106 478, 128 478 L 160 478" stroke="#38BDF8" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 152 470 L 162 478 L 152 486" stroke="#388EBC" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- 3. MARKETING4U -> YOUR BUSINESS (Down then Left L-curve) -->
                      <g class="b4u-hf-wire" data-hf-wire="mkt">
                        <path id="hfM_path_mkt" class="b4u-hf-track" d="M 494 386 L 494 456 Q 494 478, 472 478 L 440 478" stroke="#E0746E" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 494 386 L 494 456 Q 494 478, 472 478 L 440 478" stroke="#FDA4AF" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 448 470 L 438 478 L 448 486" stroke="#E0746E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- 4. SMO4U -> YOUR BUSINESS (Up then Right L-curve) -->
                      <g class="b4u-hf-wire" data-hf-wire="smo">
                        <path id="hfM_path_smo" class="b4u-hf-track" d="M 106 638 L 106 568 Q 106 546, 128 546 L 160 546" stroke="#7E6BC4" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 106 638 L 106 568 Q 106 546, 128 546 L 160 546" stroke="#A78BFA" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 152 538 L 162 546 L 152 554" stroke="#7E6BC4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- 5. WHATSAPP4U -> YOUR BUSINESS (Up then Left L-curve) -->
                      <g class="b4u-hf-wire" data-hf-wire="wa">
                        <path id="hfM_path_wa" class="b4u-hf-track" d="M 494 638 L 494 568 Q 494 546, 472 546 L 440 546" stroke="#4CB782" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 494 638 L 494 568 Q 494 546, 472 546 L 440 546" stroke="#6EE7B7" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 448 538 L 438 546 L 448 554" stroke="#4CB782" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- 6. YOUR BUSINESS -> 5 IN 1 SOLUTION (Down) -->
                      <g class="b4u-hf-wire" data-hf-wire="suite">
                        <path id="hfM_path_suite" class="b4u-hf-track" d="M 300 620 L 300 759" stroke="#6E78B7" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-stream" d="M 300 620 L 300 759" stroke="#818CF8" stroke-width="2.5" stroke-linecap="round" />
                        <path class="b4u-hf-head" d="M 292 751 L 300 761 L 308 751" stroke="#6E78B7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                      </g>

                      <!-- Mobile Traveling Pulse Dots -->
                      <circle class="b4u-hf-pulse" r="4.2" fill="#2563EB" filter="url(#hfM_pulseGlow)" data-hf-path="hfM_path_web" data-hf-wire-dot="web" />
                      <circle class="b4u-hf-pulse" r="4.2" fill="#0284C7" filter="url(#hfM_pulseGlow)" data-hf-path="hfM_path_seo" data-hf-wire-dot="seo" />
                      <circle class="b4u-hf-pulse" r="4.2" fill="#E11D48" filter="url(#hfM_pulseGlow)" data-hf-path="hfM_path_mkt" data-hf-wire-dot="mkt" />
                      <circle class="b4u-hf-pulse" r="4.2" fill="#7C3AED" filter="url(#hfM_pulseGlow)" data-hf-path="hfM_path_smo" data-hf-wire-dot="smo" />
                      <circle class="b4u-hf-pulse" r="4.2" fill="#16A34A" filter="url(#hfM_pulseGlow)" data-hf-path="hfM_path_wa" data-hf-wire-dot="wa" />
                      <circle class="b4u-hf-pulse" r="4.2" fill="#4F46E5" filter="url(#hfM_pulseGlow)" data-hf-path="hfM_path_suite" data-hf-wire-dot="suite" />
                    </g>

                    <!-- ========================================================
                         MOBILE CARD 1 (TOP CENTER): Website4U
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="web" data-hf-theme="blue" tabindex="0" role="button" aria-label="Website4U: Build your digital foundation"
                       data-hf-badge="FOUNDATION" data-hf-metric="+100% active" data-hf-title="Website4U"
                       data-hf-detail="Fast, mobile-first business websites with pages and content prepared around your business. Start with Website4U alone and connect SEO4U or other solutions whenever needed."
                       data-hf-tags="Mobile-First Design|Business-Tailored Content|Start Standalone"
                       data-hf-link="<?php echo esc_url( build4u_page_url( 'services-website4u' ) ); ?>" data-hf-cta="Explore Website4U">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="212" y="18" width="176" height="248" rx="20" fill="#FFFFFF" stroke="#E2ECF8" stroke-width="1.3" filter="url(#hfM_cardShadow)" />
                        <!-- Top Website Wireframe Preview -->
                        <rect x="226" y="32" width="148" height="96" rx="12" fill="#F5F9FF" stroke="#E1ECF9" stroke-width="1.2" />
                        <circle cx="238" cy="43" r="2.6" fill="#3B82F6" />
                        <rect x="245" y="40.5" width="24" height="5" rx="2.5" fill="#BFDBFE" />
                        <rect x="346" y="40.5" width="18" height="5" rx="2.5" fill="#60A5FA" />
                        <rect x="236" y="60" width="44" height="5.5" rx="2.75" fill="#64748B" />
                        <rect x="236" y="70" width="34" height="4" rx="2" fill="#94A3B8" />
                        <rect x="236" y="78" width="38" height="4" rx="2" fill="#CBD5E1" />
                        <rect x="236" y="90" width="28" height="7" rx="3.5" fill="#3B82F6" />
                        <rect x="292" y="56" width="72" height="50" rx="7" fill="#DBEAFE" />
                        <circle cx="310" cy="70" r="5" fill="#3B82F6" />
                        <path d="M296 102 L314 82 L328 94 L342 76 L360 102 Z" fill="#3B82F6" />
                        <!-- Floating Metric Pill -->
                        <g filter="url(#hfM_pillShadow)">
                          <rect x="236" y="114" width="128" height="25" rx="12.5" fill="#FFFFFF" />
                          <path d="M247 129.5 L252.5 124 L256 127.5 L262 121.5 M258 121.5 H262 V125.5" stroke="#2563EB" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                          <text x="268" y="130.5" class="b4u-hf-m-metric">+100% active</text>
                        </g>
                        <text x="300" y="168" text-anchor="middle" class="b4u-hf-m-title">Website4U</text>
                        <text x="300" y="191" text-anchor="middle" class="b4u-hf-m-sub">build your digital</text>
                        <text x="300" y="210" text-anchor="middle" class="b4u-hf-m-sub">foundation</text>
                        <rect x="238" y="226" width="124" height="25" rx="12.5" fill="#D5E6FF" />
                        <text x="300" y="242.5" text-anchor="middle" class="b4u-hf-m-pill" fill="#1E4FAF">FOUNDATION</text>
                      </g>
                    </g>

                    <!-- ========================================================
                         MOBILE CARD 2 (UPPER LEFT): SEO4U
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="seo" data-hf-theme="sky" tabindex="0" role="button" aria-label="SEO4U: Get found when customers search"
                       data-hf-badge="VISIBILITY" data-hf-metric="Rank #1" data-hf-title="SEO4U"
                       data-hf-detail="Research-led SEO, GEO, AIO, SXO and AEO so buyers find you across Google Search, Maps and AI answers. Works on your existing website or alongside Website4U."
                       data-hf-tags="SEO &middot; GEO &middot; AIO &middot; SXO &middot; AEO|Works on Existing Sites|Local &amp; AI Search"
                       data-hf-link="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>" data-hf-cta="Explore SEO4U">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="18" y="128" width="176" height="258" rx="20" fill="#FFFFFF" stroke="#E0EDF8" stroke-width="1.3" filter="url(#hfM_cardShadow)" />
                        <rect x="30" y="142" width="152" height="106" rx="12" fill="#F6FAFE" stroke="#DFEEF9" stroke-width="1.2" />
                        <!-- Search Bar -->
                        <rect x="37" y="149" width="138" height="22" rx="11" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="1" />
                        <circle cx="48" cy="160" r="3.8" stroke="#64748B" stroke-width="1.3" />
                        <line x1="51" y1="163" x2="53.8" y2="165.8" stroke="#64748B" stroke-width="1.3" stroke-linecap="round" />
                        <text x="58" y="163.8" class="b4u-hf-m-url">google.com/search</text>
                        <!-- Rising Trend Chart -->
                        <path d="M44 224 L74 202 L98 209 L126 186 L160 176 L160 232 L44 232 Z" fill="url(#hfM_seoArea)" />
                        <path d="M44 224 L74 202 L98 209 L126 186 L160 176" stroke="#2582C4" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M151 174 H161 V184" stroke="#2582C4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        <!-- Floating Metric Pill -->
                        <g filter="url(#hfM_pillShadow)">
                          <rect x="52" y="232" width="108" height="25" rx="12.5" fill="#FFFFFF" />
                          <path d="M64 247.5 L69.5 242 L73 245.5 L79 239.5 M75 239.5 H79 V243.5" stroke="#0284C7" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                          <text x="86" y="248.5" class="b4u-hf-m-metric">Rank #1</text>
                        </g>
                        <text x="106" y="286" text-anchor="middle" class="b4u-hf-m-title">SEO4U</text>
                        <text x="106" y="309" text-anchor="middle" class="b4u-hf-m-sub">get found when</text>
                        <text x="106" y="328" text-anchor="middle" class="b4u-hf-m-sub">customers search</text>
                        <rect x="50" y="345" width="112" height="25" rx="12.5" fill="#CFE7FA" />
                        <text x="106" y="361.5" text-anchor="middle" class="b4u-hf-m-pill" fill="#155B8A">VISIBILITY</text>
                      </g>
                    </g>

                    <!-- ========================================================
                         MOBILE CARD 3 (UPPER RIGHT): MARKETING4U
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="mkt" data-hf-theme="coral" tabindex="0" role="button" aria-label="Marketing4U: Nurture leads into customers"
                       data-hf-badge="LEADS &amp; AUTOMATION" data-hf-metric="20 New Leads" data-hf-title="Marketing4U"
                       data-hf-detail="Targeted, consent-based email campaigns and automated follow-up sequences that nurture prospects into loyal repeat customers."
                       data-hf-tags="Automated Email Sequences|SPF &middot; DKIM &middot; DMARC|Lead &amp; Repeat Nurture"
                       data-hf-link="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>" data-hf-cta="Explore Marketing4U">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="406" y="128" width="176" height="258" rx="20" fill="#FFFFFF" stroke="#F8E2E2" stroke-width="1.3" filter="url(#hfM_cardShadow)" />
                        <rect x="418" y="142" width="152" height="106" rx="12" fill="#FFF7F7" stroke="#FADEDE" stroke-width="1.2" />
                        <!-- Funnel + Arrows -->
                        <g stroke="#DC5B54" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                          <path d="M474 150 V162 M470.5 158.5 L474 162.5 L477.5 158.5" />
                          <path d="M494 147 V161 M490.5 157.5 L494 161.5 L497.5 157.5" />
                          <path d="M514 150 V162 M510.5 158.5 L514 162.5 L517.5 158.5" />
                        </g>
                        <path d="M462 170 L526 170 L501 200 V222 L487 218 V200 Z" fill="url(#hfM_funnelCone)" />
                        <ellipse cx="494" cy="170" rx="32" ry="7.5" fill="#F8AFA9" stroke="#E5736C" stroke-width="1" />
                        <path d="M509 208 H540 M535 203.5 L540.5 208 L535 212.5" stroke="#DC5B54" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <!-- Floating Metric Pill -->
                        <g filter="url(#hfM_pillShadow)">
                          <rect x="428" y="232" width="132" height="25" rx="12.5" fill="#FFFFFF" />
                          <path d="M439 240.5 H450 L446 245.5 V250 L443 249 V245.5 Z" fill="#E06059" />
                          <text x="455" y="248.5" class="b4u-hf-m-metric">20 New Leads</text>
                        </g>
                        <text x="494" y="286" text-anchor="middle" class="b4u-hf-m-title b4u-hf-m-title--sm">MARKETING4U</text>
                        <text x="494" y="309" text-anchor="middle" class="b4u-hf-m-sub">nurture leads</text>
                        <text x="494" y="328" text-anchor="middle" class="b4u-hf-m-sub">into customers</text>
                        <rect x="415" y="345" width="158" height="25" rx="12.5" fill="#FAD7D5" />
                        <text x="494" y="361.5" text-anchor="middle" class="b4u-hf-m-pill b4u-hf-m-pill--sm" fill="#9E3636">LEADS &amp; AUTOMATION</text>
                      </g>
                    </g>

                    <!-- ========================================================
                         MOBILE CARD 4 (CENTER HUB): YOUR BUSINESS
                         ======================================================== -->
                    <g class="b4u-hf-node b4u-hf-node--hub" data-hf-node="hub" data-hf-theme="indigo" tabindex="0" role="button" aria-label="Your Business at the centre: The Target Core"
                       data-hf-badge="THE TARGET CORE" data-hf-metric="5 Separate · 1 Ecosystem" data-hf-title="Your Business at the Centre"
                       data-hf-detail="Start with any single solution your business needs today — Website4U, SEO4U, SMO4U, Marketing4U or WhatsApp4U — and connect the others whenever you grow."
                       data-hf-tags="Start With Any One|Add Others When Needed|Unified 5-in-1 Ecosystem"
                       data-hf-link="#contact" data-hf-cta="Book Free Consultation">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-hub-surface" x="166" y="404" width="268" height="216" rx="24" fill="url(#hfM_hubWash)" stroke="#E3E7F7" stroke-width="1.5" filter="url(#hfM_hubShadow)" />
                        <g class="b4u-hf-target-core" filter="url(#hfM_targetGlow)">
                          <circle class="b4u-hf-core-ripple" cx="300" cy="466" r="36" fill="none" stroke="#818CF8" stroke-width="1.6" opacity="0.35" />
                          <circle cx="300" cy="466" r="32" fill="#EEF0FF" stroke="url(#hfM_targetGrad)" stroke-width="6" />
                          <circle cx="300" cy="466" r="19" fill="#FFFFFF" stroke="url(#hfM_targetGrad)" stroke-width="5.5" />
                          <circle cx="300" cy="466" r="7.5" fill="url(#hfM_targetGrad)" />
                          <path d="M300 466 L333 433" stroke="#FFFFFF" stroke-width="6.5" stroke-linecap="round" />
                          <path d="M300 466 L333 433" stroke="url(#hfM_targetGrad)" stroke-width="3.6" stroke-linecap="round" />
                          <path d="M320 432 H334 V446" stroke="url(#hfM_targetGrad)" stroke-width="3.6" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                        <text x="300" y="538" text-anchor="middle" class="b4u-hf-m-hub-title">YOUR BUSINESS</text>
                        <text x="290" y="564" text-anchor="middle" class="b4u-hf-m-hub-sub">your business at the centre</text>
                        <g transform="translate(392, 559)" aria-hidden="true">
                          <circle cx="0" cy="0" r="6" stroke="#475569" stroke-width="1.3" />
                          <circle cx="0" cy="0" r="2.3" stroke="#475569" stroke-width="1.2" />
                          <path d="M0 -6 L5 -11" stroke="#475569" stroke-width="1.3" stroke-linecap="round" />
                        </g>
                        <rect x="216" y="580" width="168" height="25" rx="12.5" fill="#ECEFFA" stroke="#DCE1F5" stroke-width="1" />
                        <circle cx="232" cy="592.5" r="3.4" fill="#7C5CFA" />
                        <text x="306" y="596.5" text-anchor="middle" class="b4u-hf-m-pill" fill="#3E4B6E">THE TARGET CORE</text>
                      </g>
                    </g>

                    <!-- ========================================================
                         MOBILE CARD 5 (LOWER LEFT): SMO4U
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="smo" data-hf-theme="violet" tabindex="0" role="button" aria-label="SMO4U: Strengthen your social presence"
                       data-hf-badge="SOCIAL ENGAGEMENT" data-hf-metric="142k Reach" data-hf-title="SMO4U"
                       data-hf-detail="Planned content calendars, cohesive visual branding and consistent engagement across Instagram, LinkedIn, Facebook and X."
                       data-hf-tags="Monthly Content Calendar|Multi-Platform Branding|Profile &amp; Reach Growth"
                       data-hf-link="<?php echo esc_url( build4u_page_url( 'services-smo4u' ) ); ?>" data-hf-cta="Explore SMO4U">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="18" y="638" width="176" height="258" rx="20" fill="#FFFFFF" stroke="#E5E0FA" stroke-width="1.3" filter="url(#hfM_cardShadow)" />
                        <rect x="30" y="652" width="152" height="106" rx="12" fill="#F8F7FF" stroke="#E6E1FC" stroke-width="1.2" />
                        <!-- 4 Social Icons -->
                        <circle cx="54" cy="676" r="12.5" fill="#1877F2" />
                        <text x="54" y="681.5" text-anchor="middle" fill="#FFFFFF" font-family="Inter,sans-serif" font-size="15" font-weight="700">f</text>
                        <circle cx="88.5" cy="676" r="12.5" fill="url(#hfM_igGrad)" />
                        <rect x="82.2" y="669.7" width="12.6" height="12.6" rx="3.5" stroke="#FFFFFF" stroke-width="1.5" />
                        <circle cx="88.5" cy="676" r="2.8" stroke="#FFFFFF" stroke-width="1.4" />
                        <circle cx="123" cy="676" r="12.5" fill="#EF4444" />
                        <path d="M120.5 672 L127.5 676 L120.5 680 Z" fill="#FFFFFF" />
                        <circle cx="157.5" cy="676" r="12.5" fill="#2E3A8C" />
                        <text x="157.5" y="680.2" text-anchor="middle" fill="#FFFFFF" font-family="Inter,sans-serif" font-size="10.5" font-weight="700">in</text>
                        <!-- Wave Chart -->
                        <path d="M38 734 C54 732, 62 720, 76 725 C90 730, 102 706, 118 714 C134 722, 150 695, 174 698 L174 744 L38 744 Z" fill="url(#hfM_smoArea)" />
                        <path d="M38 734 C54 732, 62 720, 76 725 C90 730, 102 706, 118 714 C134 722, 150 695, 174 698" stroke="#6366F1" stroke-width="2.6" stroke-linecap="round" />
                        <!-- Floating Metric Pill -->
                        <g filter="url(#hfM_pillShadow)">
                          <rect x="45" y="742" width="122" height="25" rx="12.5" fill="#FFFFFF" />
                          <circle cx="58" cy="754.5" r="2.2" fill="#6D4AFF" />
                          <circle cx="65.5" cy="750.5" r="2.2" fill="#6D4AFF" />
                          <circle cx="65.5" cy="758.5" r="2.2" fill="#6D4AFF" />
                          <path d="M59.8 753.6 L63.8 751.4 M59.8 755.4 L63.8 757.6" stroke="#6D4AFF" stroke-width="1.3" />
                          <text x="73" y="758.5" class="b4u-hf-m-metric">142k Reach</text>
                        </g>
                        <text x="106" y="796" text-anchor="middle" class="b4u-hf-m-title">SMO4U</text>
                        <text x="106" y="819" text-anchor="middle" class="b4u-hf-m-sub">strengthen your</text>
                        <text x="106" y="838" text-anchor="middle" class="b4u-hf-m-sub">social presence</text>
                        <rect x="27" y="855" width="158" height="25" rx="12.5" fill="#DFD7FE" />
                        <text x="106" y="871.5" text-anchor="middle" class="b4u-hf-m-pill b4u-hf-m-pill--sm" fill="#4C35A6">SOCIAL ENGAGEMENT</text>
                      </g>
                    </g>

                    <!-- ========================================================
                         MOBILE CARD 6 (LOWER RIGHT): WHATSAPP4U
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="wa" data-hf-theme="emerald" tabindex="0" role="button" aria-label="WhatsApp4U: Turn conversations into business"
                       data-hf-badge="CHAT &amp; CLOSE" data-hf-metric="Instant Response" data-hf-title="WhatsApp4U"
                       data-hf-detail="Connect customer enquiries, sales, notifications and support on the official WhatsApp Business Platform with automated replies and a shared inbox."
                       data-hf-tags="Official WhatsApp API|Automated Templates|Shared Team Inbox"
                       data-hf-link="<?php echo esc_url( build4u_page_url( 'services-whatsapp4u' ) ); ?>" data-hf-cta="Explore WhatsApp4U">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="406" y="638" width="176" height="258" rx="20" fill="#FFFFFF" stroke="#DCF3E5" stroke-width="1.3" filter="url(#hfM_cardShadow)" />
                        <rect x="418" y="652" width="152" height="106" rx="12" fill="#F4FCF7" stroke="#D8F3E2" stroke-width="1.2" />
                        <!-- Incoming White Bubble -->
                        <g filter="url(#hfM_pillShadow)">
                          <rect x="426" y="662" width="104" height="28" rx="10" fill="#FFFFFF" />
                        </g>
                        <circle cx="440" cy="676" r="8.5" fill="#FDE68A" />
                        <circle cx="440" cy="673.8" r="3.2" fill="#78350F" />
                        <path d="M434 682 C435.8 678.8 444.2 678.8 446 682" fill="#92400E" />
                        <rect x="454" y="670.5" width="62" height="3.8" rx="1.9" fill="#CBD5E1" />
                        <rect x="454" y="678" width="44" height="3.8" rx="1.9" fill="#E2E8F0" />
                        <!-- Outgoing Green Bubble -->
                        <rect x="472" y="698" width="88" height="28" rx="10" fill="url(#hfM_waBubble)" />
                        <path d="M556 722 L564 727 L559 717 Z" fill="#22C55E" />
                        <rect x="482" y="706.5" width="66" height="3.8" rx="1.9" fill="#DCFCE7" />
                        <rect x="482" y="714" width="48" height="3.8" rx="1.9" fill="#BBF7D0" />
                        <!-- Floating Metric Pill -->
                        <g filter="url(#hfM_pillShadow)">
                          <rect x="420" y="742" width="148" height="25" rx="12.5" fill="#FFFFFF" />
                          <rect x="430" y="749.5" width="12" height="10" rx="2.5" fill="#22C55E" />
                          <line x1="432.8" y1="753.2" x2="439.2" y2="753.2" stroke="#FFFFFF" stroke-width="1.3" stroke-linecap="round" />
                          <line x1="432.8" y1="756" x2="437" y2="756" stroke="#FFFFFF" stroke-width="1.3" stroke-linecap="round" />
                          <text x="447" y="758.5" class="b4u-hf-m-metric b4u-hf-m-metric--sm">Instant Response</text>
                        </g>
                        <text x="494" y="796" text-anchor="middle" class="b4u-hf-m-title b4u-hf-m-title--sm">WHATSAPP4U</text>
                        <text x="494" y="819" text-anchor="middle" class="b4u-hf-m-sub">turn conversations</text>
                        <text x="494" y="838" text-anchor="middle" class="b4u-hf-m-sub">into business</text>
                        <rect x="430" y="855" width="128" height="25" rx="12.5" fill="#C7F0D6" />
                        <text x="494" y="871.5" text-anchor="middle" class="b4u-hf-m-pill" fill="#166534">CHAT &amp; CLOSE</text>
                      </g>
                    </g>

                    <!-- ========================================================
                         MOBILE CARD 7 (BOTTOM CENTER): 5 IN 1 SOLUTION
                         ======================================================== -->
                    <g class="b4u-hf-node" data-hf-node="suite" data-hf-theme="slate" tabindex="0" role="button" aria-label="5 in 1 Solution: All connected in one unified ecosystem"
                       data-hf-badge="COMPLETE ECOSYSTEM" data-hf-metric="All 5 Connected" data-hf-title="5-in-1 Connected Ecosystem"
                       data-hf-detail="Start with one solution or combine all five — Website4U, SEO4U, SMO4U, Marketing4U and WhatsApp4U planned together under one roof."
                       data-hf-tags="Start With One|Grow With Five|One Digital Partner"
                       data-hf-link="#pillars-title" data-hf-cta="See All 5 Solutions">
                      <g class="b4u-hf-card-lift">
                        <rect class="b4u-hf-card-surface" x="210" y="766" width="180" height="252" rx="20" fill="#FFFFFF" stroke="#E2E8F5" stroke-width="1.3" filter="url(#hfM_cardShadow)" />
                        <!-- Isometric 3D 5-Node Tile -->
                        <g transform="translate(300, 838) rotate(-12)" filter="url(#hfM_pillShadow)">
                          <rect x="-52" y="-44" width="104" height="88" rx="14" fill="#F8FAFF" stroke="#DCE6F7" stroke-width="1.4" />
                          <line x1="-29" y1="-24" x2="0" y2="0" stroke="#93C5FD" stroke-width="2" />
                          <line x1="29" y1="-24" x2="0" y2="0" stroke="#93C5FD" stroke-width="2" />
                          <line x1="-29" y1="24" x2="0" y2="0" stroke="#93C5FD" stroke-width="2" />
                          <line x1="29" y1="24" x2="0" y2="0" stroke="#93C5FD" stroke-width="2" />
                          <rect x="-39" y="-34" width="20" height="20" rx="5.5" fill="#3B82F6" />
                          <circle cx="-29" cy="-24" r="4" fill="#DBEAFE" />
                          <rect x="19" y="-34" width="20" height="20" rx="5.5" fill="#60A5FA" />
                          <circle cx="29" cy="-24" r="4" fill="#EFF6FF" />
                          <rect x="-39" y="14" width="20" height="20" rx="5.5" fill="#6366F1" />
                          <circle cx="-29" cy="24" r="4" fill="#E0E7FF" />
                          <rect x="19" y="14" width="20" height="20" rx="5.5" fill="#4F46E5" />
                          <circle cx="29" cy="24" r="4" fill="#E0E7FF" />
                          <rect x="-14" y="-14" width="28" height="28" rx="8" fill="#2563EB" stroke="#FFFFFF" stroke-width="1.8" />
                          <rect x="-6" y="-6" width="12" height="12" rx="3" stroke="#FFFFFF" stroke-width="1.6" />
                        </g>
                        <text x="300" y="922" text-anchor="middle" class="b4u-hf-m-title b4u-hf-m-title--sm">5 IN 1 SOLUTION</text>
                        <text x="300" y="945" text-anchor="middle" class="b4u-hf-m-sub">all connected in one</text>
                        <text x="300" y="964" text-anchor="middle" class="b4u-hf-m-sub">unified ecosystem</text>
                        <rect x="219" y="980" width="162" height="25" rx="12.5" fill="#E2ECFA" />
                        <text x="300" y="996.5" text-anchor="middle" class="b4u-hf-m-pill b4u-hf-m-pill--sm" fill="#2A4674">COMPLETE ECOSYSTEM</text>
                      </g>
                    </g>
                  </svg>

                  <!-- Mobile Tap-to-Inspect Interactive Detail Dock -->
                  <div class="b4u-hf-mobile-dock" id="heroFlowMobileDock" data-theme="indigo" role="region" aria-live="polite" aria-label="Selected solution details">
                    <div class="b4u-hf-tip-top">
                      <span class="b4u-hf-tip-badge" data-hf-out-badge>THE TARGET CORE</span>
                      <span class="b4u-hf-tip-metric" data-hf-out-metric>Tap any card to explore</span>
                    </div>
                    <strong class="b4u-hf-tip-title" data-hf-out-title>Your Business at the Centre</strong>
                    <p class="b4u-hf-tip-copy" data-hf-out-copy>Start with any single solution your business needs today — Website4U, SEO4U, SMO4U, Marketing4U or WhatsApp4U — and connect the others whenever you grow.</p>
                    <div class="b4u-hf-tip-tags" data-hf-out-tags>
                      <span>Start With Any One</span>
                      <span>Add Others When Needed</span>
                      <span>Unified 5-in-1 Ecosystem</span>
                    </div>
                    <a class="b4u-hf-tip-link" data-hf-out-link href="#contact">
                      <span data-hf-out-cta>Book Free Consultation</span>
                      <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg>
                    </a>
                  </div>
                </div>

                <!-- Desktop Hover & Focus Interactive Detail Popover -->
                <div class="diagram-tip b4u-hf-tip" id="diagramTip" data-theme="blue" role="status" aria-live="polite" aria-hidden="true">
                  <div class="b4u-hf-tip-top">
                    <span class="diagram-tip-kicker b4u-hf-tip-badge" data-hf-out-badge>FOUNDATION</span>
                    <span class="b4u-hf-tip-metric" data-hf-out-metric>+100% active</span>
                  </div>
                  <strong class="diagram-tip-title b4u-hf-tip-title" data-hf-out-title>Website4U</strong>
                  <span class="diagram-tip-copy b4u-hf-tip-copy" data-hf-out-copy></span>
                  <div class="b4u-hf-tip-tags" data-hf-out-tags></div>
                  <a class="diagram-tip-link b4u-hf-tip-link" data-hf-out-link href="#">
                    <span data-hf-out-cta>Explore</span>
                    <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg>
                  </a>
                </div>

              </div>
            </div>
          </div>
        </div>
      </section>

<!-- ==========================================================================
     SECTION 02: The Build4U Technology Pillars — 5 Connected Pillar Cards (.tech-pillars)
     ========================================================================== -->
<section class="tech-pillars" aria-labelledby="pillars-title">
    <div class="container">
      <div class="section-head section-head--center reveal"><span class="eyebrow eyebrow--center">The five-solution ecosystem</span><h2 class="section-title" id="pillars-title">One ecosystem. <span class="text-gradient">Five ways to grow.</span></h2><p class="section-copy">Start with one solution or combine them as you grow — designed and supported by <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'about' ) ); ?>">the Build4U team</a> so every channel works cleanly with the others.</p></div>
      <div class="tech-pillar-grid">
        <article class="tech-pillar reveal"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-web"/></svg></span><span class="tech-pillar-number">01</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>Website4U</h3><span class="tech-pillar-badge">Website development</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 116 74" fill="none"><defs><linearGradient id="tpWebCta" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#2477FF"/><stop offset="1" stop-color="#00C6FF"/></linearGradient></defs><rect x="4" y="5" width="108" height="64" rx="11" fill="#F8FBFF" stroke="#DCE8F8" stroke-width="1.6"/><path d="M15 5h86a11 11 0 0 1 11 11v4H4v-4A11 11 0 0 1 15 5Z" fill="#EAF3FF"/><circle cx="13" cy="12.5" r="2.2" fill="#FF7B8B"/><circle cx="20" cy="12.5" r="2.2" fill="#FFD166"/><circle cx="27" cy="12.5" r="2.2" fill="#3DDC97"/><rect x="36" y="10" width="44" height="5" rx="2.5" fill="#D5E6FA"/><rect x="13" y="27" width="38" height="6" rx="3" fill="#1849A9"/><rect x="13" y="36" width="29" height="4.5" rx="2.25" fill="#90B4E8"/><rect x="13" y="43.5" width="34" height="4.5" rx="2.25" fill="#C4D9F5"/><rect x="13" y="53" width="30" height="9" rx="4.5" fill="url(#tpWebCta)"/><circle cx="84" cy="44" r="16.5" stroke="#E2EEFC" stroke-width="4.2"/><circle cx="84" cy="44" r="16.5" stroke="url(#tpWebCta)" stroke-width="4.2" stroke-linecap="round" stroke-dasharray="96 110" transform="rotate(-90 84 44)"/><text x="84" y="44" dominant-baseline="central" text-anchor="middle" fill="#0B1F44" font-family="IBM Plex Sans,sans-serif" font-size="11.5" font-weight="700">99</text></svg></span></div><p>Professional websites designed to attract visitors and convert them into enquiries.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: speed, visits, enquiry actions</span></div><div class="tech-pillar-actions"><a class="btn btn-primary btn-sm" href="<?php echo esc_url( build4u_page_url( 'services-website4u' ) ); ?>">Explore<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a><a class="btn btn-secondary btn-sm" href="#contact">Enquire Now</a></div></article>
        <article class="tech-pillar tech-pillar--green reveal"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 720 720" width="18" height="18">
  <defs>
    <style>
      .cls-3 {
        fill: white;
      }
    </style>
  </defs>
  <path class="cls-3" d="M360,0C161.18,0,0,161.18,0,360c0,65.41,17.45,126.75,47.94,179.61L0,720l187.02-44.21c51.34,28.18,110.28,44.21,172.98,44.21,198.82,0,360-161.18,360-360S558.82,0,360,0ZM360,655.52c-60.17,0-116.13-17.98-162.82-48.87l-110.49,28.14,30.99-105.61c-33.53-47.93-53.2-106.26-53.2-169.19,0-163.21,132.31-295.52,295.52-295.52s295.52,132.31,295.52,295.52-132.31,295.52-295.52,295.52Z"></path>
  <path class="cls-3" d="M444.35,407.52l87.1,41.06c4,1.88,6.56,5.94,6.2,10.34-.94,11.46-5.54,34.43-26.13,55.02-58.12,58.12-162.49-7.64-166.74-10.18-25.67-13.79-50.06-32.24-73.19-55.36-23.12-23.12-41.58-47.52-55.37-73.19-2.55-4.24-68.31-108.61-10.18-166.74,20.59-20.59,43.56-25.19,55.02-26.13,4.41-.36,8.46,2.2,10.34,6.2l41.07,87.1c1.94,4.12,1.09,9.02-2.13,12.24l-30.61,30.61c-6.62,6.62-8.56,16.93-4,25.11,11.17,20.03,26.19,39.32,43.59,57.07,17.75,17.4,37.04,32.43,57.07,43.59,8.18,4.56,18.48,2.62,25.11-4l30.61-30.61c3.22-3.22,8.12-4.08,12.24-2.13Z"></path>
</svg></span><span class="tech-pillar-number">02</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>WhatsApp4U</h3><span class="tech-pillar-badge tech-pillar-badge--green">WhatsApp Business API</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 116 74" fill="none"><defs><linearGradient id="tpWaGrad" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#25D366"/><stop offset="1" stop-color="#128C7E"/></linearGradient></defs><rect x="4" y="5" width="108" height="64" rx="11" fill="#F6FCF9" stroke="#D1EEE2" stroke-width="1.6"/><path d="M15 5h86a11 11 0 0 1 11 11v5H4v-5A11 11 0 0 1 15 5Z" fill="url(#tpWaGrad)"/><circle cx="15" cy="13" r="4" fill="#E6FFF5"/><rect x="23" y="10.5" width="36" height="5" rx="2.5" fill="#D5FBEA"/><rect x="86" y="9.5" width="19" height="7" rx="3.5" fill="rgba(255,255,255,.24)"/><rect x="12" y="26" width="56" height="14" rx="6" fill="#E6F1FB"/><rect x="18" y="31" width="38" height="4" rx="2" fill="#6E93BC"/><rect x="38" y="45" width="66" height="16" rx="7" fill="url(#tpWaGrad)"/><rect x="45" y="51" width="36" height="4" rx="2" fill="#E9FFF6"/><path d="m88 53 2.6 2.6 5-5.2m-3.2 5.2 2.6 2.6 5-5.2" stroke="#E9FFF6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div><p>Connect customer enquiries, sales, notifications and support through the WhatsApp Business Platform.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: replies, response, resolution</span></div><div class="tech-pillar-actions"><a class="btn btn-primary btn-sm" href="<?php echo esc_url( build4u_page_url( 'services-whatsapp4u' ) ); ?>">Explore<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a><a class="btn btn-secondary btn-sm" href="#contact">Enquire Now</a></div></article>
        <article class="tech-pillar reveal"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-seo"/></svg></span><span class="tech-pillar-number">03</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>SEO4U</h3><span class="tech-pillar-badge">Search optimisation</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 116 74" fill="none"><defs><linearGradient id="tpSeoBar" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#00C6FF"/><stop offset="1" stop-color="#155EEA"/></linearGradient></defs><rect x="4" y="5" width="108" height="64" rx="11" fill="#F8FBFF" stroke="#DCE8F8" stroke-width="1.6"/><rect x="11" y="11" width="94" height="13" rx="6.5" fill="#EAF3FF"/><circle cx="19" cy="17.5" r="3.2" stroke="#155EEA" stroke-width="1.6"/><path d="m21.5 20 2.3 2.3" stroke="#155EEA" stroke-width="1.6" stroke-linecap="round"/><rect x="28" y="15.5" width="46" height="4" rx="2" fill="#8FB3E5"/><rect x="11" y="29" width="56" height="20" rx="6" fill="#E8F2FF"/><rect x="15" y="33" width="15" height="12" rx="3.5" fill="#155EEA"/><text x="22.5" y="39" dominant-baseline="central" text-anchor="middle" fill="#FFF" font-family="IBM Plex Sans,sans-serif" font-size="8.5" font-weight="700">#1</text><rect x="34" y="34.5" width="27" height="4" rx="2" fill="#1849A9"/><rect x="34" y="41" width="20" height="3.5" rx="1.75" fill="#7EA5DC"/><rect x="11" y="53" width="56" height="9" rx="4.5" fill="#EEF4FC"/><rect x="74" y="49" width="6.5" height="13" rx="2.5" fill="#C2D9F8"/><rect x="83" y="42" width="6.5" height="20" rx="2.5" fill="#8AB8F4"/><rect x="92" y="34" width="6.5" height="28" rx="2.5" fill="url(#tpSeoBar)"/><rect x="101" y="27" width="6.5" height="35" rx="2.5" fill="url(#tpSeoBar)"/></svg></span></div><p>Build sustainable organic visibility and attract qualified search traffic.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: visibility, clicks, enquiries</span></div><div class="tech-pillar-actions"><a class="btn btn-primary btn-sm" href="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>">Explore<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a><a class="btn btn-secondary btn-sm" href="#contact">Enquire Now</a></div></article>
        <article class="tech-pillar reveal"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-social"/></svg></span><span class="tech-pillar-number">04</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>SMO4U</h3><span class="tech-pillar-badge">Social media optimisation</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 116 74" fill="none"><defs><linearGradient id="tpSmoArt" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#2477FF"/><stop offset=".55" stop-color="#00B4FF"/><stop offset="1" stop-color="#5CE1E6"/></linearGradient></defs><rect x="4" y="5" width="108" height="64" rx="11" fill="#F8FBFF" stroke="#DCE8F8" stroke-width="1.6"/><rect x="11" y="12" width="52" height="50" rx="8" fill="#FFF" stroke="#E3ECF9" stroke-width="1.3"/><rect x="15" y="16" width="44" height="27" rx="5.5" fill="url(#tpSmoArt)"/><circle cx="27" cy="27" r="6" fill="rgba(255,255,255,.32)"/><circle cx="45" cy="33" r="4" fill="rgba(255,255,255,.45)"/><rect x="15" y="47" width="32" height="4" rx="2" fill="#3B66A8"/><rect x="15" y="53.5" width="22" height="3.5" rx="1.75" fill="#A9C3E8"/><circle cx="86" cy="32" r="15.5" stroke="#E3EEFC" stroke-width="4"/><circle cx="86" cy="32" r="15.5" stroke="#2477FF" stroke-width="4" stroke-linecap="round" stroke-dasharray="73 100" transform="rotate(-90 86 32)"/><text x="86" y="32" dominant-baseline="central" text-anchor="middle" fill="#0B1F44" font-family="IBM Plex Sans,sans-serif" font-size="9.5" font-weight="700">74%</text><rect x="69" y="52" width="34" height="11" rx="5.5" fill="#EAF3FF"/><path d="M77.8 55.7a1.9 1.9 0 0 0-2.7 0l-.4.4-.4-.4a1.9 1.9 0 0 0-2.7 2.7l3.1 3.1 3.1-3.1a1.9 1.9 0 0 0 0-2.7Z" fill="#2477FF"/><rect x="82" y="55.8" width="15" height="3.6" rx="1.8" fill="#4A79C0"/></svg></span></div><p>Improve your brand presence, content consistency and engagement across social channels.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: reach, engagement, profile visits</span></div><div class="tech-pillar-actions"><a class="btn btn-primary btn-sm" href="<?php echo esc_url( build4u_page_url( 'services-smo4u' ) ); ?>">Explore<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a><a class="btn btn-secondary btn-sm" href="#contact">Enquire Now</a></div></article>
        <article class="tech-pillar tech-pillar--violet reveal"><div class="tech-pillar-top"><span class="tech-pillar-icon"><svg aria-hidden="true"><use href="#i-email"/></svg></span><span class="tech-pillar-number">05</span></div><div class="tech-pillar-head"><div class="tech-pillar-titles"><h3>Marketing4U</h3><span class="tech-pillar-badge tech-pillar-badge--violet">Email marketing</span></div><span class="tech-pillar-thumb" aria-hidden="true"><svg viewBox="0 0 116 74" fill="none"><defs><linearGradient id="tpMktGrad" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#9B84FF"/><stop offset="1" stop-color="#6D4AFF"/></linearGradient></defs><rect x="4" y="5" width="108" height="64" rx="11" fill="#FAF8FF" stroke="#E5DDFC" stroke-width="1.6"/><rect x="11" y="13" width="32" height="23" rx="6" fill="url(#tpMktGrad)"/><path d="m15 18 12 8.5L39 18" stroke="#FFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><rect x="49" y="14" width="55" height="8" rx="4" fill="#E9E3FF"/><rect x="49" y="14" width="55" height="8" rx="4" fill="url(#tpMktGrad)"/><rect x="49" y="26" width="55" height="8" rx="4" fill="#ECE7FE"/><rect x="49" y="26" width="40" height="8" rx="4" fill="#8C75FF"/><rect x="49" y="38" width="55" height="8" rx="4" fill="#E7F6F0"/><rect x="49" y="38" width="28" height="8" rx="4" fill="#18B98A"/><rect x="11" y="51" width="93" height="11" rx="5.5" fill="#F1ECFF"/><circle cx="19" cy="56.5" r="3" fill="#6D4AFF"/><rect x="26" y="54.8" width="44" height="3.5" rx="1.75" fill="#7E69D6"/><text x="93" y="56.5" dominant-baseline="central" text-anchor="middle" fill="#12966E" font-family="IBM Plex Sans,sans-serif" font-size="8.2" font-weight="700">+62%</text></svg></span></div><p>Use targeted and automated email communication to engage prospects and existing customers.</p><div class="tech-pillar-foot"><span class="tech-pillar-signal"><svg aria-hidden="true"><use href="#i-bolt"/></svg>Signals: opens, clicks, conversions</span></div><div class="tech-pillar-actions"><a class="btn btn-primary btn-sm" href="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>">Explore<svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a><a class="btn btn-secondary btn-sm" href="#contact">Enquire Now</a></div></article>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 03: Five Connected Services Stack Deck (.stack-section)
     ========================================================================== -->
<section class="stack-section" aria-label="Our five services"><div class="stack-deck">

<!-- ==========================================================================
     SECTION 03A: Service 01 — Website4U (#website4u)
     ========================================================================== -->
<section class="service-section" id="website4u" aria-labelledby="website4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <!--<div class="service-index">Service 01 / Digital foundation</div>-->
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-web"/></svg></span><h2 id="website4u-title">Website4U</h2></div>
        <span class="service-tagline">Websites built for business growth.</span>
        <p class="service-description">Professional websites designed to attract visitors and convert them into enquiries — fast, mobile-first, and easy for the right customers to contact you through.</p>
        <h3 class="capability-title">What&#8217;s included</h3>
        <ul class="capability-list"><li><svg aria-hidden="true"><use href="#i-check"/></svg>Business websites</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Corporate websites</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Landing pages</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>E-commerce websites</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Website redesign</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Mobile-responsive development</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Performance optimisation</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Website maintenance</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Analytics integration</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Lead-generation forms</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Direct WhatsApp chat button</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Content tailored to your business</li></ul>
        
        <div class="service-benefits"><span class="service-benefits-label">Business benefits</span><ul class="service-benefits-list"><li><svg aria-hidden="true"><use href="#i-check"/></svg>Stronger professional credibility</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Better experience on mobile</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Faster customer enquiries</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Ready to pair with <a class="b4u-inline-link" href="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>">SEO4U</a> when needed</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>More visitors turned into leads</li></ul></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="<?php echo esc_url( build4u_page_url( 'services-website4u' ) ); ?>">Explore Website4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a><a class="btn btn-ghost" href="<?php echo esc_url( build4u_page_url( 'knowledge-hub' ) ); ?>?solution=website4u"><svg aria-hidden="true"><use href="#i-layers"/></svg> Knowledge Hub</a><a class="btn btn-ghost" href="<?php echo esc_url( build4u_page_url( 'faq' ) ); ?>?tab=website4u"><svg aria-hidden="true"><use href="#i-message"/></svg> FAQs</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="b4u-flow" role="group" aria-label="Website development process">
          <span class="b4u-flow-label">Website development process</span>
          <ol class="b4u-flow-rail" style="--fd-cols:7">
            <li style="--i:1"><span class="b4u-flow-node">01</span><span class="b4u-flow-name">Discovery</span></li>
            <li style="--i:2"><span class="b4u-flow-node">02</span><span class="b4u-flow-name">UX</span></li>
            <li style="--i:3"><span class="b4u-flow-node">03</span><span class="b4u-flow-name">Design</span></li>
            <li style="--i:4"><span class="b4u-flow-node">04</span><span class="b4u-flow-name">Development</span></li>
            <li style="--i:5"><span class="b4u-flow-node">05</span><span class="b4u-flow-name">Testing</span></li>
            <li style="--i:6"><span class="b4u-flow-node">06</span><span class="b4u-flow-name">Launch</span></li>
            <li style="--i:7"><span class="b4u-flow-node">07</span><span class="b4u-flow-name">Optimisation</span></li>
          </ol>
        </div>
        <div class="b4u-diag b4u-diag-web" role="img" aria-label="Website4U browser blueprint with a mobile-first layout and a native enquiry form">
          <div class="b4u-dweb-browser">
            <div class="b4u-dweb-chrome">
              <span class="b4u-dweb-dots"><i></i><i></i><i></i></span>
              <span class="b4u-dweb-url"><svg aria-hidden="true"><use href="#i-shield"/></svg>yourbusiness.in</span>
              <span class="b4u-dweb-vitals"><i></i>99 Vitals</span>
            </div>
            <div class="b4u-dweb-stage">
              <div class="b4u-dweb-hero">
                <span class="b4u-dweb-kicker">Mobile-First Web Core</span>
                <strong>Clear value that turns visits into enquiries.</strong>
                <p>Lean custom code · 4G-optimised media · Business-tailored pages</p>
                <div class="b4u-dweb-badges">
                  <span><b>0.8s</b> LCP Speed</span>
                  <span><b>UPI / Card</b> Direct</span>
                </div>
              </div>
              <div class="b4u-dweb-form">
                <span class="b4u-dweb-form-head">Native Lead Form</span>
                <div class="b4u-dweb-field"><small>Name</small><span>Rahul Sharma</span></div>
                <div class="b4u-dweb-field"><small>WhatsApp</small><span>+91 98765 •••••</span></div>
                <div class="b4u-dweb-submit"><svg aria-hidden="true"><use href="#i-check"/></svg>Enquiry Captured</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 03B: Service 02 — WhatsApp4U (#whatsapp4u)
     ========================================================================== -->
<section class="service-section service-section--reverse" id="whatsapp4u" aria-labelledby="whatsapp4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <!--<div class="service-index">Service 02 / Customer conversation</div>-->
        <div class="service-name"><span class="icon-box"><svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 720 720" width="18" height="18">
  <defs>
    <style>
      .cls-1 {
        fill: #0096c7;
      }
    </style>
  </defs>
  <path class="cls-1" d="M360,0C161.18,0,0,161.18,0,360c0,65.41,17.45,126.75,47.94,179.61L0,720l187.02-44.21c51.34,28.18,110.28,44.21,172.98,44.21,198.82,0,360-161.18,360-360S558.82,0,360,0ZM360,655.52c-60.17,0-116.13-17.98-162.82-48.87l-110.49,28.14,30.99-105.61c-33.53-47.93-53.2-106.26-53.2-169.19,0-163.21,132.31-295.52,295.52-295.52s295.52,132.31,295.52,295.52-132.31,295.52-295.52,295.52Z"></path>
  <path class="cls-1" d="M444.35,407.52l87.1,41.06c4,1.88,6.56,5.94,6.2,10.34-.94,11.46-5.54,34.43-26.13,55.02-58.12,58.12-162.49-7.64-166.74-10.18-25.67-13.79-50.06-32.24-73.19-55.36-23.12-23.12-41.58-47.52-55.37-73.19-2.55-4.24-68.31-108.61-10.18-166.74,20.59-20.59,43.56-25.19,55.02-26.13,4.41-.36,8.46,2.2,10.34,6.2l41.07,87.1c1.94,4.12,1.09,9.02-2.13,12.24l-30.61,30.61c-6.62,6.62-8.56,16.93-4,25.11,11.17,20.03,26.19,39.32,43.59,57.07,17.75,17.4,37.04,32.43,57.07,43.59,8.18,4.56,18.48,2.62,25.11-4l30.61-30.61c3.22-3.22,8.12-4.08,12.24-2.13Z"></path>
</svg></span><h2 id="whatsapp4u-title">WhatsApp4U</h2></div>
        <span class="service-tagline">Turn conversations into business.</span>
        <p class="service-description">Connect customer enquiries, sales, notifications and support through the WhatsApp Business Platform.</p>
        <h3 class="capability-title">What&#8217;s included</h3>
        <ul class="capability-list"><li><svg aria-hidden="true"><use href="#i-check"/></svg>Customer enquiry management</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Automated responses</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Lead capture</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Marketing campaigns</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Notifications</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Customer support</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Approved message templates</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Website-to-WhatsApp conversations</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>CRM integration</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Automation</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Analytics</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Multi-user workflows</li></ul>
        <div class="service-benefits"><span class="service-benefits-label">Business benefits</span><ul class="service-benefits-list"><li><svg aria-hidden="true"><use href="#i-check"/></svg>Respond where customers already are</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Fewer missed enquiries</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Timely, template-based updates</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Shared inbox for sales and support</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Conversations linked to your CRM</li></ul></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="<?php echo esc_url( build4u_page_url( 'services-whatsapp4u' ) ); ?>">Explore WhatsApp4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a><a class="btn btn-ghost" href="<?php echo esc_url( build4u_page_url( 'knowledge-hub' ) ); ?>?solution=whatsapp4u"><svg aria-hidden="true"><use href="#i-layers"/></svg> Knowledge Hub</a><a class="btn btn-ghost" href="<?php echo esc_url( build4u_page_url( 'faq' ) ); ?>?tab=whatsapp4u"><svg aria-hidden="true"><use href="#i-message"/></svg> FAQs</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="b4u-diag b4u-diag-wa" role="img" aria-label="WhatsApp4U chat interface with quick-reply buttons, followed by the six example use cases">
          <div class="b4u-dwa-top">
            <span class="b4u-dwa-emblem"><svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 720 720" width="18" height="18">
  <defs>
    <style>
      .cls-2 {
        fill: white;
      }
    </style>
  </defs>
  <path class="cls-2" d="M360,0C161.18,0,0,161.18,0,360c0,65.41,17.45,126.75,47.94,179.61L0,720l187.02-44.21c51.34,28.18,110.28,44.21,172.98,44.21,198.82,0,360-161.18,360-360S558.82,0,360,0ZM360,655.52c-60.17,0-116.13-17.98-162.82-48.87l-110.49,28.14,30.99-105.61c-33.53-47.93-53.2-106.26-53.2-169.19,0-163.21,132.31-295.52,295.52-295.52s295.52,132.31,295.52,295.52-132.31,295.52-295.52,295.52Z"></path>
  <path class="cls-2" d="M444.35,407.52l87.1,41.06c4,1.88,6.56,5.94,6.2,10.34-.94,11.46-5.54,34.43-26.13,55.02-58.12,58.12-162.49-7.64-166.74-10.18-25.67-13.79-50.06-32.24-73.19-55.36-23.12-23.12-41.58-47.52-55.37-73.19-2.55-4.24-68.31-108.61-10.18-166.74,20.59-20.59,43.56-25.19,55.02-26.13,4.41-.36,8.46,2.2,10.34,6.2l41.07,87.1c1.94,4.12,1.09,9.02-2.13,12.24l-30.61,30.61c-6.62,6.62-8.56,16.93-4,25.11,11.17,20.03,26.19,39.32,43.59,57.07,17.75,17.4,37.04,32.43,57.07,43.59,8.18,4.56,18.48,2.62,25.11-4l30.61-30.61c3.22-3.22,8.12-4.08,12.24-2.13Z"></path>
</svg></span>
            <div class="b4u-dwa-profile">
              <strong>Build4U Conversations <i>✓</i></strong>
              <small>Official WhatsApp Business API · Online</small>
            </div>
            <span class="b4u-dwa-sla">&lt; 2m reply</span>
          </div>
          <div class="b4u-dwa-canvas">
            <div class="b4u-dwa-bubble b4u-dwa-bubble--in">
              <p>Hi! We want to move our customer enquiries onto one official WhatsApp shared inbox for our team.</p>
              <time>10:24 AM</time>
            </div>
            <div class="b4u-dwa-bubble b4u-dwa-bubble--out">
              <p>Hello! Your enquiry is logged. Pick an option below and we’ll connect your assigned specialist:</p>
              <time>10:24 AM ✓✓</time>
            </div>
            <div class="b4u-dwa-replies">
              <span>Book Discovery Call</span>
              <span>Get Custom Quote</span>
              <span>Talk to Sales</span>
            </div>
          </div>
          <div class="b4u-dwa-usecases">
            <span class="b4u-dwa-usecases-label">Example use cases</span>
            <div class="b4u-dwa-usecases-chips"><span>Sales</span><span>Support</span><span>Order updates</span><span>Appointment reminders</span><span>Lead qualification</span><span>Customer engagement</span></div>
          </div>        </div>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 03C: Service 03 — SEO4U (#seo4u)
     ========================================================================== -->
<section class="service-section" id="seo4u" aria-labelledby="seo4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <!--<div class="service-index">Service 03 / Organic discovery</div>-->
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-seo"/></svg></span><h2 id="seo4u-title">SEO4U</h2></div>
        <span class="service-tagline">Get found when customers search.</span>
        <p class="service-description">Build sustainable organic visibility and attract qualified search traffic.</p>
        <h3 class="capability-title">What&#8217;s included</h3>
        <ul class="capability-list"><li><svg aria-hidden="true"><use href="#i-check"/></svg>SEO audit</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Technical SEO</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>On-page optimisation</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Content optimisation</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Keyword research</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Local SEO</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Google Business Profile optimisation</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Competitor analysis</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Website performance</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Search reporting</li></ul>
        <div class="service-benefits"><span class="service-benefits-label">Business benefits</span><ul class="service-benefits-list"><li><svg aria-hidden="true"><use href="#i-check"/></svg>More qualified organic visitors</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Better local visibility</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Content aligned to real searches</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Fewer technical barriers</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Clear monthly reporting</li></ul></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="<?php echo esc_url( build4u_page_url( 'services-seo4u' ) ); ?>">Explore SEO4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a><a class="btn btn-ghost" href="<?php echo esc_url( build4u_page_url( 'knowledge-hub' ) ); ?>?solution=seo4u"><svg aria-hidden="true"><use href="#i-layers"/></svg> Knowledge Hub</a><a class="btn btn-ghost" href="<?php echo esc_url( build4u_page_url( 'faq' ) ); ?>?tab=seo4u"><svg aria-hidden="true"><use href="#i-message"/></svg> FAQs</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="b4u-flow" role="group" aria-label="SEO process">
          <span class="b4u-flow-label">SEO process</span>
          <ol class="b4u-flow-rail" style="--fd-cols:7">
            <li style="--i:1"><span class="b4u-flow-node">01</span><span class="b4u-flow-name">Audit</span></li>
            <li style="--i:2"><span class="b4u-flow-node">02</span><span class="b4u-flow-name">Opportunity Analysis</span></li>
            <li style="--i:3"><span class="b4u-flow-node">03</span><span class="b4u-flow-name">Strategy</span></li>
            <li style="--i:4"><span class="b4u-flow-node">04</span><span class="b4u-flow-name">Implementation</span></li>
            <li style="--i:5"><span class="b4u-flow-node">05</span><span class="b4u-flow-name">Content</span></li>
            <li style="--i:6"><span class="b4u-flow-node">06</span><span class="b4u-flow-name">Measurement</span></li>
            <li style="--i:7"><span class="b4u-flow-node">07</span><span class="b4u-flow-name">Improvement</span></li>
          </ol>
        </div>
        <div class="b4u-diag b4u-diag-seo" role="img" aria-label="SEO4U search ranking board with a featured result, technical health scorecard and organic traffic curve">
          <div class="b4u-dseo-search">
            <svg aria-hidden="true"><use href="#i-search"/></svg>
            <span>industrial &amp; business solutions india</span>
            <em>Buyer Intent</em>
          </div>
          <div class="b4u-dseo-serp">
            <div class="b4u-dseo-row b4u-dseo-row--featured">
              <span class="b4u-dseo-rank">1</span>
              <div class="b4u-dseo-copy">
                <span class="b4u-dseo-cite">yourbusiness.in › services <i>JSON-LD ✓</i></span>
                <strong>Your Business — Official Solutions &amp; Direct Enquiry</strong>
                <div class="b4u-dseo-sitelinks"><span>Capabilities</span><span>Case Studies</span><span>Request Quote</span></div>
              </div>
            </div>
          </div>
          <div class="b4u-dseo-analytics">
            <div class="b4u-dseo-health">
              <span class="b4u-dseo-sub">Technical Foundation</span>
              <ul>
                <li><svg aria-hidden="true"><use href="#i-check"/></svg>98/100 Crawl &amp; Vitals</li>
                <li><svg aria-hidden="true"><use href="#i-check"/></svg>Clean H1–H3 &amp; Schema</li>
                <li><svg aria-hidden="true"><use href="#i-check"/></svg>Local &amp; AI Search Ready</li>
              </ul>
            </div>
            <div class="b4u-dseo-trend">
              <div class="b4u-dseo-trend-head"><span>Organic Clicks</span><strong>Compounding</strong></div>
              <svg viewBox="0 0 180 64" fill="none" aria-hidden="true">
                <defs>
                  <linearGradient id="dseoCurveFill" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#155EEA" stop-opacity=".28"/><stop offset="1" stop-color="#155EEA" stop-opacity="0"/></linearGradient>
                  <linearGradient id="dseoCurveLine" x1="0" y1="0" x2="1" y2="0"><stop stop-color="#155EEA"/><stop offset="1" stop-color="#00B4D8"/></linearGradient>
                </defs>
                <path d="M4 54C28 52 42 45 64 42C88 38 104 28 128 21C146 16 160 9 174 6V62H4Z" fill="url(#dseoCurveFill)"/>
                <path d="M4 54C28 52 42 45 64 42C88 38 104 28 128 21C146 16 160 9 174 6" stroke="url(#dseoCurveLine)" stroke-width="2.8" stroke-linecap="round"/>
                <circle cx="174" cy="6" r="4.2" fill="#00B4D8" stroke="#FFFFFF" stroke-width="1.8"/>
              </svg>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 03D: Service 04 — SMO4U (#smo4u)
     ========================================================================== -->
<section class="service-section service-section--reverse" id="smo4u" aria-labelledby="smo4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
        <!--<div class="service-index">Service 04 / Brand engagement</div>-->
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-social"/></svg></span><h2 id="smo4u-title">SMO4U</h2></div>
        <span class="service-tagline">Strengthen your social presence.</span>
        <p class="service-description">Improve your brand presence, content consistency and engagement across social channels.</p>
        <h3 class="capability-title">What&#8217;s included</h3>
        <ul class="capability-list"><li><svg aria-hidden="true"><use href="#i-check"/></svg>Social profile optimisation</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Social media strategy</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Content planning</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Creative content</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Brand consistency</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Campaign support</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Engagement</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Performance reporting</li></ul>
        <div class="service-benefits"><span class="service-benefits-label">Business benefits</span><ul class="service-benefits-list"><li><svg aria-hidden="true"><use href="#i-check"/></svg>A professional first impression</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Consistent brand voice</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Planned, regular content</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Better engagement with prospects</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Clear view of what works</li></ul></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="<?php echo esc_url( build4u_page_url( 'services-smo4u' ) ); ?>">Explore SMO4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a><a class="btn btn-ghost" href="<?php echo esc_url( build4u_page_url( 'knowledge-hub' ) ); ?>?solution=smo4u"><svg aria-hidden="true"><use href="#i-layers"/></svg> Knowledge Hub</a><a class="btn btn-ghost" href="<?php echo esc_url( build4u_page_url( 'faq' ) ); ?>?tab=smo4u"><svg aria-hidden="true"><use href="#i-message"/></svg> FAQs</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="b4u-diag b4u-diag-smo" role="img" aria-label="SMO4U social brand studio showing an Instagram post preview and the Instagram, LinkedIn, Facebook, X (Twitter) and YouTube channels, with the channel-choice guidance">
          <div class="b4u-dsmo-bento">
            <div class="b4u-dsmo-post">
              <div class="b4u-dsmo-post-head">
                <span class="b4u-dsmo-avatar"><svg aria-hidden="true"><use href="#i-spark"/></svg></span>
                <div><strong>Your Brand Studio</strong><small>Carousel · 1 / 4</small></div>
              </div>
              <div class="b4u-dsmo-canvas">
                <div class="b4u-dsmo-ig-art" aria-hidden="true">
                  <svg viewBox="0 0 212 118" fill="none">
                    <defs>
                      <linearGradient id="dsmoIgGrad" x1="0" y1="1" x2="1" y2="0">
                        <stop offset="0%" stop-color="#F58529"/>
                        <stop offset="48%" stop-color="#DD2A7B"/>
                        <stop offset="100%" stop-color="#8134AF"/>
                      </linearGradient>
                    </defs>
                    <!-- Frosted Instagram Feed Card Frame -->
                    <rect x="4" y="4" width="204" height="108" rx="10" fill="#FFFFFF" fill-opacity=".16"/>
                    <!-- Mini Profile Top Row -->
                    <rect x="13" y="11" width="22" height="22" rx="7" fill="url(#dsmoIgGrad)"/>
                    <rect x="18" y="16" width="12" height="12" rx="3.4" stroke="#FFFFFF" stroke-width="1.5"/>
                    <circle cx="24" cy="22" r="2.7" stroke="#FFFFFF" stroke-width="1.5"/>
                    <circle cx="27.5" cy="18.5" r=".9" fill="#FFFFFF"/>
                    <rect x="41" y="15" width="66" height="5" rx="2.5" fill="#FFFFFF" fill-opacity=".92"/>
                    <rect x="41" y="24" width="42" height="3.8" rx="1.9" fill="#BAE6FD" fill-opacity=".85"/>
                    <rect x="166" y="14" width="32" height="15" rx="7.5" fill="#FFFFFF" fill-opacity=".2"/>
                    <circle cx="176" cy="21.5" r="2" fill="#FFFFFF"/>
                    <circle cx="182" cy="21.5" r="2" fill="#FFFFFF" fill-opacity=".5"/>
                    <circle cx="188" cy="21.5" r="2" fill="#FFFFFF" fill-opacity=".5"/>
                    <!-- Visual Post Artwork Stage -->
                    <rect x="13" y="39" width="132" height="56" rx="8" fill="#0B2259" fill-opacity=".38"/>
                    <circle cx="122" cy="54" r="9" fill="#38BDF8" fill-opacity=".38"/>
                    <path d="M22 86 L50 58 L72 76 L96 54 L136 86 Z" fill="#FFFFFF" fill-opacity=".26"/>
                    <rect x="23" y="48" width="52" height="6" rx="3" fill="#7DD3FC"/>
                    <rect x="23" y="58" width="36" height="4" rx="2" fill="#FFFFFF" fill-opacity=".65"/>
                    <!-- Floating Like & Engagement Badges -->
                    <rect x="153" y="41" width="45" height="25" rx="8" fill="#FFFFFF" fill-opacity=".95"/>
                    <path d="M167.4 50.8a2.7 2.7 0 0 0-3.8 0l-.5.5-.5-.5a2.7 2.7 0 0 0-3.8 3.8l4.3 4.2 4.3-4.2a2.7 2.7 0 0 0 0-3.8Z" fill="#E1306C"/>
                    <rect x="172" y="51.5" width="19" height="4.5" rx="2.2" fill="#1E3A8A"/>
                    <rect x="153" y="71" width="45" height="24" rx="8" fill="#FFFFFF" fill-opacity=".22"/>
                    <path d="M165 77h10v12l-5-3.4-5 3.4V77Z" fill="#FFFFFF" fill-opacity=".92"/>
                    <rect x="180" y="81" width="11" height="4" rx="2" fill="#BAE6FD"/>
                    <!-- Carousel Pagination Dots -->
                    <circle cx="96" cy="103" r="2.3" fill="#FFFFFF"/>
                    <circle cx="104" cy="103" r="1.9" fill="#FFFFFF" fill-opacity=".45"/>
                    <circle cx="111" cy="103" r="1.9" fill="#FFFFFF" fill-opacity=".45"/>
                    <circle cx="118" cy="103" r="1.9" fill="#FFFFFF" fill-opacity=".45"/>
                  </svg>
                </div>
                <div class="b4u-dsmo-canvas-copy">
                  <span>Brand Pillar · Proof</span>
                  <strong>Consistent story across every channel.</strong>
                </div>
              </div>
              <div class="b4u-dsmo-engage">
                <span><svg aria-hidden="true"><use href="#i-heart"/></svg>1.4k</span>
                <span><svg aria-hidden="true"><use href="#i-message"/></svg>184</span>
                <span><svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg>316 Visits</span>
              </div>
            </div>
            <div class="b4u-dsmo-channels">
              <div class="b4u-dsmo-ch">
                <i class="b4u-dico b4u-dico--ig"><svg aria-hidden="true"><use href="#i-instagram"/></svg></i>
                <div><b>Instagram</b><small>Reels &amp; Carousels</small></div>
                <em>Active</em>
              </div>
              <div class="b4u-dsmo-ch">
                <i class="b4u-dico b4u-dico--in"><svg aria-hidden="true"><use href="#i-linkedin"/></svg></i>
                <div><b>LinkedIn</b><small>B2B Authority</small></div>
                <em>Scheduled</em>
              </div>
              <div class="b4u-dsmo-ch">
                <i class="b4u-dico b4u-dico--fb"><svg aria-hidden="true"><use href="#i-facebook"/></svg></i>
                <div><b>Facebook</b><small>Community Reach</small></div>
                <em>Active</em>
              </div>
              <div class="b4u-dsmo-ch">
                <i class="b4u-dico b4u-dico--x"><svg aria-hidden="true"><use href="#i-x"/></svg></i>
                <div><b>X (Twitter)</b><small>Updates &amp; Threads</small></div>
                <em>Active</em>
              </div>
              <div class="b4u-dsmo-ch">
                <i class="b4u-dico b4u-dico--yt"><svg aria-hidden="true"><use href="#i-play"/></svg></i>
                <div><b>YouTube</b><small>Long-form &amp; Demos</small></div>
                <em class="is-planned">Planned</em>
              </div>
            </div>
          </div>
          <div class="b4u-dsmo-note">
            <strong>Channel choice</strong>
            <p>We recommend platforms based on where your customers spend time. Not every business needs every channel.</p>
          </div>        </div>
      </div>
    </div>
  </section>

<!-- ==========================================================================
     SECTION 03E: Service 05 — Marketing4U (#marketing4u)
     ========================================================================== -->
<section class="service-section" id="marketing4u" aria-labelledby="marketing4u-title">
    <div class="container service-layout" data-sticky-pair>
      <div class="service-content reveal">
       <!-- <div class="service-index">Service 05 / Lead nurture</div>-->
        <div class="service-name"><span class="icon-box"><svg aria-hidden="true"><use href="#i-email"/></svg></span><h2 id="marketing4u-title">Marketing4U</h2></div>
        <span class="service-tagline">Nurture leads into customers.</span>
        <p class="service-description">Use targeted and automated email communication to engage prospects and existing customers.</p>
        <h3 class="capability-title">What&#8217;s included</h3>
        <ul class="capability-list"><li><svg aria-hidden="true"><use href="#i-check"/></svg>Email campaign strategy</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Newsletter campaigns</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Lead nurturing</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Customer retention campaigns</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Email automation</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Audience segmentation</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Campaign templates</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Personalisation</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Performance reporting</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Integration with website lead forms</li></ul>
        <div class="service-benefits"><span class="service-benefits-label">Business benefits</span><ul class="service-benefits-list"><li><svg aria-hidden="true"><use href="#i-check"/></svg>Leads followed up automatically</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Messages matched to each segment</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>More repeat business</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Consistent brand communication</li><li><svg aria-hidden="true"><use href="#i-check"/></svg>Measurable campaign results</li></ul></div>
        <div class="service-actions"><a class="btn btn-primary" href="#contact">Book Free Consultation <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a><a class="btn btn-secondary" href="<?php echo esc_url( build4u_page_url( 'services-marketing4u' ) ); ?>">Explore Marketing4U <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a><a class="btn btn-ghost" href="<?php echo esc_url( build4u_page_url( 'knowledge-hub' ) ); ?>?solution=marketing4u"><svg aria-hidden="true"><use href="#i-layers"/></svg> Knowledge Hub</a><a class="btn btn-ghost" href="<?php echo esc_url( build4u_page_url( 'faq' ) ); ?>?tab=marketing4u"><svg aria-hidden="true"><use href="#i-message"/></svg> FAQs</a></div>
      </div>
      <div class="service-visual reveal" style="--delay:100ms">
        <div class="b4u-flow b4u-flow--violet" role="group" aria-label="Customer journey">
          <span class="b4u-flow-label">Customer journey</span>
          <ol class="b4u-flow-rail" style="--fd-cols:6">
            <li style="--i:1"><span class="b4u-flow-node">01</span><span class="b4u-flow-name">Visitor</span></li>
            <li style="--i:2"><span class="b4u-flow-node">02</span><span class="b4u-flow-name">Lead</span></li>
            <li style="--i:3"><span class="b4u-flow-node">03</span><span class="b4u-flow-name">Nurture</span></li>
            <li style="--i:4"><span class="b4u-flow-node">04</span><span class="b4u-flow-name">Opportunity</span></li>
            <li style="--i:5"><span class="b4u-flow-node">05</span><span class="b4u-flow-name">Customer</span></li>
            <li style="--i:6" class="is-goal"><span class="b4u-flow-node">06</span><span class="b4u-flow-name">Repeat Customer</span></li>
          </ol>
        </div>
        <div class="b4u-diag b4u-diag-mkt" role="img" aria-label="Marketing4U automated email drip timeline">
          <div class="b4u-dmkt-trigger">
            <i class="b4u-dico b4u-dico--violet"><svg aria-hidden="true"><use href="#i-users"/></svg></i>
            <div><strong>Trigger: Segmented Lead / Customer</strong><small>100% Consent-Verified · Unsubscribe Safe</small></div>
            <span>Auto-Flow</span>
          </div>
          <div class="b4u-dmkt-timeline">
            <div class="b4u-dmkt-item">
              <span class="b4u-dmkt-node"><svg aria-hidden="true"><use href="#i-email"/></svg></span>
              <div class="b4u-dmkt-card">
                <div class="b4u-dmkt-meta"><b>Day 0 · Instant</b><em>Sent 99.4%</em></div>
                <strong>Welcome &amp; Capability Overview</strong>
              </div>
            </div>
            <div class="b4u-dmkt-item">
              <span class="b4u-dmkt-node"><svg aria-hidden="true"><use href="#i-mail"/></svg></span>
              <div class="b4u-dmkt-card">
                <div class="b4u-dmkt-meta"><b>Day 3 · Case Proof</b><em>Opened 64%</em></div>
                <strong>Industry Case Study Matched to Interest</strong>
              </div>
            </div>
            <div class="b4u-dmkt-item b4u-dmkt-item--goal">
              <span class="b4u-dmkt-node"><svg aria-hidden="true"><use href="#i-user-check"/></svg></span>
              <div class="b4u-dmkt-card">
                <div class="b4u-dmkt-meta"><b>Day 7 · Conversion</b><em>Follow-Up Logged ✓</em></div>
                <strong>Consultation Invite &amp; Deal Activity Logged</strong>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </section>
</div>
</section>

</main>
<?php get_footer(); ?>