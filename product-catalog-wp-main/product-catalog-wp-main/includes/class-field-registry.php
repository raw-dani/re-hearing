<?php
/**
 * Custom Field Registry and Manager for Rejaton Product Catalog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rejaton_Catalog_Field_Registry {

	const OPTION_CUSTOM_FIELDS = 'rejaton_custom_field_definitions';

	/**
	 * Get standard initial technical fields required by specification
	 *
	 * @return array
	 */
	public static function get_initial_fields() {
		return array(
			'merek_produk' => array(
				'key'         => 'merek_produk',
				'label'       => __( 'Merek Produk', 'rejaton-product-catalog' ),
				'type'        => 'text',
				'unit'        => '',
				'token'       => '[Merek Produk]',
				'required'    => false,
				'description' => __( 'Nama merek atau pabrikan alat bantu dengar.', 'rejaton-product-catalog' ),
				'in_card'     => true,
				'in_filter'   => false,
				'in_spec'     => true,
				'is_system'   => true,
			),
			'kelas_produk' => array(
				'key'         => 'kelas_produk',
				'label'       => __( 'Kelas Produk', 'rejaton-product-catalog' ),
				'type'        => 'text',
				'unit'        => '',
				'token'       => '[Kelas Produk]',
				'required'    => false,
				'description' => __( 'Klasifikasi kelas produk: Basic, Standard, atau Premium.', 'rejaton-product-catalog' ),
				'in_card'     => true,
				'in_filter'   => true,
				'in_spec'     => true,
				'is_system'   => true,
			),
			'jenis_perangkat' => array(
				'key'         => 'jenis_perangkat',
				'label'       => __( 'Jenis & Model Perangkat', 'rejaton-product-catalog' ),
				'type'        => 'text',
				'unit'        => '',
				'token'       => '[Jenis Perangkat]',
				'required'    => false,
				'description' => __( 'Contoh: BTE, RIC, ITE, CIC, Rechargeable, Digital.', 'rejaton-product-catalog' ),
				'in_card'     => true,
				'in_filter'   => true,
				'in_spec'     => true,
				'is_system'   => true,
			),
			'tingkat_pendengaran' => array(
				'key'         => 'tingkat_pendengaran',
				'label'       => __( 'Tingkat Kebutuhan Pendengaran', 'rejaton-product-catalog' ),
				'type'        => 'text',
				'unit'        => '',
				'token'       => '[Tingkat Pendengaran]',
				'required'    => false,
				'description' => __( 'Contoh: Ringan, Sedang, Berat, Sangat Berat.', 'rejaton-product-catalog' ),
				'in_card'     => true,
				'in_filter'   => true,
				'in_spec'     => true,
				'is_system'   => true,
			),
			'fitur_unggulan' => array(
				'key'         => 'fitur_unggulan',
				'label'       => __( 'Fitur Unggulan', 'rejaton-product-catalog' ),
				'type'        => 'text',
				'unit'        => '',
				'token'       => '[Fitur Unggulan]',
				'required'    => false,
				'description' => __( 'Contoh: Bluetooth, Rechargeable, Noise Reduction.', 'rejaton-product-catalog' ),
				'in_card'     => true,
				'in_filter'   => true,
				'in_spec'     => true,
				'is_system'   => true,
			),
			'jenis_baterai' => array(
				'key'         => 'jenis_baterai',
				'label'       => __( 'Baterai / Pengisian Daya', 'rejaton-product-catalog' ),
				'type'        => 'text',
				'unit'        => '',
				'token'       => '[Jenis Baterai]',
				'required'    => false,
				'description' => __( 'Jenis baterai atau sistem pengisian daya ulang.', 'rejaton-product-catalog' ),
				'in_card'     => false,
				'in_filter'   => false,
				'in_spec'     => true,
				'is_system'   => true,
			),
			'kompatibilitas_bluetooth' => array(
				'key'         => 'kompatibilitas_bluetooth',
				'label'       => __( 'Kompatibilitas Bluetooth', 'rejaton-product-catalog' ),
				'type'        => 'text',
				'unit'        => '',
				'token'       => '[Kompatibilitas Bluetooth]',
				'required'    => false,
				'description' => __( 'Dukungan koneksi ke Android / iOS / TV.', 'rejaton-product-catalog' ),
				'in_card'     => false,
				'in_filter'   => false,
				'in_spec'     => true,
				'is_system'   => true,
			),
			'isi_paket' => array(
				'key'         => 'isi_paket',
				'label'       => __( 'Isi Paket Pembelian', 'rejaton-product-catalog' ),
				'type'        => 'text',
				'unit'        => '',
				'token'       => '[Isi Paket]',
				'required'    => false,
				'description' => __( 'Kelengkapan dalam kotak pembelian.', 'rejaton-product-catalog' ),
				'in_card'     => false,
				'in_filter'   => false,
				'in_spec'     => true,
				'is_system'   => true,
			),
			'garansi' => array(
				'key'         => 'garansi',
				'label'       => __( 'Garansi Resmi', 'rejaton-product-catalog' ),
				'type'        => 'text',
				'unit'        => '',
				'token'       => '[Garansi]',
				'required'    => false,
				'description' => __( 'Masa garansi resmi perangkat.', 'rejaton-product-catalog' ),
				'in_card'     => false,
				'in_filter'   => false,
				'in_spec'     => true,
				'is_system'   => true,
			),
			'ketersediaan' => array(
				'key'         => 'ketersediaan',
				'label'       => __( 'Ketersediaan Produk', 'rejaton-product-catalog' ),
				'type'        => 'text',
				'unit'        => '',
				'token'       => '[Ketersediaan]',
				'required'    => false,
				'description' => __( 'Status stok atau ketersediaan unit.', 'rejaton-product-catalog' ),
				'in_card'     => false,
				'in_filter'   => false,
				'in_spec'     => true,
				'is_system'   => true,
			),
			'bulan'             => array(
				'key'          => 'bulan',
				'label'        => __( 'Bulan Saat Ini', 'rejaton-product-catalog' ),
				'type'         => 'derived',
				'unit'         => '',
				'token'        => '[Bulan]',
				'required'     => false,
				'description'  => __( 'Dinamis mengikuti nama bulan saat halaman produk diakses (contoh: Januari, November).', 'rejaton-product-catalog' ),
				'in_card'      => false,
				'in_filter'    => false,
				'in_spec'      => false,
				'is_system'    => true,
			),
			'tahun'             => array(
				'key'          => 'tahun',
				'label'        => __( 'Tahun Saat Ini', 'rejaton-product-catalog' ),
				'type'         => 'derived',
				'unit'         => '',
				'token'        => '[Tahun]',
				'required'     => false,
				'description'  => __( 'Dinamis mengikuti tahun saat halaman produk diakses (contoh: 2026, 2027).', 'rejaton-product-catalog' ),
				'in_card'      => false,
				'in_filter'    => false,
				'in_spec'      => false,
				'is_system'    => true,
			),
		);
	}

	/**
	 * Get custom user-defined field definitions
	 *
	 * @return array
	 */
	public static function get_custom_fields() {
		$custom = get_option( self::OPTION_CUSTOM_FIELDS, array() );
		return is_array( $custom ) ? $custom : array();
	}

	/**
	 * Save custom field definitions
	 *
	 * @param array $fields
	 * @return bool
	 */
	public static function save_custom_fields( array $fields ) {
		return update_option( self::OPTION_CUSTOM_FIELDS, $fields );
	}

	/**
	 * Get all active fields (system initial + custom user-defined)
	 *
	 * @return array
	 */
	public static function get_all_fields() {
		$initial = self::get_initial_fields();
		$custom  = self::get_custom_fields();
		return array_merge( $initial, $custom );
	}

	/**
	 * Get field definition by key
	 *
	 * @param string $key
	 * @return array|null
	 */
	public static function get_field( $key ) {
		$all = self::get_all_fields();
		return isset( $all[ $key ] ) ? $all[ $key ] : null;
	}

	/**
	 * Get all available template tokens mapped to their field keys or derived callbacks
	 *
	 * @return array token => array( 'key' => '', 'label' => '', 'unit' => '', 'type' => '' )
	 */
	public static function get_token_map() {
		$tokens = array(
			'[Tipe Pompa]'        => array( 'key' => 'tipe_pompa', 'label' => 'Tipe Pompa', 'unit' => '' ),
			'[Debit]'             => array( 'key' => 'debit', 'label' => 'Debit', 'unit' => 'm³/jam' ),
			'[Debit per detik]'   => array( 'key' => 'debit_per_detik', 'label' => 'Debit per Detik', 'unit' => 'liter/detik' ),
			'[Rentang Head]'      => array( 'key' => 'rentang_head', 'label' => 'Rentang Head', 'unit' => 'meter' ),
			'[Daya Panel Surya]'  => array( 'key' => 'daya_panel_surya', 'label' => 'Daya Panel Surya', 'unit' => 'kWp' ),
			'[Debit × 3,6]'       => array( 'key' => 'debit_m3_jam', 'label' => 'Debit m³/jam', 'unit' => 'm³/jam' ),
			'[Bulan]'             => array( 'key' => 'bulan', 'label' => 'Bulan Akses', 'unit' => '' ),
			'[Tahun]'             => array( 'key' => 'tahun', 'label' => 'Tahun Akses', 'unit' => '' ),
		);

		// Also register dynamic custom fields token if available
		$custom = self::get_custom_fields();
		foreach ( $custom as $field_key => $def ) {
			if ( ! empty( $def['token'] ) ) {
				$tokens[ $def['token'] ] = array(
					'key'   => $field_key,
					'label' => $def['label'],
					'unit'  => isset( $def['unit'] ) ? $def['unit'] : '',
				);
			}
		}

		return $tokens;
	}
}
