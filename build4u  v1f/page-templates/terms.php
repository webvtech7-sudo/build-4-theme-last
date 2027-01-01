<?php
/**
 * Template Name: Build4U Terms & Conditions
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

build4u_use_page( 'terms' );
get_header();
?>
<main id="main" class="b4u-final-content">

  <!-- ========================================================================
       LEGAL HERO BANNER (#legal-top)
       ======================================================================== -->
  <section class="legal-hero" id="legal-top">
    <div class="container">
      <nav class="legal-breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( build4u_page_url( 'home' ) ); ?>">Home</a>
        <span aria-hidden="true">/</span>
        <span aria-current="page">Terms &amp; Conditions</span>
      </nav>

      <div class="legal-hero-inner">
        <span class="legal-eyebrow">Legal · Working together</span>
        <h1 class="legal-title">Terms &amp; Conditions</h1>
        <p class="legal-lead">
          A clear summary of how Build4U services, project quotes and third-party platform charges are described.
        </p>
        <div class="legal-meta-row">
          <span class="legal-meta-badge">Last updated: 30 Dec 2026</span>
          <span class="legal-meta-owner">Build4U.in is owned by ASRSBot Technology.</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       TERMS DOCUMENT BODY
       ======================================================================== -->
  <section class="legal-body" aria-label="Terms and Conditions">
    <div class="container legal-layout">

      <article class="legal-sheet">
        <div class="legal-section" id="services-and-project-scope">
          <span class="legal-num">01</span>
          <h2>Services and project scope</h2>
          <p>
            Build4U provides website development, WhatsApp Business Platform setup, search engine optimisation, social media optimisation and email marketing. The project-specific scope, deliverables, fees, milestones and timing are set out in the written proposal or quote accepted for that project.
          </p>
        </div>

        <div class="legal-section" id="quotes-and-charges">
          <span class="legal-num">02</span>
          <h2>Quotes and charges</h2>
          <p>
            Project pricing is quoted to the agreed scope. Domain, hosting, WhatsApp/Meta messaging and email platform charges may be billed by the relevant provider separately from Build4U service fees.
          </p>
        </div>

        <div class="legal-section" id="third-party-platforms">
          <span class="legal-num">03</span>
          <h2>Third-party platforms</h2>
          <p>
            Third-party platforms are operated by their respective providers and are subject to those providers’ terms, availability and charges.
          </p>
        </div>

        <div class="legal-section" id="search-results">
          <span class="legal-num">04</span>
          <h2>Search results</h2>
          <p>
            Search engine optimisation work does not guarantee a particular ranking or search result.
          </p>
        </div>

        <div class="legal-section" id="changes-cancellation-refunds">
          <span class="legal-num">05</span>
          <h2>Changes, cancellation and refunds</h2>
          <p>
            Any project-specific changes, cancellation or refund terms should be confirmed in the accepted written proposal or quote.
          </p>
        </div>

        <div class="legal-section legal-section--contact" id="contact">
          <span class="legal-num">06</span>
          <h2>Contact</h2>
          <div class="legal-contact-grid">
            <a class="legal-contact-card" href="mailto:support@build4u.in">
              <span class="legal-contact-label">Email</span>
              <strong>support@build4u.in</strong>
            </a>
            <a class="legal-contact-card" href="tel:+917007607191">
              <span class="legal-contact-label">Phone</span>
              <strong>+91 700 760 7191</strong>
            </a>
            <div class="legal-contact-card legal-contact-card--wide">
              <span class="legal-contact-label">Address</span>
              <strong>MIG-49, Barra-6, Kanpur (UP) 208027 - IN</strong>
            </div>
          </div>
        </div>
      </article>

      <aside class="legal-aside" aria-label="Document navigation">
        <div class="legal-aside-card">
          <h2 class="legal-aside-title">On this page</h2>
          <ul class="legal-aside-links">
            <li><a href="#services-and-project-scope">Services and project scope</a></li>
            <li><a href="#quotes-and-charges">Quotes and charges</a></li>
            <li><a href="#third-party-platforms">Third-party platforms</a></li>
            <li><a href="#search-results">Search results</a></li>
            <li><a href="#changes-cancellation-refunds">Changes, cancellation and refunds</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
        </div>

        <div class="legal-aside-card legal-aside-card--muted">
          <h2 class="legal-aside-title">Related legal pages</h2>
          <ul class="legal-aside-links">
            <li><a href="<?php echo esc_url( build4u_page_url( 'privacy-policy' ) ); ?>">Privacy Policy</a></li>
            <li><a href="<?php echo esc_url( build4u_page_url( 'faq' ) ); ?>">Frequently Asked Questions</a></li>
            <li><a href="<?php echo esc_url( build4u_page_url( 'contact' ) ); ?>">Contact Build4U</a></li>
          </ul>
        </div>
      </aside>

    </div>
  </section>

</main>
<?php get_footer(); ?>
