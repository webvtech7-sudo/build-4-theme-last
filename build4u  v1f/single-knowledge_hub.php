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
 * Single Knowledge Hub Article Template.
 *
 * Features a dedicated editorial hero banner with visual cover, clean reading
 * sheet, auto-generated table of contents, solution bridge CTA, and related guides.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

build4u_use_page( 'knowledge-hub' );
get_header();

if ( ! have_posts() ) {
	get_footer();
	return;
}
the_post();

$kh_icons = array(
	'website4u'   => 'i-web',
	'whatsapp4u'  => 'i-whatsapp',
	'seo4u'       => 'i-seo',
	'smo4u'       => 'i-social',
	'marketing4u' => 'i-email',
);

$kh_solution_notes = array(
	'website4u'   => 'Launch a fast, mobile-first business website with pages and content prepared around your business — standalone or paired with SEO4U when ready.',
	'whatsapp4u'  => 'Turn everyday enquiries into organised conversations with an official WhatsApp Business shared team inbox and instant automated routing.',
	'seo4u'       => 'Build steady search visibility across SEO, GEO, AIO, SXO and AEO on your existing site or alongside Website4U.',
	'smo4u'       => 'Build a consistent, credible social brand presence across Instagram, Facebook, LinkedIn and YouTube.',
	'marketing4u' => 'Capture, nurture and convert qualified leads with focused paid campaigns, landing pages and automated follow-ups.',
);

$kh_post_id      = get_the_ID();
$kh_solutions    = function_exists( 'build4u_kh_solutions' ) ? build4u_kh_solutions() : array();
$kh_topics       = function_exists( 'build4u_kh_topic_labels' ) ? build4u_kh_topic_labels() : array();
$kh_slug         = function_exists( 'build4u_kh_solution' ) ? build4u_kh_solution( $kh_post_id ) : '';
$kh_icon         = isset( $kh_icons[ $kh_slug ] ) ? $kh_icons[ $kh_slug ] : 'i-book';
$kh_name         = ( $kh_slug && isset( $kh_solutions[ $kh_slug ] ) ) ? $kh_solutions[ $kh_slug ] : 'Knowledge Hub';
$kh_topic        = ( $kh_slug && isset( $kh_topics[ $kh_slug ] ) ) ? $kh_topics[ $kh_slug ] : 'Business Guide';
$kh_mins         = function_exists( 'build4u_kh_read_time' ) ? build4u_kh_read_time( $kh_post_id ) : 0;
$kh_archive      = function_exists( 'build4u_kh_archive_url' ) ? build4u_kh_archive_url() : build4u_page_url( 'knowledge-hub' );
$kh_topic_url    = $kh_slug ? add_query_arg( 'q', $kh_topic, $kh_archive ) : $kh_archive;
$kh_service_url  = ( $kh_slug && isset( $kh_solutions[ $kh_slug ] ) ) ? build4u_page_url( $kh_slug ) : build4u_page_url( 'contact' );
$kh_service_note = isset( $kh_solution_notes[ $kh_slug ] )
	? $kh_solution_notes[ $kh_slug ]
	: 'Start with any single Build4U solution your business needs today and connect the others whenever you grow.';
