<?php
/**
 * Server-side render for aksara-global/case-studies-grid interactive dynamic block.
 *
 * @package AksaraGlobal
 *
 * @var array<string, mixed> $attributes Block attributes.
 * @var string               $content    Block default content.
 * @var WP_Block             $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$posts_per_page = min( 24, max( 1, absint( $attributes['postsPerPage'] ?? 9 ) ) );
$columns        = min( 4, max( 1, absint( $attributes['columns'] ?? 3 ) ) );
$show_filters   = isset( $attributes['showFilters'] ) ? (bool) $attributes['showFilters'] : true;

$portfolio_query = new WP_Query(
	array(
		'post_type'      => 'ag_portfolio',
		'post_status'    => 'publish',
		'posts_per_page' => $posts_per_page,
		'no_found_rows'  => true,
	)
);

$sectors = array();
if ( $show_filters ) {
	$raw_terms = get_terms(
		array(
			'taxonomy'   => 'ag_sector',
			'hide_empty' => true,
			'number'     => 20,
		)
	);
	if ( ! is_wp_error( $raw_terms ) && is_array( $raw_terms ) ) {
		$sectors = $raw_terms;
	}
}

$wrapper_attributes = get_block_wrapper_attributes();
$context_attr       = wp_interactivity_data_wp_context(
	array(
		'activeSector' => 'all',
	)
);
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> data-wp-interactive="aksara-global/case-studies-grid" <?php echo $context_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $show_filters && ! empty( $sectors ) ) : ?>
		<div class="ag-filters" role="group" aria-label="<?php esc_attr_e( 'Filter Sektor Industri', 'aksara-global' ); ?>">
			<button
				type="button"
				class="ag-filter-btn is-active"
				data-sector="all"
				data-wp-on--click="actions.selectSector"
				data-wp-class--is-active="state.isActiveSector"
				data-wp-bind--aria-pressed="state.isActiveSector"
				aria-pressed="true"
			>
				<?php esc_html_e( 'Semua Sektor', 'aksara-global' ); ?>
			</button>

			<?php foreach ( $sectors as $sector_term ) : ?>
				<button
					type="button"
					class="ag-filter-btn"
					data-sector="<?php echo esc_attr( $sector_term->slug ); ?>"
					data-wp-on--click="actions.selectSector"
					data-wp-class--is-active="state.isActiveSector"
					data-wp-bind--aria-pressed="state.isActiveSector"
					aria-pressed="false"
				>
					<?php echo esc_html( $sector_term->name ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $portfolio_query->have_posts() ) : ?>
		<div class="ag-case-studies-block__grid" style="--ag-grid-cols: <?php echo esc_attr( (string) $columns ); ?>;">
			<?php
			while ( $portfolio_query->have_posts() ) :
				$portfolio_query->the_post();
				$client   = (string) get_post_meta( get_the_ID(), '_ag_client', true );
				$client   = '' !== $client ? $client : __( 'Klien Korporat', 'aksara-global' );
				$metric   = (string) get_post_meta( get_the_ID(), '_ag_metric', true );
				$metric   = '' !== $metric ? $metric : __( 'Berhasil', 'aksara-global' );
				$img_url  = get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: (string) get_post_meta( get_the_ID(), '_ag_image_url', true );
				$terms    = get_the_terms( get_the_ID(), 'ag_sector' );
				$sec_name = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : __( 'Korporasi', 'aksara-global' );
				$slugs    = ( $terms && ! is_wp_error( $terms ) ) ? wp_list_pluck( $terms, 'slug' ) : array( 'umum' );
				?>
				<article
					class="ag-case"
					data-sectors="<?php echo esc_attr( implode( ',', $slugs ) ); ?>"
					data-wp-bind--hidden="state.isCardHidden"
				>
					<div class="ag-case__img">
						<?php if ( $img_url ) : ?>
							<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" />
						<?php endif; ?>
					</div>
					<div class="ag-case__body">
						<span class="ag-case__eyebrow"><?php echo esc_html( $sec_name ); ?></span>
						<h3 class="ag-case__title">
							<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
						</h3>
						<p class="ag-case__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						<div class="ag-case__footer">
							<span><?php echo esc_html( $client ); ?></span>
							<span class="ag-metric-badge"><?php echo esc_html( $metric ); ?></span>
						</div>
					</div>
				</article>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	<?php else : ?>
		<p><?php esc_html_e( 'Belum ada studi kasus yang dipublikasikan.', 'aksara-global' ); ?></p>
	<?php endif; ?>
</div>
