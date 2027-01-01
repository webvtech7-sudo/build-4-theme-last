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
 * Build4U page data and per-page assets.
 *
 * Each Build4U page is a WordPress page that uses a page template in
 * page-templates/. The template calls build4u_use_page(), get_header(), its
 * own <main> markup, and get_footer().
 *
 * @package Build4U
 */
defined( 'ABSPATH' ) || exit;

/**
 * All page data from data/pages.json.
 *
 * @return array
 */
function build4u_pages_data() {
	static $pages = null;

	if ( null === $pages ) {
		$file  = get_template_directory() . '/data/pages.json';
		$pages = array();
		if ( file_exists( $file ) ) {
			$decoded = json_decode( (string) file_get_contents( $file ), true );
			if ( is_array( $decoded ) ) {
				$pages = $decoded;
			}
		}
	}

	return $pages;
}

/**
 * Data for one page key (for example 'about' or 'services-seo4u').
 *
 * @param string $key Page key.
 * @return array|null
 */
function build4u_page_data( $key ) {
	$pages = build4u_pages_data();
	$data  = isset( $pages[ $key ] ) ? $pages[ $key ] : null;

	if ( is_array( $data ) ) {
		if ( ! empty( $data['head_extra'] ) ) {
			$data['head_extra'] = build4u_localize_site_urls( $data['head_extra'] );
		}
		if ( ! empty( $data['schema'] ) ) {
			$data['schema'] = build4u_localize_site_urls( $data['schema'] );
		}
	}

	return apply_filters( 'build4u_page_data', $data, $key );
}

/**
 * Replace static https://build4u.in URLs in JSON metadata/schema with the
 * active WordPress site URL so canonicals, og:url and JSON-LD never point
 * to a hardcoded domain when deployed on another domain.
 *
 * @param string $content Markup or JSON string.
 * @return string
 */
function build4u_localize_site_urls( $content ) {
	$site = untrailingslashit( home_url( '/' ) );
	if ( '' === $site || 'https://build4u.in' === $site ) {
		return (string) $content;
	}

	return str_replace( 'https://build4u.in', $site, (string) $content );
}

/**
 * Dynamic URL for any Build4U page key (e.g. 'home', 'services-website4u',
 * 'about', 'contact', 'faq', 'knowledge-hub', 'terms', 'privacy-policy').
 *
 * Resolves the live WordPress permalink for the assigned page first so links
 * never break or trigger redirects on any domain or custom slug, falling back
 * to home_url( $data['path'] ).
 *
 * @param string $key      Page key from data/pages.json (or solution slug).
 * @param string $fragment Optional hash fragment without '#'.
 * @return string
 */
function build4u_page_url( $key, $fragment = '' ) {
	static $cache = array();

	$aliases = array(
		'website4u'   => 'services-website4u',
		'whatsapp4u'  => 'services-whatsapp4u',
		'seo4u'       => 'services-seo4u',
		'smo4u'       => 'services-smo4u',
		'marketing4u' => 'services-marketing4u',
	);
	$lookup = isset( $aliases[ $key ] ) ? $aliases[ $key ] : $key;

	if ( ! isset( $cache[ $lookup ] ) ) {
		$url = '';

		if ( 'home' === $lookup ) {
			$url = home_url( '/' );
		} elseif ( 'knowledge-hub' === $lookup ) {
			$url = function_exists( 'build4u_kh_archive_url' ) ? build4u_kh_archive_url() : home_url( '/knowledge-hub/' );
		} else {
			$pages = build4u_pages_data();
			$data  = isset( $pages[ $lookup ] ) ? $pages[ $lookup ] : null;

			if ( function_exists( 'get_posts' ) ) {
				$found = get_posts(
					array(
						'post_type'      => 'page',
						'post_status'    => 'publish',
						'posts_per_page' => 1,
						'fields'         => 'ids',
						'meta_key'       => '_build4u_page_key',
						'meta_value'     => $lookup,
						'no_found_rows'  => true,
					)
				);

				if ( empty( $found ) && is_array( $data ) && ! empty( $data['template'] ) ) {
					$found = get_posts(
						array(
							'post_type'      => 'page',
							'post_status'    => 'publish',
							'posts_per_page' => 1,
							'fields'         => 'ids',
							'meta_key'       => '_wp_page_template',
							'meta_value'     => $data['template'],
							'no_found_rows'  => true,
						)
					);
				}

				if ( ! empty( $found ) ) {
					$permalink = get_permalink( (int) $found[0] );
					if ( $permalink ) {
						$url = $permalink;
					}
				}
			}

			if ( '' === $url ) {
				$path = ( is_array( $data ) && ! empty( $data['path'] ) ) ? $data['path'] : '/' . ltrim( $lookup, '/' ) . '/';
				$url  = home_url( $path );
			}
		}

		$cache[ $lookup ] = $url;
	}

	$result = $cache[ $lookup ];
	if ( '' !== $fragment ) {
		$result = trailingslashit( $result ) . '#' . ltrim( $fragment, '#' );
	}

	return $result;
}

/**
 * Set the current Build4U page. Call it at the top of a page template.
 *
 * @param string $key Page key.
 */
function build4u_use_page( $key ) {
	$GLOBALS['build4u_page'] = $key;
}

/**
 * Current Build4U page key, or null on WordPress pages and posts.
 *
 * @return string|null
 */
function build4u_current_page() {
	return isset( $GLOBALS['build4u_page'] ) ? $GLOBALS['build4u_page'] : null;
}

