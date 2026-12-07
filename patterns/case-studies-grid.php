<?php
/**
 * Title: Grid Studi Kasus & Portofolio
 * Slug: aksara-global/case-studies-grid
 * Categories: aksara-global
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$per_page     = is_front_page() ? 3 : 9;
$show_filters = is_front_page() ? 'false' : 'true';
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"studi-kasus","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"constrained"}} -->
<section id="studi-kasus" class="wp-block-group alignfull" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:group {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"672px"}} -->
	<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--50)">
		<!-- wp:paragraph {"align":"center","textColor":"brand-600","className":"ag-eyebrow"} -->
		<p class="has-text-align-center ag-eyebrow has-brand-600-color has-text-color"><?php esc_html_e( 'Studi Kasus Unggulan', 'aksara-global' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"center","level":2} -->
		<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Dampak Nyata yang Kami Ciptakan', 'aksara-global' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:aksara-global/case-studies-grid {"postsPerPage":<?php echo (int) $per_page; ?>,"columns":3,"showFilters":<?php echo $show_filters; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>,"align":"wide"} /-->
</section>
<!-- /wp:group -->
