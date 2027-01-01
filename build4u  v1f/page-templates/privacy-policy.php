<?php
/**
 * Template Name: Build4U Privacy Policy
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

build4u_use_page( 'privacy-policy' );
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
        <span aria-current="page">Privacy Policy</span>
      </nav>

      <div class="legal-hero-inner">
        <span class="legal-eyebrow">Legal · Your information</span>
        <h1 class="legal-title">Privacy Policy</h1>
        <p class="legal-lead">
          This page explains what information the Build4U enquiry form asks for and how Build4U says it uses those details.
        </p>
        <div class="legal-meta-row">
          <span class="legal-meta-badge">Last updated: 30 Dec 2026</span>
          <span class="legal-meta-owner">Build4U.in is owned by ASRSBot Technology.</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       PRIVACY POLICY DOCUMENT BODY
       ======================================================================== -->
  <section class="legal-body" aria-label="Privacy Policy">
    <div class="container legal-layout">

      <article class="legal-sheet">
        <div class="legal-section" id="information-you-provide">
          <span class="legal-num">01</span>
          <h2>Information you provide</h2>
          <p>
            If you submit an enquiry, the form may ask for your name, company, work email, phone number, website, service interest, a short description of your requirement and preferred contact method. Please do not include sensitive personal information in the enquiry form.
          </p>
        </div>

        <div class="legal-section" id="how-enquiry-details-are-used">
          <span class="legal-num">02</span>
          <h2>How enquiry details are used</h2>
          <p>
            The form states that the details you submit are used only to respond to your enquiry. Build4U may use your selected contact method to reply about your request.
          </p>
        </div>

        <div class="legal-section" id="your-choices-and-requests">
          <span class="legal-num">03</span>
          <h2>Your choices and requests</h2>
          <p>
            You can choose what information to provide and your preferred contact method. To ask about, correct or request deletion of information you submitted, contact Build4U using the details below.
          </p>
        </div>

        <div class="legal-section legal-section--contact" id="contact-about-privacy">
          <span class="legal-num">04</span>
          <h2>Contact about privacy</h2>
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

          <p class="legal-note">
            This page describes the stated purpose of the enquiry form and does not specify a data-retention period or make additional claims about third-party processing.
          </p>
        </div>
      </article>

      <aside class="legal-aside" aria-label="Document navigation">
        <div class="legal-aside-card">
          <h2 class="legal-aside-title">On this page</h2>
          <ul class="legal-aside-links">
            <li><a href="#information-you-provide">Information you provide</a></li>
            <li><a href="#how-enquiry-details-are-used">How enquiry details are used</a></li>
            <li><a href="#your-choices-and-requests">Your choices and requests</a></li>
            <li><a href="#contact-about-privacy">Contact about privacy</a></li>
          </ul>
        </div>

        <div class="legal-aside-card legal-aside-card--muted">
          <h2 class="legal-aside-title">Related legal pages</h2>
          <ul class="legal-aside-links">
            <li><a href="<?php echo esc_url( build4u_page_url( 'terms' ) ); ?>">Terms &amp; Conditions</a></li>
            <li><a href="<?php echo esc_url( build4u_page_url( 'faq' ) ); ?>">Frequently Asked Questions</a></li>
            <li><a href="<?php echo esc_url( build4u_page_url( 'contact' ) ); ?>">Contact Build4U</a></li>
          </ul>
        </div>
      </aside>

    </div>
  </section>

</main>
<?php get_footer(); ?>
