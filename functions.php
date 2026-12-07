<?php
/**
 * Aksara Global Block Theme Functions
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AKSARA_GLOBAL_VERSION', '1.1.0' );
define( 'AKSARA_GLOBAL_DIR', get_template_directory() );
define( 'AKSARA_GLOBAL_URI', get_template_directory_uri() );

/**
 * Setup FSE block theme supports.
 *
 * @return void
 */
function ag_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );

	load_theme_textdomain( 'aksara-global', AKSARA_GLOBAL_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'ag_setup' );

/**
 * Enqueue webfont on both frontend and block/site editor.
 *
 * @return void
 */
function ag_enqueue_block_assets(): void {
	wp_enqueue_style(
		'aksara-jakarta-sans',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
}
add_action( 'enqueue_block_assets', 'ag_enqueue_block_assets' );

/**
 * Enqueue frontend stylesheet and interactive script.
 *
 * @return void
 */
function ag_enqueue_assets(): void {
	wp_enqueue_style(
		'aksara-global-style',
		AKSARA_GLOBAL_URI . '/assets/css/theme.css',
		array( 'aksara-jakarta-sans' ),
		AKSARA_GLOBAL_VERSION
	);

	wp_enqueue_script(
		'aksara-global-interactive',
		AKSARA_GLOBAL_URI . '/assets/js/interactive.js',
		array(),
		AKSARA_GLOBAL_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$raw_lang     = isset( $_COOKIE['ag_lang'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['ag_lang'] ) ) : 'ID';
	$current_lang = ( 'EN' === $raw_lang ) ? 'EN' : 'ID';

	wp_localize_script(
		'aksara-global-interactive',
		'AksaraConfig',
		array(
			'restUrl'     => esc_url_raw( rest_url( 'aksara/v1/consultation' ) ),
			'nonce'       => wp_create_nonce( 'wp_rest' ),
			'formNonce'   => wp_create_nonce( 'ag_consultation_submit' ),
			'downloadUrl' => esc_url_raw( add_query_arg( 'ag_download_profile', '1', home_url( '/' ) ) ),
			'homeUrl'     => esc_url_raw( home_url( '/' ) ),
			'currentLang' => $current_lang,
			'i18n'        => array(
				'sending' => __( 'Mengirim...', 'aksara-global' ),
				'sent'    => __( 'Permintaan konsultasi berhasil terkirim.', 'aksara-global' ),
				'error'   => __( 'Terjadi kesalahan pengiriman.', 'aksara-global' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ag_enqueue_assets' );

/**
 * Register custom block pattern categories.
 *
 * @return void
 */
function ag_register_pattern_categories(): void {
	register_block_pattern_category(
		'aksara-global',
		array( 'label' => __( 'Aksara Global Korporat', 'aksara-global' ) )
	);
}
add_action( 'init', 'ag_register_pattern_categories' );

/**
 * Load theme modules.
 */
require_once AKSARA_GLOBAL_DIR . '/inc/cpt.php';
require_once AKSARA_GLOBAL_DIR . '/inc/blocks.php';
require_once AKSARA_GLOBAL_DIR . '/inc/interactive-handlers.php';
require_once AKSARA_GLOBAL_DIR . '/inc/demo-importer.php';
