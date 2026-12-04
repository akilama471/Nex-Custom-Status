<?php
/**
 * Admin settings page registered under the Nextgenware top-level menu.
 *
 * @package NexCustomStatus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NexCS_Admin_Settings {

	const PARENT_SLUG = 'nextgenware';
	const PAGE_SLUG   = 'nex-custom-status';
	const OPTION_KEY  = NexCS_Stock_Status::OPTION_KEY;

	/**
	 * Register admin hooks.
	 */
	public static function init(): void {
		add_action( 'admin_menu', array( self::class, 'add_menu' ), 20 );
		add_action( 'admin_init', array( self::class, 'register_settings' ) );
	}

	/**
	 * Register Nextgenware top-level menu (if missing) and NexCustomStatus submenu.
	 */
	public static function add_menu(): void {
		if ( empty( menu_page_url( self::PARENT_SLUG, false ) ) ) {
			$svg_icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M4.5 16V4h2.6l5.8 8.1V4h2.6v12h-2.6L7.1 7.9V16H4.5z" fill="#2271b1"/></svg>';
			$icon_url = 'data:image/svg+xml;base64,' . base64_encode( $svg_icon ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode

			add_menu_page(
				__( 'Nextgenware', 'nex-custom-status' ),
				__( 'Nextgenware', 'nex-custom-status' ),
				'manage_options',
				self::PARENT_SLUG,
				array( self::class, 'render_page' ),
				$icon_url,
				58
			);
		}

		add_submenu_page(
			self::PARENT_SLUG,
			__( 'NexCustomStatus', 'nex-custom-status' ),
			__( 'NexCustomStatus', 'nex-custom-status' ),
			'manage_options',
			self::PAGE_SLUG,
			array( self::class, 'render_page' )
		);

		remove_submenu_page( self::PARENT_SLUG, self::PARENT_SLUG );
	}

	/**
	 * Register settings using WordPress Settings API.
	 */
	public static function register_settings(): void {
		register_setting(
			'nexcs_settings_group',
			self::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( self::class, 'sanitize_settings' ),
				'default'           => NexCS_Stock_Status::get_settings(),
			)
		);

		add_settings_section(
			'nexcs_general_section',
			__( 'Stock Status Settings', 'nex-custom-status' ),
			'__return_false',
			self::PAGE_SLUG
		);

		add_settings_field(
			'hide_discontinued_catalog',
			__( 'Hide Discontinued from Catalog & Search', 'nex-custom-status' ),
			array( self::class, 'render_checkbox_field' ),
			self::PAGE_SLUG,
			'nexcs_general_section',
			array( 'key' => 'hide_discontinued_catalog' )
		);

		add_settings_field(
			'discontinued_message',
			__( 'Global Discontinued Message', 'nex-custom-status' ),
			array( self::class, 'render_textarea_field' ),
			self::PAGE_SLUG,
			'nexcs_general_section',
			array( 'key' => 'discontinued_message' )
		);

		add_settings_field(
			'coming_soon_message',
			__( 'Global Coming Soon Message', 'nex-custom-status' ),
			array( self::class, 'render_textarea_field' ),
			self::PAGE_SLUG,
			'nexcs_general_section',
			array( 'key' => 'coming_soon_message' )
		);
	}

	/**
	 * Sanitize settings input.
	 *
	 * @param array<string, mixed> $input Raw input.
	 * @return array<string, string>
	 */
	public static function sanitize_settings( $input ): array {
		$input = is_array( $input ) ? $input : array();

		return array(
			'hide_discontinued_catalog' => ! empty( $input['hide_discontinued_catalog'] ) && 'yes' === $input['hide_discontinued_catalog'] ? 'yes' : 'no',
			'discontinued_message'      => isset( $input['discontinued_message'] ) ? wp_kses_post( wp_unslash( $input['discontinued_message'] ) ) : '',
			'coming_soon_message'       => isset( $input['coming_soon_message'] ) ? wp_kses_post( wp_unslash( $input['coming_soon_message'] ) ) : '',
		);
	}

	/**
	 * Render checkbox field.
	 *
	 * @param array<string, string> $args Field arguments.
	 */
	public static function render_checkbox_field( array $args ): void {
		$settings = NexCS_Stock_Status::get_settings();
		$key      = $args['key'];
		$checked  = 'yes' === ( $settings[ $key ] ?? 'no' );
		?>
		<label>
			<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY . '[' . $key . ']' ); ?>" value="yes" <?php checked( $checked ); ?> />
			<?php esc_html_e( 'Exclude discontinued products from shop catalog and search queries.', 'nex-custom-status' ); ?>
		</label>
		<?php
	}

	/**
	 * Render textarea field.
	 *
	 * @param array<string, string> $args Field arguments.
	 */
	public static function render_textarea_field( array $args ): void {
		$settings = NexCS_Stock_Status::get_settings();
		$key      = $args['key'];
		$value    = (string) ( $settings[ $key ] ?? '' );
		?>
		<textarea name="<?php echo esc_attr( self::OPTION_KEY . '[' . $key . ']' ); ?>" rows="3" cols="50" class="large-text"><?php echo esc_textarea( $value ); ?></textarea>
		<?php
	}

	/**
	 * Render the settings page.
	 */
	public static function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'NexCustomStatus Settings', 'nex-custom-status' ); ?></h1>
			<form method="post" action="options.php">
				<?php
				settings_fields( 'nexcs_settings_group' );
				do_settings_sections( self::PAGE_SLUG );
				submit_button();
				?>
			</form>
		</div>
		<?php
	}
}
