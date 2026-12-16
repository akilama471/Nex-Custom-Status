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
		add_action( 'admin_menu', array( self::class, 'add_menu' ) );
		add_action( 'admin_init', array( self::class, 'register_settings' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( NEXCS_PLUGIN_FILE ), array( self::class, 'add_plugin_action_links' ) );

		if ( ! defined( 'NEXTGENWARE_PLUGINS_TAB_REGISTERED' ) ) {
			define( 'NEXTGENWARE_PLUGINS_TAB_REGISTERED', true );
			add_filter( 'views_plugins', array( self::class, 'add_nextgenware_plugins_tab' ) );
			add_action( 'pre_current_active_plugins', array( self::class, 'filter_nextgenware_plugins_list' ) );
		}
	}

	/**
	 * Add "Nextgenware" custom tab to the Plugins screen using views_plugins.
	 *
	 * @param array<string, string> $views Existing plugin list views.
	 * @return array<string, string>
	 */
	public static function add_nextgenware_plugins_tab( array $views ): array {
		if ( isset( $views['nextgenware'] ) ) {
			return $views;
		}

		$all_plugins = function_exists( 'get_plugins' ) ? get_plugins() : array();
		$count       = 0;

		foreach ( $all_plugins as $plugin_file => $plugin_data ) {
			if ( self::is_nextgenware_plugin( $plugin_file, $plugin_data ) ) {
				++$count;
			}
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$current = isset( $_GET['plugin_status'] ) && 'nextgenware' === sanitize_key( wp_unslash( $_GET['plugin_status'] ) );
		$class   = $current ? ' class="current" aria-current="page"' : '';
		$url     = admin_url( 'plugins.php?plugin_status=nextgenware' );

		$views['nextgenware'] = sprintf(
			'<a href="%s"%s>%s <span class="count">(%d)</span></a>',
			esc_url( $url ),
			$class,
			esc_html__( 'Nextgenware', 'nex-custom-status' ),
			$count
		);

		return $views;
	}

	/**
	 * Filter the Plugins list table when the "Nextgenware" tab is active.
	 */
	public static function filter_nextgenware_plugins_list(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! isset( $_GET['plugin_status'] ) || 'nextgenware' !== sanitize_key( wp_unslash( $_GET['plugin_status'] ) ) ) {
			return;
		}

		global $wp_list_table;
		if ( ! is_object( $wp_list_table ) || empty( $wp_list_table->items ) || ! is_array( $wp_list_table->items ) ) {
			return;
		}

		$wp_list_table->items = array_filter(
			$wp_list_table->items,
			static function ( $plugin_data, $plugin_file ) {
				return self::is_nextgenware_plugin( (string) $plugin_file, (array) $plugin_data );
			},
			ARRAY_FILTER_USE_BOTH
		);
	}

	/**
	 * Check whether a plugin belongs to Nextgenware / Akila Madhushanka.
	 *
	 * @param string               $plugin_file Plugin basename.
	 * @param array<string, mixed> $plugin_data Plugin header data.
	 * @return bool
	 */
	private static function is_nextgenware_plugin( string $plugin_file, array $plugin_data ): bool {
		if ( defined( 'NEXCS_PLUGIN_FILE' ) && plugin_basename( NEXCS_PLUGIN_FILE ) === $plugin_file ) {
			return true;
		}

		$haystack = strtolower(
			(string) ( $plugin_data['Author'] ?? '' ) . ' ' .
			(string) ( $plugin_data['AuthorURI'] ?? '' ) . ' ' .
			(string) ( $plugin_data['PluginURI'] ?? '' )
		);

		return false !== strpos( $haystack, 'nextgenware' ) || false !== strpos( $haystack, 'akilama471' );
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
			'ngw_website' => '<a href="' . esc_url( 'https://akilama471.github.io' ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr__( 'Website', 'nex-custom-status' ) . '" aria-label="' . esc_attr__( 'Website', 'nex-custom-status' ) . '" style="' . esc_attr( $icon_style ) . '"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></a>',
			'ngw_github'  => '<a href="' . esc_url( 'https://github.com/akilama471' ) . '" target="_blank" rel="noopener noreferrer" title="' . esc_attr__( 'GitHub', 'nex-custom-status' ) . '" aria-label="' . esc_attr__( 'GitHub', 'nex-custom-status' ) . '" style="' . esc_attr( $icon_style ) . '"><svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg></a>',
		);

		return array_merge( $dashboard_link, $links, $social_links );
	}

	/**
	 * Register Nextgenware top-level menu (if missing) and NexCustomStatus submenu.
	 */
	public static function add_menu(): void {
		$parent_slug = self::PARENT_SLUG;

		if ( empty( menu_page_url( $parent_slug, false ) ) ) {
			$svg_icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M4.5 16V4h2.6l5.8 8.1V4h2.6v12h-2.6L7.1 7.9V16H4.5z" fill="#2271b1"/></svg>';
			$icon_url = 'data:image/svg+xml;base64,' . base64_encode( $svg_icon ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode

			add_menu_page(
				__( 'Nextgenware', 'nex-custom-status' ),
				__( 'Nextgenware', 'nex-custom-status' ),
				'manage_options',
				$parent_slug,
				array( self::class, 'render_page' ),
				$icon_url,
				58
			);
		}

		add_submenu_page(
			$parent_slug,
			__( 'Custom Status', 'nex-custom-status' ),
			__( 'Custom Status', 'nex-custom-status' ),
			'manage_options',
			self::PAGE_SLUG,
			array( self::class, 'render_page' )
		);

		remove_submenu_page( $parent_slug, $parent_slug );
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
	 * Render the settings page with Settings and Developer tabs.
	 */
	public static function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'settings';
		$is_dev     = ( 'developer' === $active_tab );
		?>
		<div class="wrap">
			<h1>
				<?php esc_html_e( 'NexCustomStatus', 'nex-custom-status' ); ?>
				<span style="font-size:13px;font-weight:400;color:#646970;">v<?php echo esc_html( NEXCS_VERSION ); ?></span>
			</h1>

			<nav class="nav-tab-wrapper" id="nexcs-nav-tabs">
				<a href="#settings" data-tab="settings" class="nav-tab <?php echo ! $is_dev ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Settings', 'nex-custom-status' ); ?>
				</a>
				<a href="#developer" data-tab="developer" class="nav-tab <?php echo $is_dev ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'About', 'nex-custom-status' ); ?>
				</a>
			</nav>

			<div id="nexcs-tab-settings" class="nexcs-tab-panel" style="<?php echo $is_dev ? 'display:none;' : ''; ?>">
				<form method="post" action="options.php">
					<?php
					settings_fields( 'nexcs_settings_group' );
					do_settings_sections( self::PAGE_SLUG );
					submit_button();
					?>
				</form>
			</div>

			<div id="nexcs-tab-developer" class="nexcs-tab-panel" style="<?php echo ! $is_dev ? 'display:none;' : ''; ?>">
				<div style="max-width:720px;margin-top:16px;">
					<h2><?php echo esc_html( sprintf( 'Nextgenware Custom Status v%s', NEXCS_VERSION ) ); ?></h2>
					<p class="description"><?php esc_html_e( 'Free & Open-Source WooCommerce Custom Stock Status Plugin.', 'nex-custom-status' ); ?></p>

					<table class="widefat striped" style="margin:16px 0;">
						<tbody>
							<tr><th><?php esc_html_e( 'Plugin Name', 'nex-custom-status' ); ?></th><td>Nextgenware Custom Status</td></tr>
							<tr><th><?php esc_html_e( 'Version', 'nex-custom-status' ); ?></th><td><?php echo esc_html( NEXCS_VERSION ); ?></td></tr>
							<tr><th><?php esc_html_e( 'Developer', 'nex-custom-status' ); ?></th><td>H.G Akila Madhushanka</td></tr>
							<tr><th><?php esc_html_e( 'Portfolio', 'nex-custom-status' ); ?></th><td><a href="https://akilama471.github.io" target="_blank" rel="noopener noreferrer">akilama471.github.io</a></td></tr>
							<tr><th><?php esc_html_e( 'GitHub', 'nex-custom-status' ); ?></th><td><a href="https://github.com/akilama471" target="_blank" rel="noopener noreferrer">https://github.com/akilama471</a></td></tr>
							<tr><th><?php esc_html_e( 'Email', 'nex-custom-status' ); ?></th><td><a href="mailto:developer.akila5@gmail.com">developer.akila5@gmail.com</a></td></tr>
							<tr><th><?php esc_html_e( 'Organization', 'nex-custom-status' ); ?></th><td>Nextgenware</td></tr>
							<tr><th><?php esc_html_e( 'Organization Website', 'nex-custom-status' ); ?></th><td><a href="https://nextgenware.lk" target="_blank" rel="noopener noreferrer">https://nextgenware.lk</a></td></tr>
							<tr><th><?php esc_html_e( 'License', 'nex-custom-status' ); ?></th><td>GNU GPLv3</td></tr>
						</tbody>
					</table>

					<h3><?php esc_html_e( 'Why This Plugin Was Created', 'nex-custom-status' ); ?></h3>
					<p><?php esc_html_e( 'Created to provide a free and open-source alternative with premium/pro-level features that anyone can use without paying for expensive pro plugins.', 'nex-custom-status' ); ?></p>
				</div>
			</div>
		</div>
		<script>
			(function () {
				var nav = document.getElementById('nexcs-nav-tabs');
				if (!nav) return;
				var tabs = nav.querySelectorAll('.nav-tab');
				var panels = document.querySelectorAll('.nexcs-tab-panel');
				function activateTab(tabName) {
					tabs.forEach(function (t) {
						t.classList.toggle('nav-tab-active', t.getAttribute('data-tab') === tabName);
					});
					panels.forEach(function (p) {
						p.style.display = (p.id === 'nexcs-tab-' + tabName) ? '' : 'none';
					});
				}
				tabs.forEach(function (tab) {
					tab.addEventListener('click', function (e) {
						e.preventDefault();
						var target = this.getAttribute('data-tab');
						activateTab(target);
						if (window.history && window.history.replaceState) {
							window.history.replaceState(null, '', '#' + target);
						}
					});
				});
				if (window.location.hash === '#developer') {
					activateTab('developer');
				}
			})();
		</script>
		<?php
	}
}
