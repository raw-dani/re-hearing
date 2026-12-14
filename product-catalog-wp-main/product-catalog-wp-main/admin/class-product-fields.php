<?php
/**
 * Product Meta Boxes and Fields Handler for Classic Editor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rejaton_Catalog_Product_Fields {

	public function init() {
		add_action( 'add_meta_boxes', array( $this, 'register_meta_boxes' ) );
		add_action( 'save_post_rejaton_product', array( $this, 'save_product_fields' ), 10, 2 );
	}

	public function register_meta_boxes() {
		// Meta Box: Data Teknis & Atribut Produk
		add_meta_box(
			'rejaton_technical_fields',
			__( 'Spesifikasi & Data Teknis Alat Bantu Dengar', 'rejaton-product-catalog' ),
			array( $this, 'render_technical_box' ),
			'rejaton_product',
			'normal',
			'high'
		);

		// Meta Box: Galeri Foto Produk
		add_meta_box(
			'rejaton_product_gallery',
			__( 'Galeri Foto Produk', 'rejaton-product-catalog' ),
			array( $this, 'render_gallery_box' ),
			'rejaton_product',
			'normal',
			'default'
		);

		// Meta Box: Template Deskripsi & Preview
		add_meta_box(
			'rejaton_product_template_box',
			__( 'Template Deskripsi & Live Preview', 'rejaton-product-catalog' ),
			array( $this, 'render_template_box' ),
			'rejaton_product',
			'normal',
			'default'
		);

		// Meta Box: Opsi Tambahan (Featured, CTA)
		add_meta_box(
			'rejaton_product_options_box',
			__( 'Opsi Produk', 'rejaton-product-catalog' ),
			array( $this, 'render_options_sidebox' ),
			'rejaton_product',
			'side',
			'default'
		);
	}

	public function render_technical_box( $post ) {
		wp_nonce_field( 'rejaton_save_product_meta', 'rejaton_product_meta_nonce' );

		$ha_fields = array(
			'merek_produk'             => array( 'label' => 'Merek Produk', 'placeholder' => 'Contoh: RE Hearing / Phonak / Signia', 'token' => '[Merek Produk]' ),
			'kelas_produk'             => array( 'label' => 'Kelas Produk', 'placeholder' => 'Basic / Standard / Premium', 'token' => '[Kelas Produk]' ),
			'jenis_perangkat'          => array( 'label' => 'Jenis & Model Perangkat', 'placeholder' => 'Contoh: BTE, RIC, ITE, CIC, Rechargeable', 'token' => '[Jenis Perangkat]' ),
			'tingkat_pendengaran'      => array( 'label' => 'Tingkat Kebutuhan Pendengaran', 'placeholder' => 'Contoh: Ringan, Sedang, Berat', 'token' => '[Tingkat Pendengaran]' ),
			'fitur_unggulan'           => array( 'label' => 'Fitur Unggulan', 'placeholder' => 'Contoh: Bluetooth, Rechargeable, Noise Reduction', 'token' => '[Fitur Unggulan]' ),
			'jenis_baterai'            => array( 'label' => 'Baterai / Pengisian Daya', 'placeholder' => 'Contoh: Rechargeable 24 Jam / Baterai 312', 'token' => '[Jenis Baterai]' ),
			'kompatibilitas_bluetooth' => array( 'label' => 'Kompatibilitas Bluetooth', 'placeholder' => 'Contoh: Android & iOS', 'token' => '[Kompatibilitas Bluetooth]' ),
			'isi_paket'                => array( 'label' => 'Isi Paket Pembelian', 'placeholder' => 'Contoh: Unit, Charging Case, Eartips, Kartu Garansi', 'token' => '[Isi Paket]' ),
			'garansi'                  => array( 'label' => 'Garansi Resmi', 'placeholder' => 'Contoh: 2 Tahun Garansi Resmi', 'token' => '[Garansi]' ),
			'ketersediaan'             => array( 'label' => 'Ketersediaan Produk', 'placeholder' => 'Contoh: Tersedia (Ready Stock)', 'token' => '[Ketersediaan]' ),
		);
		$custom_defs = Rejaton_Catalog_Field_Registry::get_custom_fields();
		?>
		<div class="rj-meta-grid">
			<?php foreach ( $ha_fields as $fkey => $finfo ) :
				$fval = Rejaton_Catalog_Product_Meta::get_meta( $post->ID, $fkey, '' );
				?>
				<div class="rj-meta-row">
					<label for="rj_<?php echo esc_attr( $fkey ); ?>"><strong><?php echo esc_html( $finfo['label'] ); ?>:</strong></label>
					<input type="text" name="rj_<?php echo esc_attr( $fkey ); ?>" id="rj_<?php echo esc_attr( $fkey ); ?>" value="<?php echo esc_attr( $fval ); ?>" class="regular-text" placeholder="<?php echo esc_attr( $finfo['placeholder'] ); ?>" />
					<span class="description"><?php echo esc_html( 'Digunakan pada token ' . $finfo['token'] ); ?></span>
				</div>
			<?php endforeach; ?>

			<?php if ( ! empty( $custom_defs ) ) : ?>
				<hr style="margin:16px 0; border:0; border-top:1px solid #ddd;" />
				<h4 style="margin:10px 0;"><?php esc_html_e( 'Atribut Tambahan (Custom Fields)', 'rejaton-product-catalog' ); ?></h4>
				<?php foreach ( $custom_defs as $ckey => $cdef ) :
					$val = Rejaton_Catalog_Product_Meta::get_meta( $post->ID, 'custom_' . $ckey, '' );
					?>
					<div class="rj-meta-row">
						<label for="rj_custom_<?php echo esc_attr( $ckey ); ?>"><strong><?php echo esc_html( $cdef['label'] ); ?>:</strong></label>
						<?php if ( 'textarea' === $cdef['type'] ) : ?>
							<textarea name="rj_custom[<?php echo esc_attr( $ckey ); ?>]" id="rj_custom_<?php echo esc_attr( $ckey ); ?>" rows="3" class="large-text"><?php echo esc_textarea( $val ); ?></textarea>
						<?php elseif ( 'select' === $cdef['type'] ) :
							$options = isset( $cdef['options'] ) ? (array) $cdef['options'] : array();
							?>
							<select name="rj_custom[<?php echo esc_attr( $ckey ); ?>]" id="rj_custom_<?php echo esc_attr( $ckey ); ?>">
								<option value="">-- <?php esc_html_e( 'Pilih', 'rejaton-product-catalog' ); ?> --</option>
								<?php foreach ( $options as $opt ) : ?>
									<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $val, $opt ); ?>><?php echo esc_html( $opt ); ?></option>
								<?php endforeach; ?>
							</select>
						<?php elseif ( 'number' === $cdef['type'] ) : ?>
							<input type="number" step="any" name="rj_custom[<?php echo esc_attr( $ckey ); ?>]" id="rj_custom_<?php echo esc_attr( $ckey ); ?>" value="<?php echo esc_attr( $val ); ?>" class="small-text" />
							<?php if ( ! empty( $cdef['unit'] ) ) echo ' <span>' . esc_html( $cdef['unit'] ) . '</span>'; ?>
						<?php else : ?>
							<input type="text" name="rj_custom[<?php echo esc_attr( $ckey ); ?>]" id="rj_custom_<?php echo esc_attr( $ckey ); ?>" value="<?php echo esc_attr( $val ); ?>" class="regular-text" />
						<?php endif; ?>
						<?php if ( ! empty( $cdef['token'] ) ) : ?>
							<span class="description"><?php printf( esc_html__( 'Token: %s', 'rejaton-product-catalog' ), esc_html( $cdef['token'] ) ); ?></span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
		<?php
	}

	public function render_gallery_box( $post ) {
		$gallery_ids = Rejaton_Catalog_Product_Meta::get_gallery_ids( $post->ID );
		?>
		<div class="rj-gallery-wrapper">
			<input type="hidden" name="rj_product_gallery" id="rj_product_gallery_input" value="<?php echo esc_attr( implode( ',', $gallery_ids ) ); ?>" />
			<div id="rj_gallery_container" class="rj-gallery-grid">
				<?php foreach ( $gallery_ids as $img_id ) :
					$thumb = wp_get_attachment_image_url( $img_id, 'thumbnail' );
					if ( $thumb ) : ?>
						<div class="rj-gallery-item" data-id="<?php echo esc_attr( $img_id ); ?>">
							<img src="<?php echo esc_url( $thumb ); ?>" alt="" />
							<button type="button" class="rj-gallery-remove">&times;</button>
						</div>
					<?php endif;
				endforeach; ?>
			</div>
			<p>
				<button type="button" class="button rj-add-gallery-images" id="rj_add_gallery_btn">
					<span class="dashicons dashicons-format-gallery" style="vertical-align:text-top;"></span>
					<?php esc_html_e( 'Kelola / Tambah Foto Galeri', 'rejaton-product-catalog' ); ?>
				</button>
			</p>
			<span class="description"><?php esc_html_e( 'Pilih beberapa foto dari Media Library untuk ditampilkan sebagai galeri di halaman detail produk.', 'rejaton-product-catalog' ); ?></span>
		</div>
		<?php
	}

	public function render_template_box( $post ) {
		$all_templates = Rejaton_Catalog_Template_Repository::get_all_templates();
		$chosen_template_id = (int) Rejaton_Catalog_Product_Meta::get_meta( $post->ID, 'template_id', 0 );
		$default_id = (int) get_option( Rejaton_Catalog_Template_Repository::DEFAULT_TEMPLATE_OPTION, 0 );

		// Render current preview
		$preview_html = Rejaton_Catalog_Template_Renderer::render( $post->ID, $chosen_template_id ? $chosen_template_id : $default_id, true );
		?>
		<div class="rj-template-selector-bar">
			<?php $disable_template = Rejaton_Catalog_Product_Meta::get_meta( $post->ID, 'disable_template', '1' ); ?>
			<p style="margin:0 0 12px;">
				<label for="rj_disable_template" style="display:inline-flex; align-items:center; gap:8px; font-weight:600; color:#063b1f;">
					<input type="checkbox" name="rj_disable_template" id="rj_disable_template" value="1" <?php checked( $disable_template, '1' ); ?> />
					<?php esc_html_e( 'Nonaktifkan Template (Gunakan Deskripsi Full Custom dari Editor Produk)', 'rejaton-product-catalog' ); ?>
				</label>
			</p>
			<label for="rj_template_id"><strong><?php esc_html_e( 'Pilih Template Deskripsi:', 'rejaton-product-catalog' ); ?></strong></label>
			<select name="rj_template_id" id="rj_template_id">
				<option value="0" <?php selected( $chosen_template_id, 0 ); ?>>
					<?php esc_html_e( 'Gunakan Template Default Global', 'rejaton-product-catalog' ); ?>
				</option>
				<?php foreach ( $all_templates as $tpl ) : ?>
					<option value="<?php echo esc_attr( $tpl->ID ); ?>" <?php selected( $chosen_template_id, $tpl->ID ); ?>>
						<?php echo esc_html( $tpl->post_title ); ?> <?php if ( $tpl->ID === $default_id ) echo ' (Default)'; ?>
					</option>
				<?php endforeach; ?>
			</select>
			<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=rejaton_template' ) ); ?>" class="button button-primary" target="_blank" style="margin-left:8px;">
				<span class="dashicons dashicons-plus-alt2" style="vertical-align:text-bottom; margin-right:2px;"></span>
				<?php esc_html_e( 'Buat Template Baru', 'rejaton-product-catalog' ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=rejaton_template' ) ); ?>" class="button button-secondary" target="_blank" style="margin-left:4px;">
				<?php esc_html_e( 'Semua Template', 'rejaton-product-catalog' ); ?>
			</a>
		</div>

		<div class="rj-preview-box">
			<h4 style="margin:12px 0 6px 0;"><?php esc_html_e( 'Live Preview Hasil Render Template:', 'rejaton-product-catalog' ); ?></h4>
			<div class="rj-preview-content" style="background:#fff; border:1px solid #ccd0d4; padding:16px 20px; border-radius:4px; max-height:350px; overflow-y:auto;">
				<?php echo $preview_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<p class="description"><?php esc_html_e( 'Deskripsi ini otomatis dirender dari template yang dipilih dan data teknis produk di atas. Anda tidak perlu mengetik ulang spesifikasi.', 'rejaton-product-catalog' ); ?></p>
		</div>
		<?php
	}

	public function render_options_sidebox( $post ) {
		$featured = Rejaton_Catalog_Product_Meta::get_meta( $post->ID, 'featured', '0' );
		?>
		<div class="rj-sidebox-row">
			<label>
				<input type="checkbox" name="rj_featured" value="1" <?php checked( $featured, '1' ); ?> />
				<strong><?php esc_html_e( 'Produk Unggulan (Featured)', 'rejaton-product-catalog' ); ?></strong>
			</label>
			<p class="description"><?php esc_html_e( 'Tampilkan badge unggulan pada kartu dan izinkan filter khusus.', 'rejaton-product-catalog' ); ?></p>
		</div>
		<?php
	}

	public function save_product_fields( $post_id, $post ) {
		// Nonce check
		if ( ! isset( $_POST['rejaton_product_meta_nonce'] ) || ! wp_verify_nonce( $_POST['rejaton_product_meta_nonce'], 'rejaton_save_product_meta' ) ) {
			return;
		}

		// Autosave check
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// Capability check
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Save hearing aid technical fields
		$ha_keys = array( 'merek_produk', 'kelas_produk', 'jenis_perangkat', 'tingkat_pendengaran', 'fitur_unggulan', 'jenis_baterai', 'kompatibilitas_bluetooth', 'isi_paket', 'garansi', 'ketersediaan' );
		foreach ( $ha_keys as $fkey ) {
			if ( isset( $_POST[ 'rj_' . $fkey ] ) ) {
				Rejaton_Catalog_Product_Meta::set_meta( $post_id, $fkey, sanitize_text_field( wp_unslash( $_POST[ 'rj_' . $fkey ] ) ) );
			}
		}

		// Save gallery
		if ( isset( $_POST['rj_product_gallery'] ) ) {
			$raw_gallery = sanitize_text_field( wp_unslash( $_POST['rj_product_gallery'] ) );
			Rejaton_Catalog_Product_Meta::set_meta( $post_id, 'product_gallery', $raw_gallery );
		}

		// Save template selection & disable_template toggle
		$disable_template = isset( $_POST['rj_disable_template'] ) ? '1' : '0';
		Rejaton_Catalog_Product_Meta::set_meta( $post_id, 'disable_template', $disable_template );

		if ( isset( $_POST['rj_template_id'] ) ) {
			Rejaton_Catalog_Product_Meta::set_meta( $post_id, 'template_id', absint( $_POST['rj_template_id'] ) );
		}

		// Save featured
		$featured = ! empty( $_POST['rj_featured'] ) ? '1' : '0';
		Rejaton_Catalog_Product_Meta::set_meta( $post_id, 'featured', $featured );

		// Save dynamic custom fields
		if ( isset( $_POST['rj_custom'] ) && is_array( $_POST['rj_custom'] ) ) {
			$custom_defs = Rejaton_Catalog_Field_Registry::get_custom_fields();
			foreach ( $_POST['rj_custom'] as $ckey => $cval ) {
				if ( isset( $custom_defs[ $ckey ] ) ) {
					$clean_val = sanitize_textarea_field( wp_unslash( $cval ) );
					Rejaton_Catalog_Product_Meta::set_meta( $post_id, 'custom_' . $ckey, $clean_val );
				}
			}
		}
	}
}
