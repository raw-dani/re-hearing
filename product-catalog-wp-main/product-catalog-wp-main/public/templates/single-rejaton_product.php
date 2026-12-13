<?php
/**
 * Single Product Detail Template for Rejaton Product Catalog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$product_id = get_the_ID();
$merek_produk        = Rejaton_Catalog_Product_Meta::get_meta( $product_id, 'merek_produk', '' );
$kelas_produk        = Rejaton_Catalog_Product_Meta::get_meta( $product_id, 'kelas_produk', '' );
$jenis_perangkat     = Rejaton_Catalog_Product_Meta::get_meta( $product_id, 'jenis_perangkat', '' );
$tingkat_pendengaran = Rejaton_Catalog_Product_Meta::get_meta( $product_id, 'tingkat_pendengaran', '' );

$gallery_ids = Rejaton_Catalog_Product_Meta::get_gallery_ids( $product_id );
$main_thumb  = get_post_thumbnail_id( $product_id );
if ( $main_thumb && ! in_array( $main_thumb, $gallery_ids ) ) {
	array_unshift( $gallery_ids, $main_thumb );
}

$cta_label = rejaton_get_option( 'cta_text', 'Konsultasikan via WhatsApp' );
$wa_url    = rejaton_get_whatsapp_url( $product_id );

// Rendered description from dynamic template
$rendered_desc = Rejaton_Catalog_Template_Renderer::render( $product_id );

// Get spec table fields configured in settings
$spec_keys = rejaton_get_option( 'spec_table_fields', array( 'tipe_pompa', 'debit', 'rentang_head', 'daya_panel_surya', 'debit_m3_jam' ) );
$resolved_values = Rejaton_Catalog_Product_Meta::get_resolved_values( $product_id );
$all_fields      = Rejaton_Catalog_Field_Registry::get_all_fields();
?>

<div class="rj-detail-wrapper">
	<!-- Breadcrumbs with Schema.org Microdata -->
	<nav class="rj-breadcrumbs" aria-label="Breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">
		<span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" itemprop="item"><span itemprop="name"><?php esc_html_e( 'Beranda', 'rejaton-product-catalog' ); ?></span></a>
			<meta itemprop="position" content="1" />
		</span>
		<span class="rj-sep">&rsaquo;</span>
		<span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'rejaton_product' ) ); ?>" itemprop="item"><span itemprop="name"><?php esc_html_e( 'Katalog Produk', 'rejaton-product-catalog' ); ?></span></a>
			<meta itemprop="position" content="2" />
		</span>
		<span class="rj-sep">&rsaquo;</span>
		<span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
			<span class="rj-current" itemprop="name"><?php the_title(); ?></span>
			<meta itemprop="position" content="3" />
		</span>
	</nav>

	<div class="rj-detail-main">
		<!-- Left: Media & Gallery -->
		<div class="rj-detail-gallery-col">
			<div class="rj-gallery-main-view">
				<?php if ( ! empty( $gallery_ids ) ) :
					$main_img_id = $gallery_ids[0];
					echo wp_get_attachment_image(
						$main_img_id,
						'large',
						false,
						array(
							'id'            => 'rj-main-photo',
							'alt'           => esc_attr( get_the_title() ),
							'decoding'      => 'async',
							'fetchpriority' => 'high',
						)
					);
				else : ?>
					<div class="rj-no-thumb-detail">
						<span class="dashicons dashicons-camera" style="font-size:48px; width:48px; height:48px;"></span>
						<p><?php esc_html_e( 'Foto Produk RE Hearing Solutions', 'rejaton-product-catalog' ); ?></p>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( count( $gallery_ids ) > 1 ) : ?>
				<div class="rj-gallery-thumbs">
					<?php foreach ( $gallery_ids as $idx => $gid ) :
						$large_src    = wp_get_attachment_image_url( $gid, 'large' );
						$large_srcset = wp_get_attachment_image_srcset( $gid, 'large' );
						if ( empty( $large_src ) ) {
							$large_src = wp_get_attachment_url( $gid );
						}
						?>
						<button type="button" class="rj-thumb-item<?php if ( 0 === $idx ) echo ' active'; ?>" data-large="<?php echo esc_url( $large_src ); ?>" data-srcset="<?php echo esc_attr( $large_srcset ? $large_srcset : '' ); ?>" aria-label="<?php printf( esc_attr__( 'Foto produk %d', 'rejaton-product-catalog' ), $idx + 1 ); ?>">
							<?php
							echo wp_get_attachment_image(
								$gid,
								'thumbnail',
								false,
								array(
									'alt'      => esc_attr( get_the_title() . ' thumbnail ' . ( $idx + 1 ) ),
									'loading'  => 'lazy',
									'decoding' => 'async',
								)
							);
							?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<!-- Right: Product Overview & CTA -->
		<div class="rj-detail-info-col">
			<h1 class="rj-product-title"><?php the_title(); ?></h1>

			<?php if ( has_excerpt() ) : ?>
				<div class="rj-product-summary">
					<?php the_excerpt(); ?>
				</div>
			<?php endif; ?>

			<!-- Quick Spec Highlights Card -->
			<div class="rj-highlight-specs">
				<?php if ( ! empty( $merek_produk ) ) : ?>
					<div class="rj-highlight-item">
						<div class="rj-hl-label"><?php esc_html_e( 'Merek', 'rejaton-product-catalog' ); ?></div>
						<div class="rj-hl-val"><?php echo esc_html( $merek_produk ); ?></div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $kelas_produk ) ) : ?>
					<div class="rj-highlight-item">
						<div class="rj-hl-label"><?php esc_html_e( 'Kelas Produk', 'rejaton-product-catalog' ); ?></div>
						<div class="rj-hl-val"><?php echo esc_html( $kelas_produk ); ?></div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $jenis_perangkat ) ) : ?>
					<div class="rj-highlight-item">
						<div class="rj-hl-label"><?php esc_html_e( 'Jenis &amp; Model', 'rejaton-product-catalog' ); ?></div>
						<div class="rj-hl-val"><?php echo esc_html( $jenis_perangkat ); ?></div>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $tingkat_pendengaran ) ) : ?>
					<div class="rj-highlight-item">
						<div class="rj-hl-label"><?php esc_html_e( 'Tingkat Kebutuhan', 'rejaton-product-catalog' ); ?></div>
						<div class="rj-hl-val"><?php echo esc_html( $tingkat_pendengaran ); ?></div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Consultation WhatsApp CTA Button -->
			<?php if ( ! empty( $wa_url ) ) : ?>
				<div class="rj-cta-action-area">
					<a href="<?php echo esc_url( $wa_url ); ?>" class="rj-btn rj-btn-whatsapp rj-btn-lg" target="_blank" rel="noopener noreferrer">
						<span class="dashicons dashicons-format-chat" style="vertical-align:text-bottom;"></span>
						<?php echo esc_html( $cta_label ); ?>
					</a>
					<p class="rj-cta-note"><?php esc_html_e( 'Dapatkan konsultasi gratis mengenai kecocokan perangkat, kebutuhan pendengaran, dan jadwal uji coba dari tim RE Hearing Solutions.', 'rejaton-product-catalog' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<!-- Bottom Section: Dynamic Rendered Description -->
	<div class="rj-detail-tabs-section">
		<div class="rj-section-block">
			<h2 class="rj-section-title"><?php esc_html_e( 'Deskripsi &amp; Spesifikasi Lengkap', 'rejaton-product-catalog' ); ?></h2>
			<div class="rj-rendered-description">
				<?php echo $rendered_desc; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>

		<div class="rj-section-block" style="margin-top:24px; background:#f3faf5; border:1px solid #d7e8dc; border-radius:12px; padding:24px;">
			<h2 class="rj-section-title" style="color:#063b1f; margin-top:0;"><?php esc_html_e( 'Apakah Produk Ini Cocok untuk Saya?', 'rejaton-product-catalog' ); ?></h2>
			<p style="margin:0 0 14px; color:#1a2920;">
				<?php esc_html_e( 'Spesifikasi teknis bukan satu-satunya penentu kecocokan medis. Setiap telinga dan profil gangguan pendengaran bersifat unik. Konsultasikan kebutuhan Anda dengan tim kami atau jadwalkan pemeriksaan pendengaran agar Anda mendapatkan perangkat yang paling nyaman dan tepat guna.', 'rejaton-product-catalog' ); ?>
			</p>
			<?php if ( ! empty( $wa_url ) ) : ?>
				<a href="<?php echo esc_url( $wa_url ); ?>" class="rj-btn rj-btn-whatsapp" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Konsultasikan Kecocokan Produk Ini', 'rejaton-product-catalog' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</div>

<?php
get_footer();