$kh_cover_url    = function_exists( 'build4u_kh_cover_image' ) ? build4u_kh_cover_image( $kh_post_id, $kh_slug, 0 ) : '';
$kh_author_name  = get_the_author();
$kh_author_init  = strtoupper( substr( trim( $kh_author_name ? $kh_author_name : 'B' ), 0, 1 ) );
$kh_published    = get_the_date( 'j M Y' );
$kh_modified     = get_the_modified_date( 'j M Y' );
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
      <symbol id="i-arrow-left" viewBox="0 0 24 24">
        <path d="M19 12H5M11 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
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
      <symbol id="i-link" viewBox="0 0 24 24">
        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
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
      <symbol id="i-spark" viewBox="0 0 24 24">
        <path d="m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2L12 3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
      </symbol>
    </defs>
  </svg>

  <!-- ========================================================================
       SINGLE ARTICLE HERO BANNER (#kh-article)
       ======================================================================== -->
  <section class="kh-post-banner" id="kh-article">
    <div class="container">
      <nav class="kh-breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
        <span class="kh-breadcrumb-sep" aria-hidden="true">/</span>
        <a href="<?php echo esc_url( $kh_archive ); ?>">Knowledge Hub</a>
        <span class="kh-breadcrumb-sep" aria-hidden="true">/</span>
        <span aria-current="page"><?php the_title(); ?></span>
      </nav>

      <div class="kh-banner-grid">
        <div class="kh-banner-copy">
          <a class="kh-post-solution" href="<?php echo esc_url( $kh_topic_url ); ?>">
            <svg aria-hidden="true"><use href="#<?php echo esc_attr( $kh_icon ); ?>"/></svg>
            <?php echo esc_html( $kh_topic ); ?>
          </a>

          <h1 class="kh-post-title reveal"><?php the_title(); ?></h1>

          <?php if ( has_excerpt() ) : ?>
            <p class="kh-post-lede reveal" style="--delay:60ms"><?php echo esc_html( get_the_excerpt() ); ?></p>
          <?php endif; ?>

          <div class="kh-post-meta-bar reveal" style="--delay:120ms">
            <div class="kh-author-pill">
              <span class="kh-author-avatar" aria-hidden="true"><?php echo esc_html( $kh_author_init ); ?></span>
              <div class="kh-author-info">
                <strong><?php echo esc_html( $kh_author_name ? $kh_author_name : 'Build4U Team' ); ?></strong>
                <span>Build4U Editorial</span>
              </div>
            </div>

            <div class="kh-post-meta">
              <span>
                <svg aria-hidden="true"><use href="#i-calendar"/></svg>
                <?php echo esc_html( $kh_published ); ?>
              </span>
              <?php if ( $kh_mins ) : ?>
                <span>
                  <svg aria-hidden="true"><use href="#i-clock"/></svg>
                  <?php echo (int) $kh_mins; ?> min read
                </span>
              <?php endif; ?>
              <button
                type="button"
                class="kh-copy-btn"
                data-kh-copy="<?php echo esc_url( get_permalink() ); ?>"
                aria-label="Copy article link"
              >
                <svg aria-hidden="true"><use href="#i-link"/></svg>
                <span>Copy link</span>
              </button>
            </div>
          </div>
        </div>

        <figure class="kh-banner-visual reveal" style="--delay:140ms">
          <div class="kh-banner-media">
            <?php if ( has_post_thumbnail() ) : ?>
              <?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'decoding' => 'async' ) ); ?>
            <?php elseif ( $kh_cover_url ) : ?>
              <img src="<?php echo esc_url( $kh_cover_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="eager" decoding="async">
            <?php endif; ?>
          </div>
          <figcaption class="kh-banner-caption">
            <span class="kh-banner-caption-tag">
              <svg aria-hidden="true"><use href="#<?php echo esc_attr( $kh_icon ); ?>"/></svg>
              <?php echo esc_html( $kh_topic ); ?>
            </span>
            <span class="kh-banner-caption-meta">
              <?php
              echo $kh_modified && $kh_modified !== $kh_published
                  ? esc_html( 'Updated ' . $kh_modified )
                  : esc_html( 'Build4U Practical Guide' );
              ?>
            </span>
          </figcaption>
        </figure>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       ARTICLE READING BODY & EDITORIAL SIDEBAR
       ======================================================================== -->
  <section class="kh-post-body" aria-label="Article">
    <div class="container kh-post-layout">

      <!-- Main Reading Sheet -->
      <div class="kh-post-sheet">
        <article class="kh-post-content" data-kh-article-body>
          <?php the_content(); ?>
          <?php
          wp_link_pages(
              array(
                  'before' => '<nav class="kh-post-pages" aria-label="Article pages">' . esc_html__( 'Pages:', 'BUILD4U' ),
                  'after'  => '</nav>',
              )
          );
          ?>
        </article>

        <!-- Solution Bridge Callout -->
        <div class="kh-post-bridge">
          <div class="kh-post-bridge-copy">
            <span class="kh-bridge-eyebrow">
              <svg aria-hidden="true"><use href="#<?php echo esc_attr( $kh_icon ); ?>"/></svg>
              <?php echo esc_html( $kh_name ); ?>
            </span>
            <h2 class="kh-bridge-title">Ready to put this guide to work for your business?</h2>
            <p class="kh-bridge-text"><?php echo esc_html( $kh_service_note ); ?></p>
          </div>
          <div class="kh-post-bridge-actions">
            <?php if ( $kh_slug && isset( $kh_solutions[ $kh_slug ] ) ) : ?>
              <a class="btn btn-primary" href="<?php echo esc_url( $kh_service_url ); ?>">
                Explore <?php echo esc_html( $kh_solutions[ $kh_slug ] ); ?>
                <svg aria-hidden="true"><use href="#i-arrow-right"/></svg>
              </a>
            <?php else : ?>
              <a class="btn btn-primary" href="<?php echo esc_url( build4u_page_url( 'contact' ) ); ?>">
                Talk to Build4U
                <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg>
              </a>
            <?php endif; ?>
            <a class="btn btn-outline" href="<?php echo esc_url( $kh_archive ); ?>">
              <svg aria-hidden="true"><use href="#i-arrow-left"/></svg>
              All Knowledge Hub guides
            </a>
          </div>
        </div>
      </div>

      <!-- Sticky Right Sidebar -->
      <aside class="kh-post-aside" aria-label="Article tools and related reading">
        <!-- Auto Table of Contents (shown automatically when article has 2+ H2 headings) -->
        <div class="kh-aside-box kh-toc-box" data-kh-toc hidden>
          <h2 class="kh-aside-title">On this page</h2>
          <nav class="kh-toc-nav" aria-label="Table of contents">
            <ol class="kh-toc-list" data-kh-toc-list></ol>
          </nav>
        </div>

        <!-- Assessment Callout -->
        <div class="kh-aside-box kh-aside-box--dark">
          <span class="kh-aside-kicker">Free Assessment</span>
          <h2 class="kh-aside-title">Get a clear digital roadmap</h2>
          <p class="kh-aside-copy">
            Start with one solution or connect all five as you grow. Tell us your goal and we will reply with a straight, practical plan.
          </p>
          <a class="btn btn-primary btn-block" href="<?php echo esc_url( build4u_page_url( 'contact' ) ); ?>">
            Talk to Build4U
            <svg aria-hidden="true"><use href="#i-arrow-up-right"/></svg>
          </a>
        </div>

        <?php
        $kh_related = new WP_Query(
            array(
                'post_type'           => 'knowledge_hub',
                'posts_per_page'      => 3,
                'post__not_in'        => array( $kh_post_id ),
                'ignore_sticky_posts' => true,
                'tax_query'           => $kh_slug ? array(
                    array(
                        'taxonomy' => 'kh_solution',
                        'field'    => 'slug',
                        'terms'    => $kh_slug,
                    ),
                ) : array(),
            )
        );
        if ( ! $kh_related->have_posts() ) {
            $kh_related = new WP_Query(
                array(
                    'post_type'           => 'knowledge_hub',
                    'posts_per_page'      => 3,
                    'post__not_in'        => array( $kh_post_id ),
                    'ignore_sticky_posts' => true,
                )
            );
        }
        if ( $kh_related->have_posts() ) :
            ?>
            <div class="kh-aside-box kh-aside-box--quiet">
              <h2 class="kh-aside-title">Related guides</h2>
              <ul class="kh-aside-list">
                <?php
                while ( $kh_related->have_posts() ) :
                    $kh_related->the_post();
                    $rel_id   = get_the_ID();
                    $rel_slug = function_exists( 'build4u_kh_solution' ) ? build4u_kh_solution( $rel_id ) : '';
                    $rel_name = ( $rel_slug && isset( $kh_topics[ $rel_slug ] ) ) ? $kh_topics[ $rel_slug ] : 'Guide';
                    $rel_mins = function_exists( 'build4u_kh_read_time' ) ? build4u_kh_read_time( $rel_id ) : 0;
                    ?>
                    <li>
                      <a href="<?php echo esc_url( get_permalink() ); ?>">
                        <span class="kh-aside-link-tag"><?php echo esc_html( $rel_name ); ?></span>
                        <span class="kh-aside-link-title"><?php the_title(); ?></span>
                        <?php if ( $rel_mins ) : ?>
                          <span class="kh-aside-link-meta"><?php echo (int) $rel_mins; ?> min read</span>
                        <?php endif; ?>
                      </a>
                    </li>
                <?php endwhile; ?>
              </ul>
            </div>
        <?php endif; wp_reset_postdata(); ?>
      </aside>

    </div>
  </section>

</main>
<?php get_footer(); ?>
