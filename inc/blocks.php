<?php
/**
 * Custom Gutenberg Blocks Registration
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom block category for Aksara Global blocks.
 *
 * @param array<int, array<string, mixed>> $categories Existing block categories.
 * @return array<int, array<string, mixed>>
 */
function ag_register_block_category( array $categories ): array {
	array_unshift(
		$categories,
		array(
			'slug'  => 'aksara-global',
			'title' => __( 'Aksara Global', 'aksara-global' ),
			'icon'  => 'building',
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'ag_register_block_category' );

/**
 * Register compiled dynamic blocks from build/blocks/.
 *
 * @return void
 */
function ag_register_custom_blocks(): void {
	$blocks = array(
		'services-grid',
		'case-studies-grid',
	);

	foreach ( $blocks as $block_slug ) {
		$block_dir = AKSARA_GLOBAL_DIR . '/build/blocks/' . $block_slug;
		if ( file_exists( $block_dir . '/block.json' ) ) {
			register_block_type( $block_dir );
		}
	}
}
add_action( 'init', 'ag_register_custom_blocks' );
