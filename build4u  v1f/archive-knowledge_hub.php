<?php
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
/**
 * Knowledge Hub Archive Template.
 *
 * Displays all Knowledge Hub guides in a clean uniform grid with user-first
 * search and popular search suggestions so readers quickly find relevant guides.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'knowledge-hub' );
get_header();

$kh_icons = array(
	'website4u'   => 'i-web',
	'whatsapp4u'  => 'i-whatsapp',
	'seo4u'       => 'i-seo',
	'smo4u'       => 'i-social',
	'marketing4u' => 'i-email',
);

$kh_topics      = function_exists( 'build4u_kh_topic_labels' ) ? build4u_kh_topic_labels() : array();
$kh_suggestions = function_exists( 'build4u_kh_popular_searches' ) ? build4u_kh_popular_searches() : array();
$kh_search      = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$kh_archive     = function_exists( 'build4u_kh_archive_url' ) ? build4u_kh_archive_url() : build4u_page_url( 'knowledge-hub' );
$kh_total_count = function_exists( 'build4u_kh_count' ) ? (int) build4u_kh_count() : 0;
?>
<main id="main" class="b4u-final-content">

  <!-- Inline SVG Sprite -->
  <svg class="svg-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
    <defs>
      <symbol id="i-check" viewBox="0 0 24 24">
        <path d="m5 12 4 4L19 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </symbol>
      <symbol id="i-arrow-up-right" viewBox="0 0 24 24">
        <path d="M7 17 17 7M7 7h10v10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
      </symbol>
      <symbol id="i-arrow-right" viewBox="0 0 24 24">
        <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
      </symbol>
      <symbol id="i-book" viewBox="0 0 24 24">
        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H19v16H6.5A2.5 2.5 0 0 0 4 21.5V5.5Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
        <path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H19" fill="none" stroke="currentColor" stroke-width="1.7"/>
      </symbol>
      <symbol id="i-clock" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/>
        <path d="M12 7.5V12l3 1.8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
      </symbol>
      <symbol id="i-calendar" viewBox="0 0 24 24">
        <rect x="3" y="5" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/>
        <path d="M3 10h18M8 3v4M16 3v4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
      </symbol>
      <symbol id="i-search" viewBox="0 0 24 24">
        <circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
        <path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
      </symbol>
      <symbol id="i-close" viewBox="0 0 24 24">
        <path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </symbol>
      <symbol id="i-web" viewBox="0 0 24 24">
        <rect x="3" y="4" width="18" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/>
        <path d="M3 9h18M8 13h5M8 16h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
      </symbol>
      <symbol id="i-whatsapp" viewBox="0 0 24 24">
        <path d="M20.4 11.7a8.4 8.4 0 0 1-12.5 7.3L3 20.5l1.5-4.7a8.4 8.4 0 1 1 15.9-4.1Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
        <path d="M8.2 7.6c.3-.4.7-.3.9.1l.8 1.7c.1.3.1.5-.1.8l-.5.6c.6 1.3 1.6 2.3 2.9 2.9l.6-.6c.2-.2.5-.3.8-.1l1.7.8c.4.2.5.6.2 1-.5.8-1.3 1.2-2.2 1-2.8-.7-5.5-3.3-6.2-6.1-.2-.8.2-1.6 1.1-2.1Z" fill="currentColor"/>
      </symbol>
      <symbol id="i-seo" viewBox="0 0 24 24">
        <circle cx="10.5" cy="10.5" r="6.5" fill="none" stroke="currentColor" stroke-width="1.7"/>
        <path d="m15.5 15.5 5 5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
      </symbol>
      <symbol id="i-social" viewBox="0 0 24 24">
        <circle cx="6" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/>
        <circle cx="18" cy="6" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/>
        <circle cx="18" cy="18" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/>
        <path d="m8.7 10.5 6.6-3M8.7 13.5l6.6 3" fill="none" stroke="currentColor" stroke-width="1.7"/>
      </symbol>
      <symbol id="i-email" viewBox="0 0 24 24">
        <rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/>
        <path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
      </symbol>
    </defs>
  </svg>

  <!-- ========================================================================
       ARCHIVE HERO BANNER (#kh-top)
       ======================================================================== -->
  <section class="kh-hero" id="kh-top">
    <div class="container">
      <div class="kh-hero-grid">
        <div class="kh-hero-content">
          <span class="kh-hero-badge reveal">
            <svg aria-hidden="true"><use href="#i-book"/></svg>
            Knowledge Hub
          </span>
          <h1 class="kh-hero-title reveal" style="--delay:60ms">
            Practical guides, <span class="text-gradient">written by the team that builds them.</span>
          </h1>
          <p class="kh-hero-copy reveal" style="--delay:120ms">
            Plain-language playbooks on business websites, WhatsApp Business, Google search visibility, social media consistency, and email deliverability for SMEs and growing teams.
          </p>
          <div class="kh-hero-actions reveal" style="--delay:180ms">
            <a class="btn btn-primary" href="<?php echo esc_url( build4u_page_url( 'contact' ) ); ?>">
              Request a free assessment
              <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg>
            </a>
            <a class="btn btn-outline-light" href="<?php echo esc_url( build4u_page_url( 'faq' ) ); ?>">
              Read the FAQ
            </a>
          </div>
        </div>

        <div class="kh-hero-metrics reveal" style="--delay:160ms" aria-label="Knowledge Hub highlights">
          <div class="kh-metric-card">
            <span class="kh-metric-val"><?php echo $kh_total_count > 0 ? esc_html( $kh_total_count ) : '50'; ?></span>
            <span class="kh-metric-label">Researched Guides</span>
          </div>
          <div class="kh-metric-card">
            <span class="kh-metric-val">100%</span>
            <span class="kh-metric-label">Jargon-Free Advice</span>
          </div>
          <div class="kh-metric-card kh-metric-card--wide">
            <span class="kh-metric-kicker">Built for real business decisions</span>
            <p class="kh-metric-note">Search any question below or pick a popular topic to jump straight into the guide you need.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       SEARCH, POPULAR SUGGESTIONS & UNIFORM ARTICLE GRID (#kh-articles)
       ======================================================================== -->
  <section class="kh-archive" id="kh-articles" aria-labelledby="kh-archive-title" data-kh-archive>
    <div class="container">
      <div class="kh-archive-bar">
        <div class="kh-archive-heading">
          <span class="eyebrow reveal">Browse Library</span>
          <h2 class="kh-archive-title reveal" id="kh-archive-title" style="--delay:50ms">
            <?php echo '' !== $kh_search ? esc_html( 'Search results for "' . $kh_search . '"' ) : 'Find the guide you need'; ?>
          </h2>
          <p class="kh-archive-sub reveal" style="--delay:100ms">
            Type any topic or choose a popular search below to filter guides immediately.
          </p>
        </div>

        <!-- User-First Search Box -->
        <div class="kh-search-panel">
          <form class="kh-search-form" method="get" action="<?php echo esc_url( $kh_archive ); ?>" role="search" data-kh-search-form>
            <label class="sr-only" for="kh-search-input">Search Knowledge Hub guides</label>
            <span class="kh-search-icon" aria-hidden="true">
              <svg><use href="#i-search"/></svg>
            </span>
            <input
              type="search"
              id="kh-search-input"
              class="kh-search-input"
              name="q"
              value="<?php echo esc_attr( $kh_search ); ?>"
              placeholder="Search guides — e.g. WhatsApp API, SEO timeline, website, email spam..."
              autocomplete="off"
              data-kh-search-input
            >
            <button
              type="button"
              class="kh-search-clear"
              aria-label="Clear search"
              data-kh-search-clear
              <?php echo '' === $kh_search ? 'hidden' : ''; ?>
            >
              <svg aria-hidden="true"><use href="#i-close"/></svg>
            </button>
            <button type="submit" class="btn btn-primary kh-search-submit">Search</button>
          </form>

          <?php if ( ! empty( $kh_suggestions ) ) : ?>
            <!-- Desktop Popular Search Chips -->
            <div class="kh-suggestions kh-suggestions--desktop" role="group" aria-label="Popular searches">
              <span class="kh-suggestions-label">Popular searches:</span>
              <div class="kh-suggestions-list">
                <?php foreach ( $kh_suggestions as $item ) : ?>
                  <button
                    type="button"
                    class="kh-suggest-chip"
                    data-kh-suggest="<?php echo esc_attr( $item['query'] ); ?>"
                    data-kh-suggest-label="<?php echo esc_attr( $item['label'] ); ?>"
                  >
                    <?php echo esc_html( $item['label'] ); ?>
                  </button>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Mobile Popular Search Dropdown -->
            <div class="kh-suggestions-mobile">
              <label class="kh-suggestions-mobile-label" for="kh-popular-select">Popular searches</label>
              <div class="kh-select-wrap">
                <select id="kh-popular-select" class="kh-suggestions-select" data-kh-suggest-select>
                  <option value="" data-label="">Choose a popular topic (All guides)...</option>
                  <?php foreach ( $kh_suggestions as $item ) : ?>
                    <option
                      value="<?php echo esc_attr( $item['query'] ); ?>"
                      data-label="<?php echo esc_attr( $item['label'] ); ?>"
                    >
                      <?php echo esc_html( $item['label'] ); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <span class="kh-select-chevron" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m6 9 6 6 6-6"/>
                  </svg>
                </span>
              </div>
            </div>
          <?php endif; ?>

          <div class="kh-search-status" data-kh-status aria-live="polite">
            <span data-kh-status-text>
              <?php
              $found = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0;
              echo '' !== $kh_search
                  ? esc_html( sprintf( 'Showing %d matching guide%s for "%s"', $found, 1 === $found ? '' : 's', $kh_search ) )
                  : esc_html( sprintf( 'Showing %d guide%s', $found, 1 === $found ? '' : 's' ) );
              ?>
            </span>
            <button
              type="button"
              class="kh-status-reset"
              data-kh-reset
              <?php echo '' === $kh_search ? 'hidden' : ''; ?>
            >
              Show all guides
            </button>
          </div>
        </div>
      </div>

      <?php if ( have_posts() ) : ?>
        <div class="kh-grid" data-kh-grid>
          <?php
          $kh_index = 0;
          while ( have_posts() ) :
              the_post();
              $kh_post_id = get_the_ID();
              $kh_slug    = function_exists( 'build4u_kh_solution' ) ? build4u_kh_solution( $kh_post_id ) : '';
              $kh_icon    = isset( $kh_icons[ $kh_slug ] ) ? $kh_icons[ $kh_slug ] : 'i-book';
              $kh_topic   = ( $kh_slug && isset( $kh_topics[ $kh_slug ] ) ) ? $kh_topics[ $kh_slug ] : 'Business Guide';
              $kh_mins    = function_exists( 'build4u_kh_read_time' ) ? build4u_kh_read_time( $kh_post_id ) : 0;
              $kh_cover   = function_exists( 'build4u_kh_cover_image' ) ? build4u_kh_cover_image( $kh_post_id, $kh_slug, $kh_index ) : '';
              $kh_excerpt = wp_trim_words( get_the_excerpt() ? get_the_excerpt() : wp_strip_all_tags( get_the_content() ), 13 );
              $kh_date    = get_the_date( 'j M Y' );
              $kh_delay   = ( $kh_index * 60 ) % 180;
              $kh_blob    = strtolower(
                  wp_strip_all_tags(
                      get_the_title() . ' ' . $kh_excerpt . ' ' . $kh_topic . ' ' . $kh_slug . ' ' . wp_trim_words( wp_strip_all_tags( get_the_content() ), 60 )
                  )
              );
              ?>
              <article
                class="kh-card reveal"
                style="--delay:<?php echo (int) $kh_delay; ?>ms"
                data-kh-card
                data-kh-search="<?php echo esc_attr( $kh_blob ); ?>"
              >
                <a class="kh-card-cover" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>"></a>
                <div class="kh-card-media">
                  <?php if ( $kh_cover ) : ?>
                    <img src="<?php echo esc_url( $kh_cover ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" decoding="async">
                  <?php endif; ?>
                  <span class="kh-media-pill">
                    <svg aria-hidden="true"><use href="#<?php echo esc_attr( $kh_icon ); ?>"/></svg>
                    <?php echo esc_html( $kh_topic ); ?>
                  </span>
                </div>
                <div class="kh-card-body">
                  <div class="kh-card-meta">
                    <span class="kh-card-date"><svg aria-hidden="true"><use href="#i-calendar"/></svg><?php echo esc_html( $kh_date ); ?></span>
                    <?php if ( $kh_mins ) : ?>
                      <span class="kh-card-time"><svg aria-hidden="true"><use href="#i-clock"/></svg><?php echo (int) $kh_mins; ?> min read</span>
                    <?php endif; ?>
                  </div>
                  <h3 class="kh-card-title"><?php the_title(); ?></h3>
                  <div class="kh-card-foot">
                    <span class="kh-card-more">Read the guide <svg aria-hidden="true"><use href="#i-arrow-right"/></svg></span>
                  </div>
                </div>
              </article>
              <?php
              $kh_index++;
          endwhile;
          ?>
        </div>

        <div class="kh-empty" data-kh-no-results hidden>
          <h3 class="kh-empty-title">No matching guides found</h3>
          <p class="kh-empty-copy">Try a different keyword or click one of the popular searches above to explore related guides.</p>
          <button type="button" class="btn btn-primary kh-empty-reset" data-kh-reset>Show all guides</button>
        </div>

        <?php
        the_posts_pagination(
            array(
                'mid_size'  => 1,
                'prev_text' => 'Previous',
                'next_text' => 'Next',
            )
        );
        ?>
      <?php else : ?>
        <div class="kh-empty">
          <h3 class="kh-empty-title">
            <?php echo '' !== $kh_search ? 'No guides matched your search' : 'No articles published here yet'; ?>
          </h3>
          <p class="kh-empty-copy">
            <?php
            echo '' !== $kh_search
                ? 'Try another keyword or clear your search to browse every guide in the Knowledge Hub.'
                : 'Import the starter guides from Tools &gt; Knowledge Hub, or publish a new article in the WordPress editor.';
            ?>
          </p>
          <?php if ( '' !== $kh_search ) : ?>
            <a class="btn btn-primary kh-empty-reset" href="<?php echo esc_url( $kh_archive ); ?>">Show all guides</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ========================================================================
       ARCHIVE FOOTER CTA (#kh-talk)
       ======================================================================== -->
  <section class="kh-cta" id="kh-talk">
    <div class="container">
      <div class="kh-cta-inner reveal">
        <div class="kh-cta-copy-col">
          <span class="eyebrow eyebrow--light">Next Step</span>
          <h2 class="kh-cta-title">Have a question the Knowledge Hub does not answer?</h2>
          <p class="kh-cta-copy">
            Tell us which single solution or growth goal you are focusing on right now — our team will reply with clear, practical advice tailored to your business.
          </p>
        </div>
        <div class="kh-cta-actions">
          <a class="btn btn-primary" href="<?php echo esc_url( build4u_page_url( 'contact' ) ); ?>">
            Talk to Build4U
            <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg>
          </a>
          <a class="btn btn-outline-light" href="<?php echo esc_url( build4u_page_url( 'faq' ) ); ?>">
            Browse the FAQ
          </a>
        </div>
      </div>
    </div>
  </section>

</main>
<?php get_footer(); ?>
