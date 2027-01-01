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
 * Knowledge Hub: a custom post type for Build4U's guides.
 *
 * The hub is a normal WordPress post type, so every article is 100% editable in
 * the block editor, supports featured images, excerpts, authors, revisions and
 * categories — exactly like posts.
 *
 *  - Archive:  /knowledge-hub/            (archive-knowledge_hub.php)
 *  - Single:   /knowledge-hub/<slug>/     (single-knowledge_hub.php)
 *  - Filter:   ?solution=seo4u            (solution taxonomy filter)
 *
 * Ten starter articles ship in data/knowledge-hub.json and are imported on theme
 * activation. They can also be re-imported from Tools > Knowledge Hub.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/** Seed revision. Bump to purge old starter articles and import the 50-article library. */
const BUILD4U_KH_VERSION = '2';

/** Post type and taxonomy names. */
const BUILD4U_KH_POST_TYPE = 'knowledge_hub';
const BUILD4U_KH_TAXONOMY  = 'kh_solution';

/** Solution terms kept for internal taxonomy & service linking. */
function build4u_kh_solutions() {
	return array(
		'website4u'    => 'Website4U',
		'whatsapp4u'   => 'WhatsApp4U',
		'seo4u'        => 'SEO4U',
		'smo4u'        => 'SMO4U',
		'marketing4u'  => 'Marketing4U',
	);
}

/** Reader-friendly editorial topic labels shown on Knowledge Hub cards & guides. */
function build4u_kh_topic_labels() {
	return array(
		'website4u'   => 'Business Websites',
		'whatsapp4u'  => 'WhatsApp Business',
		'seo4u'       => 'SEO & Search',
		'smo4u'       => 'Social Media',
		'marketing4u' => 'Email & Marketing',
	);
}

/**
 * Curated 20 popular search suggestions shown on the Knowledge Hub archive
 * covering all 5 SEO methods, SME/startup foundations, WhatsApp, social, email & industries.
 *
 * @return array[]
 */
function build4u_kh_popular_searches() {
	return array(
		array( 'label' => 'SEO vs GEO vs AIO vs SXO vs AEO', 'query' => 'geo|aio|sxo|aeo' ),
		array( 'label' => 'Traditional SEO guide',           'query' => 'traditional seo|local seo|how long does seo' ),
		array( 'label' => 'GEO (AI Overviews & ChatGPT)',    'query' => 'generative engine|ai overviews' ),
		array( 'label' => 'AIO (AI entity optimisation)',    'query' => 'ai optimization|entity' ),
		array( 'label' => 'SXO (search experience)',         'query' => 'search experience|sxo' ),
		array( 'label' => 'AEO (answer & voice search)',     'query' => 'answer engine|featured snippet|voice search' ),
		array( 'label' => 'Website4U + SEO4U combo',         'query' => 'website4u + seo4u|website alone does not rank' ),
		array( 'label' => 'Business websites for SMEs',      'query' => 'business website|redesign|7 practical checks' ),
		array( 'label' => 'Startup website & search',        'query' => 'startup landing|startup search|startup onboarding|disconnected agency' ),
		array( 'label' => 'Mobile 4G speed & PDFs',          'query' => '4g network|pdf brochure' ),
		array( 'label' => 'Domain & hosting ownership',      'query' => 'domain, hosting|agency lock-in' ),
		array( 'label' => 'WhatsApp Business API',           'query' => 'whatsapp business api|whatsapp workflows|whatsapp4u' ),
		array( 'label' => 'Shared WhatsApp team inbox',      'query' => 'shared whatsapp|staff-phone|lead routing' ),
		array( 'label' => 'WhatsApp opt-in & templates',     'query' => 'opt-in|consent rules|meta whatsapp template' ),
		array( 'label' => '30-day social media calendar',    'query' => '30-day social|festival banners|profile hygiene' ),
		array( 'label' => 'LinkedIn, Instagram & YouTube',   'query' => 'linkedin authority|instagram reels|youtube shorts' ),
		array( 'label' => 'Fix emails landing in spam',      'query' => 'land in spam|spf, dkim|consent-based email' ),
		array( 'label' => 'Post-quote B2B & retention',      'query' => 'post-quote|audience segmentation|renewal reminders' ),
		array( 'label' => 'Clinics, real estate & D2C',      'query' => 'clinic|real estate|d2c|coaching|manufacturing|dealer' ),
		array( 'label' => '5-in-1 growth roadmap & audit',   'query' => '5-in-1 digital|quarterly digital|agency chaos' ),
	);
}

