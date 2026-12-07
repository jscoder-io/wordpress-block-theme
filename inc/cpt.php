<?php
/**
 * Custom Post Types, Taxonomies, and Post Meta Registration
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom post types and taxonomies for Aksara Global.
 *
 * @return void
 */
function ag_register_cpts(): void {
	// 1. Corporate Services (ag_service).
	register_post_type(
		'ag_service',
		array(
			'labels'          => array(
				'name'               => __( 'Layanan', 'aksara-global' ),
				'singular_name'      => __( 'Layanan', 'aksara-global' ),
				'menu_name'          => __( 'Layanan', 'aksara-global' ),
				'all_items'          => __( 'Semua Layanan', 'aksara-global' ),
				'add_new'            => __( 'Tambah Baru', 'aksara-global' ),
				'add_new_item'       => __( 'Tambah Layanan Baru', 'aksara-global' ),
				'edit_item'          => __( 'Edit Layanan', 'aksara-global' ),
				'new_item'           => __( 'Layanan Baru', 'aksara-global' ),
				'view_item'          => __( 'Lihat Layanan', 'aksara-global' ),
				'search_items'       => __( 'Cari Layanan', 'aksara-global' ),
				'not_found'          => __( 'Layanan tidak ditemukan.', 'aksara-global' ),
				'not_found_in_trash' => __( 'Tidak ada layanan di tong sampah.', 'aksara-global' ),
				'archives'           => __( 'Arsip Layanan', 'aksara-global' ),
			),
			'public'          => true,
			'has_archive'     => true,
			'rewrite'         => array(
				'slug'       => 'layanan-detail',
				'with_front' => false,
			),
			'show_in_rest'    => true,
			'menu_position'   => 20,
			'menu_icon'       => 'dashicons-portfolio',
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
		)
	);

	// 2. Portfolio / Case Studies (ag_portfolio).
	register_post_type(
		'ag_portfolio',
		array(
			'labels'          => array(
				'name'               => __( 'Portofolio', 'aksara-global' ),
				'singular_name'      => __( 'Studi Kasus', 'aksara-global' ),
				'menu_name'          => __( 'Portofolio', 'aksara-global' ),
				'all_items'          => __( 'Semua Studi Kasus', 'aksara-global' ),
				'add_new'            => __( 'Tambah Baru', 'aksara-global' ),
				'add_new_item'       => __( 'Tambah Studi Kasus', 'aksara-global' ),
				'edit_item'          => __( 'Edit Studi Kasus', 'aksara-global' ),
				'new_item'           => __( 'Studi Kasus Baru', 'aksara-global' ),
				'view_item'          => __( 'Lihat Studi Kasus', 'aksara-global' ),
				'search_items'       => __( 'Cari Studi Kasus', 'aksara-global' ),
				'not_found'          => __( 'Studi kasus tidak ditemukan.', 'aksara-global' ),
				'not_found_in_trash' => __( 'Tidak ada studi kasus di tong sampah.', 'aksara-global' ),
				'archives'           => __( 'Arsip Portofolio', 'aksara-global' ),
			),
			'public'          => true,
			'has_archive'     => true,
			'rewrite'         => array(
				'slug'       => 'studi-kasus',
				'with_front' => false,
			),
			'show_in_rest'    => true,
			'menu_position'   => 21,
			'menu_icon'       => 'dashicons-analytics',
			'capability_type' => 'post',
			'map_meta_cap'    => true,
			'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
		)
	);

	// Industry Sector Taxonomy (ag_sector).
	register_taxonomy(
		'ag_sector',
		array( 'ag_portfolio' ),
		array(
			'labels'            => array(
				'name'              => __( 'Sektor Industri', 'aksara-global' ),
				'singular_name'     => __( 'Sektor', 'aksara-global' ),
				'all_items'         => __( 'Semua Sektor', 'aksara-global' ),
				'edit_item'         => __( 'Edit Sektor', 'aksara-global' ),
				'update_item'       => __( 'Perbarui Sektor', 'aksara-global' ),
				'add_new_item'      => __( 'Tambah Sektor Baru', 'aksara-global' ),
				'new_item_name'     => __( 'Nama Sektor Baru', 'aksara-global' ),
				'search_items'      => __( 'Cari Sektor', 'aksara-global' ),
				'not_found'         => __( 'Sektor tidak ditemukan.', 'aksara-global' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'sektor',
				'with_front' => false,
			),
		)
	);

	// 3. Confidential Leads / Consultation Inquiries (ag_inquiry) — Admin-only access.
	register_post_type(
		'ag_inquiry',
		array(
			'labels'              => array(
				'name'               => __( 'Pesan & Konsultasi', 'aksara-global' ),
				'singular_name'      => __( 'Pesan', 'aksara-global' ),
				'menu_name'          => __( 'Pesan & Konsultasi', 'aksara-global' ),
				'all_items'          => __( 'Semua Pesan', 'aksara-global' ),
				'edit_item'          => __( 'Detail Pesan', 'aksara-global' ),
				'search_items'       => __( 'Cari Pesan', 'aksara-global' ),
				'not_found'          => __( 'Belum ada pesan masuk.', 'aksara-global' ),
				'not_found_in_trash' => __( 'Tidak ada pesan di tong sampah.', 'aksara-global' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_rest'        => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'menu_position'       => 25,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title', 'editor' ),
			'map_meta_cap'        => false,
			'capabilities'        => array(
				'edit_post'          => 'manage_options',
				'read_post'          => 'manage_options',
				'delete_post'        => 'manage_options',
				'edit_posts'         => 'manage_options',
				'edit_others_posts'  => 'manage_options',
				'delete_posts'       => 'manage_options',
				'publish_posts'      => 'manage_options',
				'read_private_posts' => 'manage_options',
				'create_posts'       => 'do_not_allow',
			),
		)
	);
}
add_action( 'init', 'ag_register_cpts' );

/**
 * Sanitize service icon slug against allowlist.
 *
 * @param mixed $value Raw meta value.
 * @return string
 */
function ag_sanitize_service_icon( $value ): string {
	$allowed = array( 'chart', 'code', 'shield', 'leaf' );
	$slug    = sanitize_key( (string) $value );
	return in_array( $slug, $allowed, true ) ? $slug : 'chart';
}

/**
 * Authorization callback for editable public CPT post meta.
 *
 * @return bool
 */
function ag_meta_auth_edit_posts(): bool {
	return current_user_can( 'edit_posts' );
}

/**
 * Authorization callback for confidential inquiry post meta.
 *
 * @return bool
 */
function ag_meta_auth_manage_options(): bool {
	return current_user_can( 'manage_options' );
}

/**
 * Register native post meta with explicit sanitization and authorization callbacks.
 *
 * @return void
 */
function ag_register_post_meta(): void {
	// Service icon meta.
	register_post_meta(
		'ag_service',
		'_ag_service_icon',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => 'chart',
			'show_in_rest'      => true,
			'sanitize_callback' => 'ag_sanitize_service_icon',
			'auth_callback'     => 'ag_meta_auth_edit_posts',
		)
	);

	// Portfolio case study meta.
	register_post_meta(
		'ag_portfolio',
		'_ag_client',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => 'ag_meta_auth_edit_posts',
		)
	);

	register_post_meta(
		'ag_portfolio',
		'_ag_metric',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => 'ag_meta_auth_edit_posts',
		)
	);

	register_post_meta(
		'ag_portfolio',
		'_ag_image_url',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => 'esc_url_raw',
			'auth_callback'     => 'ag_meta_auth_edit_posts',
		)
	);

	// Confidential inquiry meta (never exposed via REST API).
	$inquiry_meta = array(
		'_ag_inquiry_email'   => 'sanitize_email',
		'_ag_inquiry_company' => 'sanitize_text_field',
		'_ag_inquiry_phone'   => 'sanitize_text_field',
		'_ag_inquiry_service' => 'sanitize_text_field',
	);

	foreach ( $inquiry_meta as $meta_key => $sanitize_cb ) {
		register_post_meta(
			'ag_inquiry',
			$meta_key,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => false,
				'sanitize_callback' => $sanitize_cb,
				'auth_callback'     => 'ag_meta_auth_manage_options',
			)
		);
	}
}
add_action( 'init', 'ag_register_post_meta' );

/**
 * Flush rewrite rules once on theme activation so CPT & taxonomy permalinks resolve.
 *
 * @return void
 */
function ag_flush_rewrite_on_switch(): void {
	ag_register_cpts();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ag_flush_rewrite_on_switch' );
