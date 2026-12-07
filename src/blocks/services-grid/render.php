<?php
/**
 * Server-side render for aksara-global/services-grid dynamic block.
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

$posts_per_page  = min( 24, max( 1, absint( $attributes['postsPerPage'] ?? 6 ) ) );
$columns         = min( 4, max( 1, absint( $attributes['columns'] ?? 3 ) ) );
$order           = ( isset( $attributes['order'] ) && 'DESC' === strtoupper( (string) $attributes['order'] ) ) ? 'DESC' : 'ASC';
$show_icon       = isset( $attributes['showIcon'] ) ? (bool) $attributes['showIcon'] : true;
$read_more_label = isset( $attributes['readMoreLabel'] ) && '' !== trim( (string) $attributes['readMoreLabel'] )
	? sanitize_text_field( (string) $attributes['readMoreLabel'] )
	: __( 'Selengkapnya →', 'aksara-global' );

$services_query = new WP_Query(
	array(
		'post_type'      => 'ag_service',
		'post_status'    => 'publish',
		'posts_per_page' => $posts_per_page,
		'orderby'        => 'date',
		'order'          => $order,
		'no_found_rows'  => true,
	)
);

$icon_paths = array(
	'chart'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
	'code'   => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
	'shield' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
	'leaf'   => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z',
);

$wrapper_attributes = get_block_wrapper_attributes();
?>
<div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $services_query->have_posts() ) : ?>
		<div class="ag-services-block__grid" style="--ag-grid-cols: <?php echo esc_attr( (string) $columns ); ?>;">
			<?php
			while ( $services_query->have_posts() ) :
				$services_query->the_post();
				$icon_key  = sanitize_key( (string) get_post_meta( get_the_ID(), '_ag_service_icon', true ) );
				$icon_path = $icon_paths[ $icon_key ] ?? $icon_paths['chart'];
				?>
				<article class="ag-card">
					<?php if ( $show_icon ) : ?>
						<div class="ag-card__icon" aria-hidden="true">
							<svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" focusable="false">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo esc_attr( $icon_path ); ?>" />
							</svg>
						</div>
					<?php endif; ?>

					<h3 class="ag-card__title">
						<a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
					</h3>

					<p class="ag-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

					<a href="<?php echo esc_url( get_permalink() ); ?>" class="ag-card__link">
						<?php echo esc_html( $read_more_label ); ?>
					</a>
				</article>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	<?php else : ?>
		<p><?php esc_html_e( 'Belum ada layanan yang tersedia. Silakan tambahkan Layanan atau jalankan Impor Demo.', 'aksara-global' ); ?></p>
	<?php endif; ?>
</div>
