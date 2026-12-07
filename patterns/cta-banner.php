<?php
/**
 * Title: CTA Banner Konsultasi & Company Profile
 * Slug: aksara-global/cta-banner
 * Categories: aksara-global
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"kontak","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"constrained"}} -->
<section id="kontak" class="wp-block-group alignfull" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|60"}},"border":{"radius":"1.5rem"}},"backgroundColor":"navy-900","textColor":"white","className":"ag-cta-box","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide ag-cta-box has-white-color has-navy-900-background-color has-text-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--60)">
		<!-- wp:group {"layout":{"type":"constrained","contentSize":"620px"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"level":2,"textColor":"white"} -->
			<h2 class="wp-block-heading has-white-color has-text-color"><?php esc_html_e( 'Siap Membawa Perusahaan Anda ke Level Berikutnya?', 'aksara-global' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"slate-300"} -->
			<p class="has-slate-300-color has-text-color"><?php esc_html_e( 'Diskusikan kebutuhan strategis perusahaan Anda bersama tim konsultan senior kami secara rahasia dan tanpa kewajiban awal.', 'aksara-global' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons"><!-- wp:button {"className":"ag-trigger-consultation"} -->
		<div class="wp-block-button ag-trigger-consultation"><a class="wp-block-button__link wp-element-button" href="#konsultasi-korporasi"><?php esc_html_e( 'Hubungi Tim Kami', 'aksara-global' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"ag-btn\u002d\u002dwhite"} -->
		<div class="wp-block-button ag-btn--white"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( add_query_arg( 'ag_download_profile', '1', home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Unduh Company Profile (PDF)', 'aksara-global' ); ?></a></div>
		<!-- /wp:button --></div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