/**
 * The Knowledge Hub archive URL.
 *
 * A plain home_url() build rather than post_type_archive_link(): the archive lives
 * at a fixed path and this cannot fail on a site where the post type is not
 * registered yet.
 *
 * @return string
 */
function build4u_kh_archive_url() {
	return home_url( '/knowledge-hub/' );
}

/**
 * Published article count, safe to call before the post type exists.
 *
 * @return int
 */
function build4u_kh_count() {
	if ( ! post_type_exists( BUILD4U_KH_POST_TYPE ) ) {
		return 0;
	}
	$counts = wp_count_posts( BUILD4U_KH_POST_TYPE );

	return isset( $counts->publish ) ? (int) $counts->publish : 0;
}

/**
 * Register the post type and taxonomy.
 */
function build4u_kh_register() {
	register_taxonomy(
		BUILD4U_KH_TAXONOMY,
		BUILD4U_KH_POST_TYPE,
		array(
			'labels'       => array(
				'name'          => __( 'Solutions', 'BUILD4U' ),
				'singular_name' => __( 'Solution', 'BUILD4U' ),
				'menu_name'     => __( 'Solutions', 'BUILD4U' ),
			),
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'knowledge-hub/solution' ),
		)
	);

	register_post_type(
		BUILD4U_KH_POST_TYPE,
		array(
			'labels'        => array(
				'name'               => __( 'Knowledge Hub', 'BUILD4U' ),
				'singular_name'      => __( 'Knowledge Hub article', 'BUILD4U' ),
				'menu_name'          => __( 'Knowledge Hub', 'BUILD4U' ),
				'add_new_item'       => __( 'Add new article', 'BUILD4U' ),
				'edit_item'          => __( 'Edit article', 'BUILD4U' ),
				'new_item'           => __( 'New article', 'BUILD4U' ),
				'view_item'          => __( 'View article', 'BUILD4U' ),
				'search_items'       => __( 'Search articles', 'BUILD4U' ),
				'not_found'          => __( 'No articles found', 'BUILD4U' ),
				'not_found_in_trash' => __( 'No articles found in Trash', 'BUILD4U' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'hierarchical'  => false,
			'menu_icon'     => 'dashicons-book-alt',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions', 'page-attributes' ),
			'rewrite'       => array( 'slug' => 'knowledge-hub', 'with_front' => false ),
			'show_in_rest'  => true,
			'taxonomies'    => array( BUILD4U_KH_TAXONOMY ),
		)
	);
}
add_action( 'init', 'build4u_kh_register' );

/**
 * Filter the Knowledge Hub archive by ?q=<search> (user search) or legacy ?solution=<slug>.
 *
 * @param WP_Query $query Query.
 */
function build4u_kh_archive_filter( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( BUILD4U_KH_POST_TYPE ) ) {
		return;
	}

	// Show up to 50 compact cards so instant search & popular suggestions work across the entire library.
	$query->set( 'posts_per_page', 50 );

	if ( ! empty( $_GET['q'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$search = sanitize_text_field( wp_unslash( $_GET['q'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' !== $search ) {
			$query->set( 's', $search );
			$query->set( 'is_feed', false );
		}
	}

	if ( ! empty( $_GET['solution'] ) && taxonomy_exists( BUILD4U_KH_TAXONOMY ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$solution    = sanitize_key( wp_unslash( $_GET['solution'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tax_query   = (array) $query->get( 'tax_query' );
		$tax_query[] = array(
			'taxonomy' => BUILD4U_KH_TAXONOMY,
			'field'    => 'slug',
			'terms'    => $solution,
		);
		$query->set( 'tax_query', $tax_query );
		$query->set( 'is_feed', false );
	}
}
add_action( 'pre_get_posts', 'build4u_kh_archive_filter' );

/**
 * Resolve dynamic internal URL tokens ({{URL:home}}, {{URL:website4u}}, etc.)
 * inside Knowledge Hub articles so internal links always point to live permalinks.
 *
 * @param string $html Article HTML.
 * @return string
 */
function build4u_kh_resolve_links( $html ) {
	if ( false === strpos( (string) $html, '{{URL:' ) ) {
		return (string) $html;
	}

	return (string) preg_replace_callback(
		'/\{\{URL:([a-z0-9_-]+)\}\}/i',
		static function ( $matches ) {
			$key = strtolower( $matches[1] );
			if ( function_exists( 'build4u_page_url' ) ) {
				return esc_url( build4u_page_url( $key ) );
			}
			return esc_url( home_url( '/' ) );
		},
		(string) $html
	);
}
add_filter( 'the_content', 'build4u_kh_resolve_links', 6 );

/**
 * Protect Knowledge Hub inline SVG diagrams, workflows, tables and FAQ accordions
 * from WordPress wpautop() and wptexturize(), which otherwise inject <p>/<br> tags
 * at blank lines inside <svg> and break the SVG DOM and workflow grid.
 *
 * @param string $content Post content before wpautop (priority 10).
 * @return string
 */
function build4u_kh_protect_blocks( $content ) {
	if ( ! is_singular( BUILD4U_KH_POST_TYPE ) || '' === trim( (string) $content ) ) {
		return $content;
	}

	$GLOBALS['build4u_kh_raw_blocks'] = array();

	$patterns = array(
		'/<figure\s+class="kh-diagram-card"[^>]*>[\s\S]*?<\/figure>/i',
		'/<svg\b[^>]*>[\s\S]*?<\/svg>/i',
		'/<div\s+class="kh-workflow"[^>]*>[\s\S]*?<\/div>\s*<\/div>/i',
		'/<div\s+class="kh-table-wrap"[^>]*>[\s\S]*?<\/div>/i',
		'/<div\s+class="kh-faq-list"[^>]*>[\s\S]*?<\/details>\s*<\/div>/i',
	);

	foreach ( $patterns as $pattern ) {
		$content = (string) preg_replace_callback(
			$pattern,
			static function ( $matches ) {
				$raw = $matches[0];
				// Collapse whitespace between tags inside SVG so HTML5 parsers never see stray text/break nodes.
				$raw = (string) preg_replace_callback(
					'/<svg\b[^>]*>[\s\S]*?<\/svg>/i',
					static function ( $svg_m ) {
						return preg_replace( '/>\s+</', '><', str_replace( array( "\r", "\n" ), ' ', $svg_m[0] ) );
					},
					$raw
				);
				$idx = count( $GLOBALS['build4u_kh_raw_blocks'] );
				$GLOBALS['build4u_kh_raw_blocks'][ $idx ] = $raw;
				return "\n<!--BUILD4U_KH_BLOCK_" . $idx . "-->\n";
			},
			(string) $content
		);
	}

	return $content;
}
add_filter( 'the_content', 'build4u_kh_protect_blocks', 8 );

/**
 * Restore protected Knowledge Hub HTML blocks cleanly after wpautop() and wptexturize().
 *
 * @param string $content Filtered post content.
 * @return string
 */
function build4u_kh_restore_blocks( $content ) {
	if ( empty( $GLOBALS['build4u_kh_raw_blocks'] ) || ! is_array( $GLOBALS['build4u_kh_raw_blocks'] ) ) {
		return $content;
	}

	foreach ( $GLOBALS['build4u_kh_raw_blocks'] as $idx => $raw ) {
		$token   = '<!--BUILD4U_KH_BLOCK_' . $idx . '-->';
		$content = (string) preg_replace(
			'/<p>\s*' . preg_quote( $token, '/' ) . '\s*(?:<br\s*\/?>\s*)?<\/p>/i',
			$token,
			(string) $content
		);
		$content = str_replace( $token, $raw, $content );
	}

	$GLOBALS['build4u_kh_raw_blocks'] = array();
	return $content;
}
add_filter( 'the_content', 'build4u_kh_restore_blocks', 12 );

/**
 * Permanently delete all existing Knowledge Hub posts before a fresh library import.
 *
 * @return int Number of deleted posts.
 */
function build4u_kh_purge_all() {
	$existing = get_posts(
		array(
			'post_type'      => BUILD4U_KH_POST_TYPE,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'trash' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	$deleted = 0;
	foreach ( $existing as $post_id ) {
		if ( wp_delete_post( (int) $post_id, true ) ) {
			$deleted++;
		}
	}

	return $deleted;
}

/**
 * The starter articles.
 *
 * @return array
 */
function build4u_kh_data() {
	$file = get_template_directory() . '/data/knowledge-hub.json';
	if ( ! file_exists( $file ) ) {
		return array();
	}
	$decoded = json_decode( (string) file_get_contents( $file ), true );
	return ( is_array( $decoded ) && isset( $decoded['articles'] ) ) ? $decoded['articles'] : array();
}

/**
 * Import the 50 Knowledge Hub guides from data/knowledge-hub.json.
 *
 * When $replace is true, all previous Knowledge Hub posts are deleted cleanly first
 * so a theme reinstall or manual reset installs the exact 50-article library.
 *
 * @param bool $replace Whether to delete all previous Knowledge Hub posts first.
 * @return int Number of posts created.
 */
function build4u_kh_seed( $replace = false ) {
	$articles = build4u_kh_data();
	if ( empty( $articles ) ) {
		return 0;
	}

	if ( $replace ) {
		build4u_kh_purge_all();
	}

	// Preserve clean inline SVG diagrams and <details> FAQ accordions during programmatic seeding.
	$kses_removed = false;
	if ( function_exists( 'kses_remove_filters' ) ) {
		kses_remove_filters();
		$kses_removed = true;
	}

	$created = 0;
	foreach ( $articles as $article ) {
		if ( empty( $article['title'] ) || empty( $article['slug'] ) ) {
			continue;
		}
		if ( ! $replace ) {
			$existing = get_page_by_path( $article['slug'], OBJECT, BUILD4U_KH_POST_TYPE );
			if ( $existing ) {
				continue;
			}
		}

		$post_id = wp_insert_post(
			array(
				'post_title'   => wp_strip_all_tags( $article['title'] ),
				'post_name'    => sanitize_title( $article['slug'] ),
				'post_content' => isset( $article['content'] ) ? (string) $article['content'] : '',
				'post_excerpt' => isset( $article['excerpt'] ) ? (string) $article['excerpt'] : '',
				'post_status'  => 'publish',
				'post_type'    => BUILD4U_KH_POST_TYPE,
				'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
			),
			true
		);

		if ( is_wp_error( $post_id ) || ! $post_id ) {
			continue;
		}

		if ( ! empty( $article['solution'] ) && taxonomy_exists( BUILD4U_KH_TAXONOMY ) ) {
			wp_set_object_terms( $post_id, sanitize_title( $article['solution'] ), BUILD4U_KH_TAXONOMY, false );
		}
		if ( ! empty( $article['read_time'] ) ) {
			update_post_meta( $post_id, '_build4u_read_time', (int) $article['read_time'] );
		}
		if ( ! empty( $article['faqs'] ) && is_array( $article['faqs'] ) ) {
			$clean_faqs = array();
			foreach ( $article['faqs'] as $faq ) {
				$q = isset( $faq['question'] ) ? sanitize_text_field( (string) $faq['question'] ) : '';
				$a = isset( $faq['answer'] ) ? sanitize_textarea_field( (string) $faq['answer'] ) : '';
				if ( '' !== $q && '' !== $a ) {
					$clean_faqs[] = array(
						'question' => $q,
						'answer'   => $a,
					);
				}
			}
			if ( ! empty( $clean_faqs ) ) {
				update_post_meta( $post_id, '_build4u_faq_schema', $clean_faqs );
			}
		}
		$created++;
	}

	if ( $kses_removed && function_exists( 'kses_init_filters' ) ) {
		kses_init_filters();
	}

	update_option( 'build4u_kh_seeded', BUILD4U_KH_VERSION );
	return $created;
}

/**
 * On theme activation / reinstall: replace old articles with the fresh 50-article library.
 */
function build4u_kh_activate() {
	build4u_kh_register();
	build4u_kh_seed( true );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'build4u_kh_activate' );

/**
 * Upgrade once when this theme version is deployed on a site where it is already active.
 *
 * @return void
 */
function build4u_kh_maybe_seed() {
	if ( wp_installing() || BUILD4U_KH_VERSION === (string) get_option( 'build4u_kh_seeded', '' ) ) {
		return;
	}
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( build4u_kh_seed( true ) > 0 ) {
		flush_rewrite_rules();
	}
}
add_action( 'init', 'build4u_kh_maybe_seed', 20 );

/**
 * Import on demand from Tools > Knowledge Hub.
 */
function build4u_kh_admin_menu() {
	add_management_page(
		__( 'Knowledge Hub', 'BUILD4U' ),
		__( 'Knowledge Hub', 'BUILD4U' ),
		'edit_posts',
		'build4u-knowledge-hub',
		'build4u_kh_admin_page'
	);
}
add_action( 'admin_menu', 'build4u_kh_admin_menu' );

/**
 * Handle the import button.
 */
function build4u_kh_admin_action() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'BUILD4U' ) );
	}
	check_admin_referer( 'build4u-kh-seed' );

	$replace = ! empty( $_POST['replace_all'] );
	$created = build4u_kh_seed( $replace );
	flush_rewrite_rules();
	$url     = add_query_arg(
		array(
			'page'    => 'build4u-knowledge-hub',
			'created' => (int) $created,
		),
		admin_url( 'tools.php' )
	);
	wp_safe_redirect( $url );
	exit;
}
add_action( 'admin_post_build4u_kh_seed', 'build4u_kh_admin_action' );

/**
 * Tools > Knowledge Hub screen.
 *
 * Deliberately plain: no post_type_archive_link() and no submit_button(), so a
 * missing post type or a stripped admin include cannot turn this screen into a
 * critical error.
 */
function build4u_kh_admin_page() {
	try {
		build4u_kh_admin_page_render();
	} catch ( Throwable $e ) { // phpcs:ignore squidlabs/php-code-sniffer
		echo '<div class="wrap"><h1>' . esc_html__( 'Knowledge Hub', 'BUILD4U' ) . '</h1>';
		echo '<div class="notice notice-error"><p>' . esc_html__( 'The Knowledge Hub screen could not be rendered. Please check the site error log for details.', 'BUILD4U' ) . '</p></div>';
		echo '<p><a href="' . esc_url( build4u_kh_archive_url() ) . '">' . esc_html__( 'View the Knowledge Hub archive', 'BUILD4U' ) . '</a></p></div>';
	}
}

/**
 * The Tools screen body, kept separate so the caller can catch failures.
 */
function build4u_kh_admin_page_render() {
	$count   = build4u_kh_count();
	$created = isset( $_GET['created'] ) ? (int) $_GET['created'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$archive = build4u_kh_archive_url();
	$manage  = admin_url( 'edit.php?post_type=' . BUILD4U_KH_POST_TYPE );
	$action  = admin_url( 'admin-post.php' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Knowledge Hub', 'BUILD4U' ); ?></h1>
		<?php if ( $created > 0 ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( sprintf( _n( '%d starter article imported.', '%d starter articles imported.', $created, 'BUILD4U' ), $created ) ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'The Knowledge Hub is a normal post type: every article is edited in the block editor, with featured images, excerpts and authors.', 'BUILD4U' ); ?></p>
		<ul style="list-style:disc;margin-left:20px">
			<li><?php echo esc_html( sprintf( __( 'Published articles: %d', 'BUILD4U' ), $count ) ); ?></li>
			<li><a href="<?php echo esc_url( $archive ); ?>"><?php esc_html_e( 'View the Knowledge Hub archive', 'BUILD4U' ); ?></a></li>
			<li><a href="<?php echo esc_url( $manage ); ?>"><?php esc_html_e( 'Manage articles', 'BUILD4U' ); ?></a></li>
		</ul>
		<form method="post" action="<?php echo esc_url( $action ); ?>">
			<input type="hidden" name="action" value="build4u_kh_seed">
			<input type="hidden" name="replace_all" value="1">
			<?php wp_nonce_field( 'build4u-kh-seed' ); ?>
			<p><button type="submit" class="button button-primary"><?php esc_html_e( 'Delete old articles & import all 50 Knowledge Hub guides', 'BUILD4U' ); ?></button></p>
		</form>
		<p class="description"><?php esc_html_e( 'Deletes previous Knowledge Hub posts and imports the complete 50-guide library with FAQPage schema.', 'BUILD4U' ); ?></p>
	</div>
	<?php
}

/**
 * Remind admins that the hub is empty.
 */
function build4u_kh_admin_notice() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	if ( build4u_kh_count() > 0 ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=build4u_kh_seed' ), 'build4u-kh-seed' );
	echo '<div class="notice notice-info"><p>' . esc_html__( 'The Knowledge Hub is empty. Import the 10 starter articles to publish it.', 'BUILD4U' ) . ' <a href="' . esc_url( $url ) . '">' . esc_html__( 'Import now', 'BUILD4U' ) . '</a></p></div>';
}
add_action( 'admin_notices', 'build4u_kh_admin_notice' );

/**
 * Per-article head data for the Knowledge Hub page shell.
 *
 * The archive and single templates both use the 'knowledge-hub' page data so they
 * inherit the site header, footer, styles and scripts. On a single article the
 * title, description and canonical must describe that article, not the archive.
 *
 * @param array|null $data Page data.
 * @param string     $key  Page key.
 * @return array|null
 */
function build4u_kh_page_data( $data, $key ) {
	if ( 'knowledge-hub' !== $key || ! is_singular( BUILD4U_KH_POST_TYPE ) ) {
		return $data;
	}

	try {
		return build4u_kh_page_data_inner( $data );
	} catch ( Throwable $e ) { // phpcs:ignore squidlabs/php-code-sniffer
		return $data;
	}
}

/**
 * @param array|null $data Page data.
 * @return array
 */
function build4u_kh_page_data_inner( $data ) {

	$data = (array) $data;
	$post = get_queried_object();
	if ( ! ( $post instanceof WP_Post ) ) {
		return $data;
	}

	$title   = get_the_title( $post );
	$desc    = has_excerpt( $post ) ? wp_strip_all_tags( get_the_excerpt( $post ) ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 24 );
	$url     = get_permalink( $post );

	$data['title']       = $title . ' | Build4U';
	$data['description'] = $desc;
	$data['head_extra']  = build4u_kh_head_extra( $title, $desc, $url, $post );

	return $data;
}
add_filter( 'build4u_page_data', 'build4u_kh_page_data', 10, 2 );

/**
 * Head extras for one article: canonical, Open Graph and Twitter tags.
 *
 * @param string  $title Article title.
 * @param string  $desc  Article description.
 * @param string  $url   Article URL.
 * @param WP_Post $post  Article.
 * @return string
 */
function build4u_kh_head_extra( $title, $desc, $url, $post ) {
	$out  = '<meta name="theme-color" content="#f7fbff" />' . "\n";
	$out .= '<meta name="robots" content="index, follow, max-image-preview:large" />' . "\n";
	$out .= '<link rel="canonical" href="' . esc_url( $url ) . '" />' . "\n";
	$out .= '<meta property="og:type" content="article" />' . "\n";
	$out .= '<meta property="og:site_name" content="Build4U" />' . "\n";
	$out .= '<meta property="og:locale" content="en_IN" />' . "\n";
	$out .= '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
	$out .= '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	$out .= '<meta property="og:description" content="' . esc_attr( $desc ) . '" />' . "\n";
	$out .= '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c', $post ) ) . '" />' . "\n";
	$out .= '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( 'c', $post ) ) . '" />' . "\n";
	$out .= '<meta property="article:author" content="' . esc_attr( get_the_author_meta( 'display_name', $post->post_author ) ) . '" />' . "\n";
	if ( has_post_thumbnail( $post ) ) {
		$out .= '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( $post, 'large' ) ) . '" />' . "\n";
	}
	$out .= '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	$out .= '<meta name="geo.region" content="IN-UP" />' . "\n";
	$out .= '<meta name="geo.placename" content="Kanpur" />' . "\n";
	$out .= '<meta name="author" content="Build4U" />' . "\n";

	return $out;
}

/**
 * Article + breadcrumb JSON-LD on a single Knowledge Hub article.
 */
function build4u_kh_article_schema() {
	if ( ! is_singular( BUILD4U_KH_POST_TYPE ) ) {
		return;
	}

	try {
		build4u_kh_article_schema_inner();
	} catch ( Throwable $e ) { // phpcs:ignore squidlabs/php-code-sniffer
		return;
	}
}

/**
 * @return void
 */
function build4u_kh_article_schema_inner() {

	$post = get_queried_object();
	if ( ! ( $post instanceof WP_Post ) ) {
		return;
	}

	$url      = get_permalink( $post );
	$title    = function_exists( 'build4u_seo_meta' ) && '' !== build4u_seo_meta( '_build4u_seo_title' )
		? build4u_seo_meta( '_build4u_seo_title' )
		: get_the_title( $post );
	$desc     = function_exists( 'build4u_seo_meta' ) && '' !== build4u_seo_meta( '_build4u_seo_description' )
		? build4u_seo_meta( '_build4u_seo_description' )
		: ( has_excerpt( $post ) ? wp_strip_all_tags( get_the_excerpt( $post ) ) : '' );
	$terms    = wp_get_post_terms( $post->ID, BUILD4U_KH_TAXONOMY, array( 'fields' => 'names' ) );
	$solution = is_wp_error( $terms ) ? '' : implode( ', ', $terms );
	$img_url  = function_exists( 'build4u_seo_og_image' ) ? build4u_seo_og_image( null ) : '';
	if ( '' === $img_url && function_exists( 'build4u_kh_cover_image' ) ) {
		$img_url = build4u_kh_cover_image( $post->ID );
	}

	$article_node = array(
		'@type'            => 'Article',
		'@id'              => $url . '#article',
		'headline'         => $title,
		'description'      => $desc,
		'url'              => $url,
		'mainEntityOfPage' => array( '@type' => 'WebPage', '@id' => $url ),
		'datePublished'    => get_the_date( 'c', $post ),
		'dateModified'     => get_the_modified_date( 'c', $post ),
		'author'           => array( '@type' => 'Organization', 'name' => 'Build4U', 'url' => untrailingslashit( home_url( '/' ) ) ),
		'publisher'        => array( '@id' => untrailingslashit( home_url( '/' ) ) . '/#organization' ),
		'isPartOf'         => array( '@id' => untrailingslashit( home_url( '/' ) ) . '/#website' ),
		'about'            => array( '@id' => untrailingslashit( home_url( '/' ) ) . '/#organization' ),
		'inLanguage'       => 'en-IN',
		'keywords'         => $solution,
	);
	if ( '' !== $img_url ) {
		$article_node['image'] = $img_url;
	}

	$graph = array(
		$article_node,
		array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Knowledge Hub', 'item' => build4u_kh_archive_url() ),
				array( '@type' => 'ListItem', 'position' => 3, 'name' => get_the_title( $post ), 'item' => $url ),
			),
		),
	);

	printf( "<script type=\"application/ld+json\">%s</script>\n", wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'build4u_kh_article_schema' );

/**
 * Reading time in minutes, from the article body (or the saved meta value).
 *
 * @param int $post_id Post ID.
 * @return int
 */
function build4u_kh_read_time( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$saved   = (int) get_post_meta( $post_id, '_build4u_read_time', true );
	if ( $saved > 0 ) {
		return $saved;
	}
	$words = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ) );

	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * The solution a Knowledge Hub article belongs to.
 *
 * @param int $post_id Post ID.
 * @return string Solution slug, or empty.
 */
function build4u_kh_solution( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = wp_get_post_terms( $post_id, BUILD4U_KH_TAXONOMY, array( 'fields' => 'slugs' ) );

	return ( is_wp_error( $terms ) || empty( $terms ) ) ? '' : $terms[0];
}

/**
 * Editorial cover image URL for a Knowledge Hub article.
 * Uses the post Featured Image when set, otherwise maps cleanly to the
 * matching Build4U solution artwork so archive cards and single article
 * banners always render a crisp, on-brand visual.
 *
 * @param int    $post_id  Post ID.
 * @param string $solution Optional solution slug override.
 * @param int    $variant  Optional variant index (even = craft, odd = scale).
 * @return string
 */
function build4u_kh_cover_image( $post_id = 0, $solution = '', $variant = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		$thumb = get_the_post_thumbnail_url( $post_id, 'large' );
		if ( $thumb ) {
			return $thumb;
		}
	}

	if ( '' === $solution && $post_id ) {
		$solution = build4u_kh_solution( $post_id );
	}

	$allowed = array( 'website4u', 'whatsapp4u', 'seo4u', 'smo4u', 'marketing4u' );
	$slug    = in_array( $solution, $allowed, true ) ? $solution : 'website4u';
	$suffix  = ( 0 === absint( $variant ) % 2 ) ? 'craft' : 'scale';
	$rel     = 'assets/images/' . $slug . '-' . $suffix . '.jpg';

	return function_exists( 'build4u_theme_asset_url' ) ? build4u_theme_asset_url( $rel ) : '';
}
