<?php
/**
 * Title: Footer Utama Aksara Global
 * Slug: aksara-global/footer-main
 * Categories: aksara-global
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"navy-950","textColor":"slate-400","className":"ag-footer","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ag-footer has-slate-400-color has-navy-950-background-color has-text-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"blockGap":"0.65rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"className":"ag-brand-badge ag-brand-badge\u002d\u002dfooter"} -->
				<p class="ag-brand-badge ag-brand-badge--footer">A</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"style":{"typography":{"fontWeight":"800"}},"textColor":"white","fontSize":"lg"} -->
				<p class="has-white-color has-text-color has-lg-font-size" style="font-weight:800"><?php esc_html_e( 'AKSARA GLOBAL', 'aksara-global' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"fontSize":"sm"} -->
			<p class="has-sm-font-size"><?php esc_html_e( 'Mitra konsultasi manajemen, transformasi digital, dan tata kelola korporasi terpercaya di Indonesia.', 'aksara-global' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":4,"textColor":"white"} -->
			<h4 class="wp-block-heading has-white-color has-text-color"><?php esc_html_e( 'Perusahaan', 'aksara-global' ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"0.65rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Tentang Kami', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Jajaran Direksi', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/jajaran-direksi/' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Tata Kelola (GCG)', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/tata-kelola-gcg/' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Karir', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/karir/' ) ); ?>","kind":"custom"} /-->
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":4,"textColor":"white"} -->
			<h4 class="wp-block-heading has-white-color has-text-color"><?php esc_html_e( 'Layanan', 'aksara-global' ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"0.65rem"}},"layout":{"type":"flex","orientation":"vertical"}} -->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Strategi Bisnis', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/layanan-detail/strategi-transformasi-bisnis/' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Transformasi Digital', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/layanan-detail/teknologi-infrastruktur-it/' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Manajemen Risiko', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/layanan-detail/manajemen-risiko-audit/' ) ); ?>","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Konsultasi ESG', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/layanan-detail/konsultasi-esg/' ) ); ?>","kind":"custom"} /-->
			<!-- /wp:navigation -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":4,"textColor":"white"} -->
			<h4 class="wp-block-heading has-white-color has-text-color"><?php esc_html_e( 'Kantor Pusat', 'aksara-global' ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"sm"} -->
			<p class="has-sm-font-size"><?php esc_html_e( 'Menara Aksara, Lt. 22', 'aksara-global' ); ?><br><?php esc_html_e( 'Jl. Jend. Sudirman Kav. 52-53', 'aksara-global' ); ?><br><?php esc_html_e( 'Jakarta Selatan 12190, Indonesia', 'aksara-global' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"white","fontSize":"sm"} -->
			<p class="has-white-color has-text-color has-sm-font-size" style="font-weight:600"><a href="tel:+622150889000">(021) 5088-9000</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:separator {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"}}},"backgroundColor":"navy-800","className":"is-style-wide"} -->
	<hr class="wp-block-separator alignwide has-text-color has-navy-800-color has-alpha-channel-opacity has-navy-800-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--40)"/>
	<!-- /wp:separator -->

	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"textColor":"slate-500","fontSize":"xs"} -->
		<p class="has-slate-500-color has-text-color has-xs-font-size">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'PT Aksara Global Tbk. Hak Cipta Dilindungi.', 'aksara-global' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"fontSize":"xs"} -->
			<p class="has-xs-font-size"><a href="<?php echo esc_url( home_url( '/kebijakan-privasi/' ) ); ?>"><?php esc_html_e( 'Kebijakan Privasi', 'aksara-global' ); ?></a></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"xs"} -->
			<p class="has-xs-font-size"><a href="<?php echo esc_url( home_url( '/syarat-ketentuan/' ) ); ?>"><?php esc_html_e( 'Syarat & Ketentuan', 'aksara-global' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
