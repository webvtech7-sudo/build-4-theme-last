<?php
/**
 * Template Name: Build4U Contact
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
build4u_use_page( 'contact' );
get_header();
?>
<main id="main" class="b4u-final-content">
<svg class="svg-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><defs><symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M7 7h10v10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/></symbol>
  <symbol id="i-web" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-seo" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5M8 12l2-3 2 2 3-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-social" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-email" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-chart" viewBox="0 0 24 24"><path d="M4 4v16h16M8 15l3-4 3 2 5-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
  <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h.5a5.5 5.5 0 0 1 5.5 5.5V20M16 5.2a3.2 3.2 0 0 1 0 6.1M17 13a5.5 5.5 0 0 1 3.5 5.1V20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.7 3.8 9S14.5 18.4 12 21c-2.5-2.6-3.8-5.7-3.8-9S9.5 5.6 12 3Z" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="m12 3 8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m8.5 12 2.3 2.3 4.7-4.7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-code" viewBox="0 0 24 24"><path d="m8 7-5 5 5 5M16 7l5 5-5 5M14 4l-4 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-bolt" viewBox="0 0 24 24"><path d="m13 2-9 12h7l-1 8 10-13h-7l1-7Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="1.5" fill="currentColor"/></symbol>
  <symbol id="i-layers" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><path d="M7.2 3.5 4.8 5c-1.2.8-1.5 2.4-1 3.7 2.2 6.1 5.4 9.3 11.5 11.5 1.3.5 2.9.2 3.7-1l1.5-2.4c.3-.5.2-1.1-.3-1.4l-3.5-2c-.5-.3-1.1-.2-1.4.2l-1.2 1.5a12.2 12.2 0 0 1-5.4-5.4L9.2 8c.4-.4.5-.9.2-1.4l-2-3.5c-.3-.5-.9-.6-1.4-.3l1.2.7Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
  <symbol id="i-pause" viewBox="0 0 24 24"><path d="M7 5h4v14H7zM14 5h4v14h-4z" fill="currentColor"/></symbol>
  <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></symbol></defs></svg>

<!-- ==========================================================================
     HERO: Contact Build4U — Bento Header + Direct Channels
     ========================================================================== -->
<section class="ctu2-hero" id="contact-channels" aria-labelledby="ctu2-title">
  <div class="container ctu2-hero-shell">
    <div class="ctu2-hero-top">
      <div class="ctu2-hero-main reveal">
        <div class="ctu2-hero-badges">
          <span class="ctu2-eyebrow">Contact Build4U</span>
          <span class="ctu2-status-pill"><i></i>Build4U desk online</span>
        </div>
        <h1 class="ctu2-title" id="ctu2-title">Tell us where your<br><span class="ctu2-gradient">enquiries get lost.</span></h1>
        <p class="ctu2-lead">Share your business details and goals. We review your website, enquiries and search visibility, then tell you what to fix first — including when a smaller first step makes more sense. We answer every enquiry personally.</p>
        <div class="ctu2-actions">
          <a class="btn btn-primary" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Chat on WhatsApp</a>
          <a class="btn btn-outline-light" href="mailto:support@build4u.in"><svg aria-hidden="true"><use href="#i-mail"/></svg>Email us</a>
          <a class="btn btn-outline-light" href="#contact-form">Send an enquiry <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg></a>
        </div>
      </div>

      <aside class="ctu2-hero-wa reveal" style="--delay:80ms" aria-label="WhatsApp fastest reply">
        <div class="ctu2-wa-head">
          <span class="ctu2-wa-kicker"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg>Fastest reply</span>
        </div>
        <div class="ctu2-wa-qr">
          <img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/images/whatsapp-qr.png' ) ); ?>" alt="Scan to chat with Build4U on WhatsApp" width="602" height="602" decoding="async">
        </div>
        <h2>WhatsApp — talk to a real person</h2>
        <p>Message us on WhatsApp and tell us about your business. We reply personally — no bots, no ticket queues.</p>
        <div class="ctu2-wa-rows">
          <a class="ctu2-wa-row" href="https://wa.me/917007607191?text=Hello%20Build4U%20team%2C%20I%27d%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener noreferrer">
            <span>Number</span>
            <strong>+91 70076 07191</strong>
          </a>
          <div class="ctu2-wa-row">
            <span>Best for</span>
            <strong class="is-accent">Quick questions &amp; projects</strong>
          </div>
        </div>
      </aside>
    </div>

    <div class="ctu2-channel-grid reveal" style="--delay:140ms">
      <article class="ctu2-channel-card">
        <div class="ctu2-channel-top">
          <span class="ctu2-channel-kicker"><svg aria-hidden="true"><use href="#i-mail"/></svg>Email</span>
        </div>
        <h3>support@build4u.in</h3>
        <p>Best for longer briefs — attach screenshots, links and documents.</p>
        <a class="ctu2-channel-link" href="mailto:support@build4u.in">Send an email <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>

      <article class="ctu2-channel-card">
        <div class="ctu2-channel-top">
          <span class="ctu2-channel-kicker"><svg aria-hidden="true"><use href="#i-phone"/></svg>Phone</span>
        </div>
        <h3>+91 70076 07191</h3>
        <p>Call us to discuss your website, WhatsApp, search, social or email project.</p>
        <a class="ctu2-channel-link" href="tel:+917007607191">Call now <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
      </article>

      <article class="ctu2-channel-card">
        <div class="ctu2-channel-top">
          <span class="ctu2-channel-kicker"><svg aria-hidden="true"><use href="#i-pin"/></svg>Visit / HQ</span>
          <span class="ctu2-channel-badge">India-wide</span>
        </div>
        <h3>Kanpur, Uttar Pradesh</h3>
        <p>MIG-49, Barra-6, Kanpur — 208027, India. Serving businesses across India.</p>
      </article>
    </div>
  </div>
</section>

<!-- ==========================================================================
     02 · CONTACT FORM
     ========================================================================== -->
<section class="w4u-section ctu2-enquiry-section" id="contact-form" aria-labelledby="form-title">
  <div class="container">
    <header class="ctu2-section-head reveal">
      <span class="eyebrow">02 · Send an enquiry</span>
      <h2 class="section-title" id="form-title">Tell us about your <span class="text-gradient">business.</span></h2>
      <p class="section-copy">Fill this in and it opens in WhatsApp, ready to send — nothing is stored on this site.</p>
    </header>

    <div class="ctu-form-grid">
      <div class="ctu-form-card reveal">
        <h3>Start a project enquiry</h3>
        <p>Fields marked <i style="color:var(--blue-600);font-style:normal">*</i> are required. We reply personally.</p>
        <form class="ctu-form" id="ctu-form" novalidate>
          <div class="ctu-field">
            <label for="ctu-name">Your name <i>*</i></label>
            <input type="text" id="ctu-name" name="name" autocomplete="name" placeholder="e.g. Priya Sharma" required>
          </div>
          <div class="ctu-field">
            <label for="ctu-phone">Phone / WhatsApp <i>*</i></label>
            <input type="tel" id="ctu-phone" name="phone" autocomplete="tel" placeholder="e.g. 98XXX XXXXX" required>
          </div>
          <div class="ctu-field ctu-field--wide">
            <label for="ctu-email">Email</label>
            <input type="email" id="ctu-email" name="email" autocomplete="email" placeholder="you@company.com">
          </div>
          <div class="ctu-field ctu-field--wide">
            <label id="ctu-service-label">I am interested in <i>*</i></label>
            <input type="hidden" id="ctu-service" name="service" value="WhatsApp4U — WhatsApp Business API" required>
            <div class="ctu-service-chips" role="radiogroup" aria-labelledby="ctu-service-label">
              <button class="ctu-chip" type="button" role="radio" aria-checked="false" data-service-value="Website4U — Website Development" data-service-key="website4u">Website4U</button>
              <button class="ctu-chip" type="button" role="radio" aria-checked="false" data-service-value="SEO4U — Search Optimization" data-service-key="seo4u">SEO4U</button>
              <button class="ctu-chip is-selected" type="button" role="radio" aria-checked="true" data-service-value="WhatsApp4U — WhatsApp Business API" data-service-key="whatsapp4u">WhatsApp4U</button>
              <button class="ctu-chip" type="button" role="radio" aria-checked="false" data-service-value="SMO4U — Social Media Optimization" data-service-key="smo4u">SMO4U</button>
              <button class="ctu-chip" type="button" role="radio" aria-checked="false" data-service-value="Marketing4U — Digital Marketing" data-service-key="marketing4u">Marketing4U</button>
              <button class="ctu-chip" type="button" role="radio" aria-checked="false" data-service-value="Full system (all 5 solutions)" data-service-key="full-system">Full system</button>
              <button class="ctu-chip" type="button" role="radio" aria-checked="false" data-service-value="Free digital presence assessment" data-service-key="free-assessment">Free assessment</button>
              <button class="ctu-chip" type="button" role="radio" aria-checked="false" data-service-value="General enquiry" data-service-key="general">General enquiry</button>
            </div>
          </div>
          <div class="ctu-field ctu-field--wide">
            <label for="ctu-message">Your message <i>*</i></label>
            <textarea id="ctu-message" name="message" placeholder="Tell us about your business, current website (if any) and what you want to achieve…" required></textarea>
          </div>
          <div class="ctu-submit">
            <button class="btn btn-primary" type="submit"><use href="#i-whatsapp"/></svg>Send</button>
            <p class="ctu-form-note">Prefer email? <a href="mailto:support@build4u.in">support@build4u.in</a></p>
          </div>
          <p class="ctu-form-success" id="ctu-form-success" role="status">Opening WhatsApp with your enquiry… If it did not open, message us at +91 70076 07191.</p>
        </form>
      </div>

      <div class="ctu-side reveal" style="--delay:100ms">
        <div class="ctu-side-card ctu-side-card--assessment">
          <span class="ctu-side-kicker"><svg aria-hidden="true"><use href="#i-shield"/></svg>Free first step</span>
          <h3>Free digital presence assessment</h3>
          <p>We review your website, enquiries and search visibility, then tell you what to fix first.</p>
          <a class="ctu-side-cta" href="#contact-form" data-pick-service="free-assessment">Book my free assessment <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></a>
        </div>

        <div class="ctu-side-card">
          <h3>What to share with us</h3>
          <ul>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg><span>Your business name and what you do.</span></li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg><span>Your existing website details, if you have one.</span></li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg><span>Your goals — more enquiries, better follow-up, higher rankings.</span></li>
            <li><svg aria-hidden="true"><use href="#i-check"/></svg><span>Any tools you already use.</span></li>
          </ul>
        </div>

        <div class="ctu-side-card">
          <h3>What happens next?</h3>
          <p>We review your enquiry and reply personally with honest next steps — including when a smaller first step makes more sense. Your details stay private and are never shared.</p>
        </div>
      </div>
    </div>
  </div>
</section>

</main>
<script>
(function () {
  var form = document.getElementById('ctu-form');
  var hiddenService = document.getElementById('ctu-service');
  var chips = Array.prototype.slice.call(document.querySelectorAll('.ctu-chip[data-service-value]'));

  function selectServiceChip(keyOrValue) {
    var matched = chips.find(function (chip) {
      return chip.getAttribute('data-service-key') === keyOrValue || chip.getAttribute('data-service-value') === keyOrValue;
    });
    if (!matched) return;
    chips.forEach(function (chip) {
      var on = chip === matched;
      chip.classList.toggle('is-selected', on);
      chip.setAttribute('aria-checked', on ? 'true' : 'false');
    });
    if (hiddenService) hiddenService.value = matched.getAttribute('data-service-value');
  }

  chips.forEach(function (chip) {
    chip.addEventListener('click', function () {
      selectServiceChip(chip.getAttribute('data-service-key'));
    });
  });

  Array.prototype.slice.call(document.querySelectorAll('[data-pick-service]')).forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      selectServiceChip(trigger.getAttribute('data-pick-service'));
      var nameInput = document.getElementById('ctu-name');
      if (nameInput) setTimeout(function () { nameInput.focus(); }, 260);
    });
  });

  var params = new URLSearchParams(window.location.search);
  var paramService = params.get('service');
  var paramGoal = params.get('goal');
  var paramIndustry = params.get('industry');
  if (paramService) selectServiceChip(paramService.toLowerCase());
  else if (paramGoal === 'custom-combination') selectServiceChip('full-system');

  var msgEl = document.getElementById('ctu-message');
  if (msgEl && !msgEl.value) {
    if (paramIndustry) msgEl.value = 'Industry: ' + paramIndustry.replace(/-/g, ' ') + '\n';
    else if (paramGoal) msgEl.value = 'Goal: ' + paramGoal.replace(/-/g, ' ') + '\n';
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var data = new FormData(form);
      var name = (data.get('name') || '').toString().trim();
      var phone = (data.get('phone') || '').toString().trim();
      var email = (data.get('email') || '').toString().trim();
      var service = (data.get('service') || '').toString().trim();
      var message = (data.get('message') || '').toString().trim();
      if (!name || !phone || !service || !message) {
        form.reportValidity();
        return;
      }
      var lines = ['Hello Build4U team,', '', 'Name: ' + name, 'Phone: ' + phone];
      if (email) lines.push('Email: ' + email);
      lines.push('Interested in: ' + service, '', 'Message:', message);
      window.open('https://wa.me/917007607191?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
      var success = document.getElementById('ctu-form-success');
      if (success) success.classList.add('is-visible');
    });
  }
})();
</script>
<?php get_footer(); ?>
