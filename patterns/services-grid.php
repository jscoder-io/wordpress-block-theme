<?php
/**
 * Title: Grid Layanan Korporat
 * Slug: aksara-global/services-grid
 * Categories: aksara-global
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$per_page = is_front_page() ? 3 : 6;
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"layanan","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"slate-50","className":"ag-section\u002d\u002dalt","layout":{"type":"constrained"}} -->
<section id="layanan" class="wp-block-group alignfull ag-section--alt has-slate-50-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"textColor":"brand-600","className":"ag-eyebrow"} -->
			<p class="ag-eyebrow has-brand-600-color has-text-color"><?php esc_html_e( 'Layanan Kami', 'aksara-global' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Solusi Komprehensif untuk Skala Korporasi', 'aksara-global' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"ag-link-more"} -->
		<p class="ag-link-more"><a href="<?php echo esc_url( home_url( '/layanan/' ) ); ?>"><?php esc_html_e( 'Lihat Semua Layanan →', 'aksara-global' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:aksara-global/services-grid {"postsPerPage":<?php echo (int) $per_page; ?>,"columns":3,"align":"wide"} /-->
</section>
<!-- /wp:group -->
