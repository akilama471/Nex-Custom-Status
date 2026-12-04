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
		add_filter( 'plugin_action_links_' . plugin_basename( NEXCS_PLUGIN_FILE ), array( self::class, 'add_plugin_action_links' ) );
	}

	/**
	 * Add Dashboard link (left of Deactivate) and social icons (right of Deactivate) on Plugins page.
	 *
	 * @param array<string, string> $links Existing plugin action links.
	 * @return array<string, string>
	 */
	public static function add_plugin_action_links( array $links ): array {
		$dashboard_link = array(
			'dashboard' => '<a href="' . esc_url( admin_url( 'admin.php?page=' . self::PAGE_SLUG ) ) . '">' . esc_html__( 'Dashboard', 'nex-custom-status' ) . '</a>',
		);

		$icon_style   = 'display:inline-flex;align-items:center;vertical-align:middle;color:#50575e;';
		$social_links = array(
			'ngw_facebook' => '<a href="' . esc_url( 'https://www.facebook.com/nextgenware/' ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr__( 'Facebook', 'nex-custom-status' ) . '" aria-label="' . esc_attr__( 'Facebook', 'nex-custom-status' ) . '" style="' . esc_attr( $icon_style ) . '"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.675 0h-21.35C.597 0 0 .597 0 1.326v21.348C0 23.403.597 24 1.326 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.597 1.323-1.326V1.326C24 .597 23.403 0 22.675 0z"/></svg></a>',
			'ngw_linkedin' => '<a href="' . esc_url( 'https://lk.linkedin.com/company/nextgenware' ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr__( 'LinkedIn', 'nex-custom-status' ) . '" aria-label="' . esc_attr__( 'LinkedIn', 'nex-custom-status' ) . '" style="' . esc_attr( $icon_style ) . '"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>',
			'ngw_website'  => '<a href="' . esc_url( 'https://www.nextgenware.lk/products/wp-plugins' ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr__( 'Website', 'nex-custom-status' ) . '" aria-label="' . esc_attr__( 'Website', 'nex-custom-status' ) . '" style="' . esc_attr( $icon_style ) . '"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></a>',
		);

		return array_merge( $dashboard_link, $links, $social_links );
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
