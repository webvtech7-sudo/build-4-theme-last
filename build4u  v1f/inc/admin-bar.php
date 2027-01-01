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
 * Admin bar link "Edit This Page Template" on Build4U pages.
 *
 * Shown to logged-in users who can edit themes. It opens the Theme File Editor
 * with the template file of the current page (page-templates/<key>.php, or 404.php).
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

/**
 * Template file (relative to the theme folder) of the current Build4U page.
 *
 * @return string Empty string when the current page is not a Build4U page.
 */
function build4u_current_template_file() {
	if ( is_404() ) {
		return '404.php';
	}

	if ( is_singular( 'page' ) ) {
		$slug = get_page_template_slug( get_queried_object_id() );
		if ( is_string( $slug ) && 0 === strpos( $slug, 'page-templates/' ) ) {
			return $slug;
		}
	}

	return '';
}

/**
 * Add "Edit This Page Template" to the admin bar.
 *
 * @param WP_Admin_Bar $wp_admin_bar Admin bar.
 */
function build4u_admin_bar_edit_template( $wp_admin_bar ) {
	if ( ! current_user_can( 'edit_themes' ) ) {
		return;
	}

	if ( defined( 'DISALLOW_FILE_EDIT' ) && DISALLOW_FILE_EDIT ) {
		return; // The file editor is turned off on this site.
	}

	$file = build4u_current_template_file();
	if ( '' === $file ) {
		return;
	}

	$wp_admin_bar->add_node(
		array(
			'id'    => 'build4u-edit-template',
			'title' => __( 'Edit This Page Template', 'BUILD4U' ),
			'href'  => add_query_arg(
				array(
					'file'  => $file,
					'theme' => get_stylesheet(),
				),
				admin_url( 'theme-editor.php' )
			),
		)
	);
}
add_action( 'admin_bar_menu', 'build4u_admin_bar_edit_template', 100 );
