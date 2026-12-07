<?php
/**
 * Title: Halaman 404 Tidak Ditemukan
 * Slug: aksara-global/hidden-404
 * Inserter: no
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"600px"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:paragraph {"align":"center","textColor":"brand-600","className":"ag-eyebrow"} -->
	<p class="has-text-align-center ag-eyebrow has-brand-600-color has-text-color"><?php esc_html_e( 'Error 404', 'aksara-global' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":1} -->
	<h1 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'aksara-global' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","textColor":"slate-600"} -->
	<p class="has-text-align-center has-slate-600-color has-text-color"><?php esc_html_e( 'Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.', 'aksara-global' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons"><!-- wp:button -->
	<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'aksara-global' ); ?></a></div>
	<!-- /wp:button --></div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