/**
 * Remove template indentation without changing meaningful text or spaces.
 *
 * @param string $html Markup captured with ob_start().
 * @return string
 */
function build4u_compact( $html ) {
	return preg_replace( '/\s*\n\s*/', '', (string) $html );
}

/**
 * Content-based version for a local asset, including fallback style.css.
 *
 * Hashes are cached for this request only: edits are visible even when a deployment
 * preserves file timestamps or multiple edits happen in the same second.
 *
 * @param string $path Absolute theme file path.
 * @return string
 */
function build4u_asset_version( $path ) {
	static $versions = array();
	if ( ! is_file( $path ) || ! is_readable( $path ) ) {
		return BUILD4U_VERSION;
	}
	if ( ! isset( $versions[ $path ] ) ) {
		$hash = @hash_file( 'sha256', $path );
		$versions[ $path ] = BUILD4U_VERSION . '-' . ( $hash ? substr( $hash, 0, 12 ) : (string) @filemtime( $path ) );
	}
	return $versions[ $path ];
}

/**
 * Version a theme-relative asset URL (for example assets/photos/team.webp).
 *
 * @param string $relative Theme-relative path, with or without a leading slash.
 * @return string
 */
function build4u_theme_asset_url( $relative ) {
	$relative = ltrim( $relative, '/' );
	$path = get_template_directory() . '/' . $relative;
	$url = get_template_directory_uri() . '/' . $relative;
	return is_file( $path ) ? add_query_arg( 'v', build4u_asset_version( $path ), $url ) : $url;
}

/**
 * Point static asset paths ({{THEME}} and /assets/) at this theme.
 *
 * @param string $html HTML fragment.
 * @return string
 */
function build4u_asset_url( $html ) {
	$uri = get_template_directory_uri();

	return str_replace(
		array( '{{THEME}}', '/assets/' ),
		array( $uri, $uri . '/assets/' ),
		$html
	);
}

/**
 * URL of the animated Home hero artwork shown on mobile (desktop keeps the diagram).
 *
 * The GIF is a media-library file (uploads/2026/12). Resolve it from this site's
 * uploads directory so the theme keeps working on any domain; fall back to the
 * library it was uploaded to when this install does not hold the file yet.
 *
 * @return string Absolute URL.
 */
function build4u_home_visual_url() {
	$relative = '2026/12/home-visual-mobile.gif';

	$uploads = wp_get_upload_dir();
	if ( ! empty( $uploads['basedir'] ) && ! empty( $uploads['baseurl'] ) && is_file( trailingslashit( $uploads['basedir'] ) . $relative ) ) {
		return trailingslashit( $uploads['baseurl'] ) . $relative;
	}

	return build4u_theme_asset_url( 'assets/images/website4u-craft.jpg' );
}

/**
 * Print the scripts and preloads this page needs (its own list).
 *
 * @param array $data Page data.
 */
function build4u_head_assets( $data ) {
	if ( empty( $data['head_assets'] ) ) {
		return;
	}

	$uri = get_template_directory_uri();
	$dir = get_template_directory();
	foreach ( $data['head_assets'] as $tag ) {
		$tag = build4u_asset_url( $tag );
		// Version every local stylesheet and script by its contents, not just mtime.
		$tag = preg_replace_callback(
			'/(href|src)="([^"?]+\.(?:css|js))"/',
			static function ( $matches ) use ( $uri, $dir ) {
				$path = str_replace( $uri, $dir, $matches[2] );
				if ( is_file( $path ) ) {
					return $matches[1] . '="' . esc_url( add_query_arg( 'v', build4u_asset_version( $path ), $matches[2] ) ) . '"';
				}
				return $matches[0];
			},
			$tag
		);
		echo $tag . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Print the page-only stylesheet css/pages/<key>.css if it exists.
 *
 * @param string|null $key Page key.
 */
function build4u_page_css( $key ) {
	if ( $key ) {
		$path = get_template_directory() . '/css/pages/' . $key . '.css';
		if ( file_exists( $path ) ) {
			$url = build4u_theme_asset_url( 'css/pages/' . $key . '.css' );
			printf( "<link rel=\"stylesheet\" href=\"%s\">\n", esc_url( $url ) );
		}
	}

	// Shared enhancements must follow page styles, which repeat older shell rules.
	$premium = get_template_directory() . '/css/premium.css';
	if ( file_exists( $premium ) ) {
		$url = build4u_theme_asset_url( 'css/premium.css' );
		printf( "<link rel=\"stylesheet\" href=\"%s\">\n", esc_url( $url ) );
	}

	// Final Version Two responsive layout and breakpoint refinements.
	$v2 = get_template_directory() . '/css/version-two.css';
	if ( file_exists( $v2 ) ) {
		$url = build4u_theme_asset_url( 'css/version-two.css' );
		printf( "<link rel=\"stylesheet\" href=\"%s\">\n", esc_url( $url ) );
	}
}

/**
 * Print the header and footer stylesheets (css/header.css, css/footer.css) on Build4U pages.
 *
 * @param bool $enabled True on Build4U pages.
 */
function build4u_shell_css( $enabled ) {
	if ( ! $enabled ) {
		return;
	}

	foreach ( array( 'header', 'footer' ) as $name ) {
		$path = get_template_directory() . '/css/' . $name . '.css';
		if ( ! file_exists( $path ) ) {
			continue;
		}
		$url = build4u_theme_asset_url( 'css/' . $name . '.css' );
		printf( "<link rel=\"stylesheet\" href=\"%s\">\n", esc_url( $url ) );
	}
}
