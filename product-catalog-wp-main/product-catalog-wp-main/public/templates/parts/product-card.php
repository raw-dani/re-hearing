<?php
/**
 * Product Card Template Part
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$product_id = get_the_ID();
$tipe_pompa = Rejaton_Catalog_Product_Meta::get_meta( $product_id, 'tipe_pompa', '' );
$debit      = Rejaton_Catalog_Product_Meta::get_meta( $product_id, 'debit', '' );
$head_min   = Rejaton_Catalog_Product_Meta::get_meta( $product_id, 'head_min', '' );
$head_max   = Rejaton_Catalog_Product_Meta::get_meta( $product_id, 'head_max', '' );
$daya_panel = Rejaton_Catalog_Product_Meta::get_meta( $product_id, 'daya_panel_surya', '' );
$featured   = Rejaton_Catalog_Product_Meta::get_meta( $product_id, 'featured', '0' );

$head_range = rejaton_format_head_range( $head_min, $head_max, 'm' );
$cats       = get_the_terms( $product_id, 'rejaton_product_cat' );
?>

<article class="rj-product-card" id="product-<?php echo esc_attr( $product_id ); ?>">
	<div class="rj-card-media">
		<?php if ( '1' === $featured ) : ?>
			<span class="rj-badge-featured"><?php esc_html_e( 'Unggulan', 'rejaton-product-catalog' ); ?></span>
		<?php endif; ?>

		<a href="<?php the_permalink(); ?>" class="rj-card-img-link">
			<?php
			$thumb_id = get_post_thumbnail_id( $product_id );
			if ( $thumb_id ) {
				echo wp_get_attachment_image(
					$thumb_id,
					'medium_large',
					false,
					array(
						'class'    => 'rj-product-thumbnail-img',
						'alt'      => esc_attr( get_the_title() ),
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
			} else {
				?>
				<div class="rj-no-thumb">
					<span class="dashicons dashicons-camera"></span>
					<span><?php esc_html_e( 'Foto Produk', 'rejaton-product-catalog' ); ?></span>
				</div>
			<?php } ?>
		</a>
	</div>

	<div class="rj-card-body">
		<?php if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) : ?>
			<div class="rj-card-category">
				<a href="<?php echo esc_url( get_term_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a>
			</div>
		<?php endif; ?>

		<div class="rj-card-header-info">
			<h3 class="rj-card-title">
				<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
			</h3>

			<?php if ( has_excerpt() ) : ?>
				<div class="rj-card-excerpt">
					<?php echo esc_html( wp_trim_words( get_the_excerpt(), 14 ) ); ?>
				</div>
			<?php endif; ?>
		</div>

		<!-- Hearing Aid specs quick chips -->
		<div class="rj-card-specs">
			<?php
			$merek_produk        = rejaton_get_field_value( $product_id, 'merek_produk' );
			$kelas_produk        = rejaton_get_field_value( $product_id, 'kelas_produk' );
			$jenis_perangkat     = rejaton_get_field_value( $product_id, 'jenis_perangkat' );
			$tingkat_pendengaran = rejaton_get_field_value( $product_id, 'tingkat_pendengaran' );
			?>
			<?php if ( ! empty( $merek_produk ) ) : ?>
				<div class="rj-spec-chip" title="Merek">
					<span class="rj-chip-icon dashicons dashicons-awards"></span>
					<span class="rj-chip-text"><?php echo esc_html( $merek_produk ); ?></span>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $kelas_produk ) ) : ?>
				<div class="rj-spec-chip" title="Kelas Produk">
					<span class="rj-chip-icon dashicons dashicons-tag"></span>
					<span class="rj-chip-text"><?php echo esc_html( $kelas_produk ); ?></span>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $jenis_perangkat ) ) : ?>
				<div class="rj-spec-chip" title="Jenis &amp; Model">
					<span class="rj-chip-icon dashicons dashicons-admin-generic"></span>
					<span class="rj-chip-text"><?php echo esc_html( $jenis_perangkat ); ?></span>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $tingkat_pendengaran ) ) : ?>
				<div class="rj-spec-chip" title="Tingkat Kebutuhan">
					<span class="rj-chip-icon dashicons dashicons-controls-volumeon"></span>
					<span class="rj-chip-text"><?php echo esc_html( $tingkat_pendengaran ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php
	$compare_specs = array(
		'Merek'       => rejaton_get_field_value( $product_id, 'merek_produk' ),
		'Kelas'       => rejaton_get_field_value( $product_id, 'kelas_produk' ),
		'Jenis Model' => rejaton_get_field_value( $product_id, 'jenis_perangkat' ),
		'Kebutuhan'   => rejaton_get_field_value( $product_id, 'tingkat_pendengaran' ),
		'Fitur'       => rejaton_get_field_value( $product_id, 'fitur_unggulan' ),
		'Baterai'     => rejaton_get_field_value( $product_id, 'jenis_baterai' ),
		'Bluetooth'   => rejaton_get_field_value( $product_id, 'kompatibilitas_bluetooth' ),
		'Garansi'     => rejaton_get_field_value( $product_id, 'garansi' ),
	);
	?>
	<div class="rj-card-footer" style="display:flex; flex-direction:column; gap:8px;">
		<a href="<?php the_permalink(); ?>" class="rj-btn rj-btn-outline rj-btn-block">
			<?php esc_html_e( 'Lihat Spesifikasi Detail', 'rejaton-product-catalog' ); ?> &rarr;
		</a>
		<button type="button"
			class="rj-btn rj-btn-compare rj-btn-block"
			data-compare-id="<?php echo esc_attr( $post_id ); ?>"
			data-compare-title="<?php echo esc_attr( get_the_title() ); ?>"
			data-compare-url="<?php echo esc_url( get_permalink() ); ?>"
			data-compare-specs="<?php echo esc_attr( wp_json_encode( $compare_specs ) ); ?>">
			+ <?php esc_html_e( 'Bandingkan Produk', 'rejaton-product-catalog' ); ?>
		</button>
	</div>
</article>
