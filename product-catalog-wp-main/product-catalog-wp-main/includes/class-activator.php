<?php
/**
 * Plugin activation handler
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rejaton_Catalog_Activator {

	/**
	 * Run on plugin activation
	 */
	public static function activate() {
		// Register post types and taxonomies so rewrite rules can be flushed properly
		require_once REJATON_CATALOG_PATH . 'includes/class-post-types.php';
		require_once REJATON_CATALOG_PATH . 'includes/class-taxonomies.php';
		require_once REJATON_CATALOG_PATH . 'includes/class-template-repository.php';

		$post_types = new Rejaton_Catalog_Post_Types();
		$post_types->register_post_types();

		$taxonomies = new Rejaton_Catalog_Taxonomies();
		$taxonomies->register_taxonomies();

		// Seed initial default template if none exists
		Rejaton_Catalog_Template_Repository::ensure_default_template();
		Rejaton_Catalog_Template_Repository::ensure_pdf_template();
		Rejaton_Catalog_Template_Repository::ensure_hearing_aid_category_templates();

		// Seed default settings & hearing aid categories
		self::init_default_settings();
		self::seed_hearing_aid_categories();

		// Flush rewrite rules
		flush_rewrite_rules();
	}

	/**
	 * Setup default settings in options table
	 */
	private static function init_default_settings() {
		$existing = get_option( 'rejaton_catalog_settings', false );
		if ( false === $existing ) {
			$defaults = array(
				'products_per_page'         => 12,
				'desktop_columns'           => 3,
				'card_fields'               => array( 'merek_produk', 'kelas_produk', 'jenis_perangkat', 'tingkat_pendengaran', 'fitur_unggulan' ),
				'spec_table_fields'         => array( 'merek_produk', 'kelas_produk', 'jenis_perangkat', 'tingkat_pendengaran', 'fitur_unggulan', 'jenis_baterai', 'kompatibilitas_bluetooth', 'isi_paket', 'garansi', 'ketersediaan' ),
				'active_filters'            => array( 'search', 'category', 'kelas_produk', 'jenis_perangkat', 'tingkat_pendengaran', 'fitur_unggulan' ),
				'default_sorting'           => 'date_desc',
				'empty_token_policy'        => 'blank', // 'blank' or 'dash'
				'cta_text'                  => 'Konsultasikan Produk Ini',
				'whatsapp_number'           => '',
				'whatsapp_message_template' => 'Halo RE Hearing Solutions, saya tertarik dengan produk {product_name} ({product_url}). Mohon info konsultasi kecocokan dan ketersediaannya.',
				'product_slug'              => 'produk',
				'category_slug'             => 'kategori-produk',
			);
			update_option( 'rejaton_catalog_settings', $defaults );
		}
	}

	/**
	 * Seed default hearing aid categories
	 */
	private static function seed_hearing_aid_categories() {
		$categories = array(
			'Behind The Ear (BTE)'      => 'Alat bantu dengar di belakang telinga',
			'Receiver In Canal (RIC)'   => 'Receiver berada di dalam saluran telinga',
			'In The Ear (ITE)'          => 'Alat bantu dengar di dalam telinga',
			'Completely In Canal (CIC)' => 'Model kecil yang masuk ke saluran telinga',
			'Rechargeable'              => 'Alat bantu dengar dengan baterai isi ulang',
			'Digital Hearing Aid'       => 'Alat bantu dengar digital',
		);

		foreach ( $categories as $name => $description ) {
			if ( ! term_exists( $name, 'rejaton_product_cat' ) ) {
				wp_insert_term(
					$name,
					'rejaton_product_cat',
					array(
						'description' => $description,
					)
				);
			}
		}
	}
}
