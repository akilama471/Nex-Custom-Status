<?php
/**
 * Core stock status registration and frontend/product-level behavior.
 *
 * @package NexCustomStatus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NexCS_Stock_Status {

	const STATUS_DISCONTINUED = 'discontinued';
	const STATUS_COMING_SOON  = 'coming_soon';
	const META_CUSTOM_MESSAGE = '_nexcs_custom_message';
	const OPTION_KEY          = 'nexcs_settings';
	const CACHE_KEY           = 'discontinued_product_ids';
	const CACHE_GROUP         = 'nexcs';

	/**
	 * Register hooks.
	 */
	public static function init(): void {
		add_filter( 'woocommerce_product_stock_status_options', array( self::class, 'add_stock_status_options' ) );
		add_filter( 'woocommerce_is_purchasable', array( self::class, 'filter_is_purchasable' ), 10, 2 );
		add_filter( 'woocommerce_get_availability_text', array( self::class, 'filter_availability_text' ), 10, 2 );
		add_filter( 'woocommerce_get_availability_class', array( self::class, 'filter_availability_class' ), 10, 2 );

		// Single product custom message.
		add_action( 'woocommerce_single_product_summary', array( self::class, 'render_single_product_message' ), 25 );

		// Catalog & search visibility for discontinued products.
		add_action( 'woocommerce_product_query', array( self::class, 'filter_catalog_query' ) );

		// Invalidate object cache when products change.
		add_action( 'woocommerce_update_product', array( self::class, 'flush_discontinued_cache' ) );
		add_action( 'woocommerce_new_product', array( self::class, 'flush_discontinued_cache' ) );
		add_action( 'woocommerce_delete_product', array( self::class, 'flush_discontinued_cache' ) );
		add_action( 'wp_trash_post', array( self::class, 'flush_discontinued_cache' ) );

		// Product-level custom message field.
		add_action( 'woocommerce_product_options_stock_status', array( self::class, 'render_product_custom_message_field' ) );
		add_action( 'woocommerce_admin_process_product_object', array( self::class, 'save_product_custom_message_field' ) );
	}

	/**
	 * Get plugin settings with defaults.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_settings(): array {
		$defaults = array(
			'hide_discontinued_catalog' => 'no',
			'discontinued_message'      => __( 'This product has been discontinued.', 'nex-custom-status' ),
			'coming_soon_message'       => __( 'This product is coming soon. Stay tuned!', 'nex-custom-status' ),
		);

		$saved = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		return wp_parse_args( $saved, $defaults );
	}

	/**
	 * Add Discontinued and Coming Soon to WooCommerce stock status options.
	 *
	 * @param array<string, string> $statuses Existing stock statuses.
	 * @return array<string, string>
	 */
	public static function add_stock_status_options( array $statuses ): array {
		$statuses[ self::STATUS_DISCONTINUED ] = __( 'Discontinued', 'nex-custom-status' );
		$statuses[ self::STATUS_COMING_SOON ]  = __( 'Coming Soon', 'nex-custom-status' );
		return $statuses;
	}

	/**
	 * Check if a stock status is one of our custom non-purchasable statuses.
	 */
	private static function is_custom_status( string $status ): bool {
		return in_array( $status, array( self::STATUS_DISCONTINUED, self::STATUS_COMING_SOON ), true );
	}

	/**
	 * Prevent purchasing products marked as Discontinued or Coming Soon.
	 *
	 * @param bool       $purchasable Whether product is purchasable.
	 * @param WC_Product $product     Product object.
	 */
	public static function filter_is_purchasable( bool $purchasable, $product ): bool {
		if ( $product instanceof WC_Product && self::is_custom_status( $product->get_stock_status() ) ) {
			return false;
		}
		return $purchasable;
	}

	/**
	 * Customize availability text on product pages.
	 *
	 * @param string     $availability Availability text.
	 * @param WC_Product $product      Product object.
	 */
	public static function filter_availability_text( string $availability, $product ): string {
		if ( ! $product instanceof WC_Product ) {
			return $availability;
		}

		$status = $product->get_stock_status();
		if ( self::STATUS_DISCONTINUED === $status ) {
			return __( 'Discontinued', 'nex-custom-status' );
		}
		if ( self::STATUS_COMING_SOON === $status ) {
			return __( 'Coming Soon', 'nex-custom-status' );
		}

		return $availability;
	}

	/**
	 * Customize availability CSS class.
	 *
	 * @param string     $class   Availability CSS class.
	 * @param WC_Product $product Product object.
	 */
	public static function filter_availability_class( string $class, $product ): string {
		if ( ! $product instanceof WC_Product ) {
			return $class;
		}

		$status = $product->get_stock_status();
		if ( self::STATUS_DISCONTINUED === $status ) {
			return 'out-of-stock nexcs-discontinued';
		}
		if ( self::STATUS_COMING_SOON === $status ) {
			return 'out-of-stock nexcs-coming-soon';
		}

		return $class;
	}

	/**
	 * Render custom status message on single product page.
	 */
	public static function render_single_product_message(): void {
		global $product;
		if ( ! $product instanceof WC_Product ) {
			return;
		}

		$status = $product->get_stock_status();
		if ( ! self::is_custom_status( $status ) ) {
			return;
		}

		$custom_message = (string) $product->get_meta( self::META_CUSTOM_MESSAGE );
		if ( '' === trim( $custom_message ) ) {
			$settings = self::get_settings();
			$custom_message = self::STATUS_DISCONTINUED === $status
				? (string) $settings['discontinued_message']
				: (string) $settings['coming_soon_message'];
		}

		if ( '' === trim( $custom_message ) ) {
			return;
		}

		$modifier_class = self::STATUS_DISCONTINUED === $status ? 'nexcs-notice--discontinued' : 'nexcs-notice--coming-soon';
		printf(
			'<div class="nexcs-notice %s" role="status"><p>%s</p></div>',
			esc_attr( $modifier_class ),
			wp_kses_post( $custom_message )
		);
	}

	/**
	 * Hide discontinued products from catalog and search when enabled.
	 *
	 * @param WP_Query $query Product query.
	 */
	public static function filter_catalog_query( $query ): void {
		if ( is_admin() || ! $query instanceof WP_Query ) {
			return;
		}

		$settings = self::get_settings();
		if ( 'yes' !== $settings['hide_discontinued_catalog'] ) {
			return;
		}

		// Use external object cache (Redis/Memcached) when available.
		if ( wp_using_ext_object_cache() ) {
			$discontinued_ids = wp_cache_get( self::CACHE_KEY, self::CACHE_GROUP );
			if ( false === $discontinued_ids ) {
				$discontinued_ids = wc_get_products(
					array(
						'status'       => 'publish',
						'stock_status' => self::STATUS_DISCONTINUED,
						'limit'        => -1,
						'return'       => 'ids',
					)
				);
				wp_cache_set( self::CACHE_KEY, $discontinued_ids, self::CACHE_GROUP, HOUR_IN_SECONDS );
			}

			if ( ! empty( $discontinued_ids ) && is_array( $discontinued_ids ) ) {
				$existing = (array) $query->get( 'post__not_in' );
				$query->set( 'post__not_in', array_unique( array_merge( $existing, $discontinued_ids ) ) );
			}
			return;
		}

		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'relation' => 'OR',
			array(
				'key'     => '_stock_status',
				'value'   => self::STATUS_DISCONTINUED,
				'compare' => '!=',
			),
			array(
				'key'     => '_stock_status',
				'compare' => 'NOT EXISTS',
			),
		);
		$query->set( 'meta_query', $meta_query );
	}

	/**
	 * Flush cached discontinued product IDs when external object cache is active.
	 */
	public static function flush_discontinued_cache(): void {
		if ( wp_using_ext_object_cache() ) {
			wp_cache_delete( self::CACHE_KEY, self::CACHE_GROUP );
		}
	}

	/**
	 * Render product-level custom message field in Inventory tab.
	 */
	public static function render_product_custom_message_field(): void {
		global $product_object;
		if ( ! $product_object instanceof WC_Product ) {
			return;
		}

		woocommerce_wp_textarea_input(
			array(
				'id'          => self::META_CUSTOM_MESSAGE,
				'label'       => __( 'Custom Status Message', 'nex-custom-status' ),
				'desc_tip'    => true,
				'description' => __( 'Optional message shown on the product page when status is Discontinued or Coming Soon. Leave empty to use the global message.', 'nex-custom-status' ),
				'value'       => (string) $product_object->get_meta( self::META_CUSTOM_MESSAGE ),
			)
		);
	}

	/**
	 * Save product-level custom message using WooCommerce CRUD.
	 *
	 * @param WC_Product $product Product object.
	 */
	public static function save_product_custom_message_field( $product ): void {
		if ( ! $product instanceof WC_Product ) {
			return;
		}

		// WooCommerce already verifies the product edit nonce before this hook.
		if ( isset( $_POST[ self::META_CUSTOM_MESSAGE ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$message = wp_kses_post( wp_unslash( $_POST[ self::META_CUSTOM_MESSAGE ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$product->update_meta_data( self::META_CUSTOM_MESSAGE, $message );
		}
	}
}
