<?php
/**
 * Title: Seksi Tentang Kami
 * Slug: aksara-global/about-section
 * Categories: aksara-global
 *
 * @package AksaraGlobal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!-- wp:group {"tagName":"section","align":"full","anchor":"tentang","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0px","bottom":"0px"}}},"layout":{"type":"constrained"}} -->
<section id="tentang" class="wp-block-group alignfull" style="margin-top:0px;margin-bottom:0px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:group {"className":"ag-about-media","layout":{"type":"default"}} -->
			<div class="wp-block-group ag-about-media">
				<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
				<figure class="wp-block-image size-large"><img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&amp;fit=crop&amp;w=900&amp;q=80" alt="<?php esc_attr_e( 'Tim Eksekutif Berdiskusi', 'aksara-global' ); ?>"/></figure>
				<!-- /wp:image -->

				<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}}},"backgroundColor":"navy-900","textColor":"white","className":"ag-about-stat","layout":{"type":"default"}} -->
				<div class="wp-block-group ag-about-stat has-white-color has-navy-900-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
					<!-- wp:paragraph {"style":{"typography":{"fontWeight":"800"}},"textColor":"amber-400","fontSize":"3-xl"} -->
					<p class="has-amber-400-color has-text-color has-3-xl-font-size" style="font-weight:800"><?php esc_html_e( 'Rp 4,2 T+', 'aksara-global' ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"textColor":"slate-300","fontSize":"sm"} -->
					<p class="has-slate-300-color has-text-color has-sm-font-size"><?php esc_html_e( 'Total nilai proyek strategis yang telah kami dampingi secara nasional.', 'aksara-global' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:paragraph {"textColor":"brand-600","className":"ag-eyebrow"} -->
			<p class="ag-eyebrow has-brand-600-color has-text-color"><?php esc_html_e( 'Tentang Perusahaan', 'aksara-global' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Menghadirkan Solusi Terukur Melalui Pendekatan Berbasis Data', 'aksara-global' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"textColor":"slate-600"} -->
			<p class="has-slate-600-color has-text-color"><?php esc_html_e( 'Aksara Global hadir sebagai mitra strategis jangka panjang bagi jajaran direksi dan pemangku kepentingan. Kami memadukan pemahaman mendalam terhadap pasar lokal dengan metodologi bisnis internasional.', 'aksara-global' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"ag-checklist-native"} -->
			<ul class="wp-block-list ag-checklist-native">
				<!-- wp:list-item -->
				<li><?php esc_html_e( 'Tim konsultan senior lintas industri (Energi, Perbankan, Manufaktur).', 'aksara-global' ); ?></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><?php esc_html_e( 'Tata kelola perusahaan yang transparan (Good Corporate Governance).', 'aksara-global' ); ?></li>
				<!-- /wp:list-item -->

				<!-- wp:list-item -->
				<li><?php esc_html_e( 'Komitmen penuh pada keberlanjutan lingkungan dan sosial (ESG).', 'aksara-global' ); ?></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->

			<!-- wp:paragraph {"className":"ag-link-underline"} -->
			<p class="ag-link-underline"><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>"><?php esc_html_e( 'Pelajari Profil Lengkap Perusahaan →', 'aksara-global' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
