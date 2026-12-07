<?php
/**
 * Title: Header Utama Aksara Global
 * Slug: aksara-global/header-main
 * Categories: aksara-global
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0.625rem","bottom":"0.625rem"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"navy-950","textColor":"slate-300","className":"ag-topbar","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ag-topbar has-slate-300-color has-navy-950-background-color has-text-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:0.625rem;padding-bottom:0.625rem">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"fontSize":"xs"} -->
			<p class="has-xs-font-size"><a href="mailto:info@aksaraglobal.co.id">info@aksaraglobal.co.id</a></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"xs"} -->
			<p class="has-xs-font-size"><a href="tel:+622150889000">(021) 5088-9000</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"fontSize":"xs"} -->
			<p class="has-xs-font-size"><?php esc_html_e( 'Senin – Jumat: 08.30 – 17.30 WIB', 'aksara-global' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:html -->
			<div class="ag-topbar__lang" role="group" aria-label="<?php esc_attr_e( 'Pilih Bahasa', 'aksara-global' ); ?>">
				<button type="button" class="ag-lang-btn is-active" data-ag-lang="ID" aria-pressed="true">ID</button>
				<button type="button" class="ag-lang-btn" data-ag-lang="EN" aria-pressed="false">EN</button>
			</div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"1rem","bottom":"1rem"},"margin":{"top":"0px","bottom":"0px"}}},"backgroundColor":"white","className":"ag-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ag-header has-white-background-color has-background" style="margin-top:0px;margin-bottom:0px;padding-top:1rem;padding-bottom:1rem">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"ag-brand-badge"} -->
			<p class="ag-brand-badge">A</p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"style":{"spacing":{"blockGap":"0.15rem"}},"layout":{"type":"flex","orientation":"vertical","flexWrap":"nowrap"}} -->
			<div class="wp-block-group">
				<!-- wp:site-title {"level":0} /-->

				<!-- wp:paragraph {"textColor":"brand-600","className":"ag-brand__sub"} -->
				<p class="ag-brand__sub has-brand-600-color has-text-color"><?php esc_html_e( 'Global Holding', 'aksara-global' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:navigation {"style":{"spacing":{"blockGap":"2rem"}},"layout":{"type":"flex","justifyContent":"center","orientation":"horizontal"}} -->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Beranda', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/' ) ); ?>","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Tentang Kami', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Layanan', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/layanan/' ) ); ?>","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Portofolio', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/portofolio/' ) ); ?>","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Wawasan', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/wawasan/' ) ); ?>","kind":"custom"} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Hubungi Kami', 'aksara-global' ); ?>","url":"<?php echo esc_url( home_url( '/hubungi-kami/' ) ); ?>","kind":"custom","className":"ag-nav-contact-mobile"} /-->
		<!-- /wp:navigation -->

		<!-- wp:buttons {"className":"ag-header__cta"} -->
		<div class="wp-block-buttons ag-header__cta"><!-- wp:button {"className":"ag-btn\u002d\u002dsm ag-i18n-cta-contact"} -->
		<div class="wp-block-button ag-btn--sm ag-i18n-cta-contact"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/hubungi-kami/' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'aksara-global' ); ?></a></div>
		<!-- /wp:button --></div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
