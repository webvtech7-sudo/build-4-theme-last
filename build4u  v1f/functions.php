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
 * Build4U theme setup.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

define( 'BUILD4U_VERSION', '1.7.6' );

require_once get_template_directory() . '/inc/pages.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/admin-bar.php';
require_once get_template_directory() . '/inc/menus.php';
require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/faqs.php';
require_once get_template_directory() . '/inc/knowledge-hub.php';


/**
 * Register theme features.
 */
function build4u_theme_setup() {
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ) );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'build4u_theme_setup' );
