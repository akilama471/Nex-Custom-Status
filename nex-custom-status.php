<?php
/**
 * Plugin Name:       Nextgenware Custom Status
 * Plugin URI:        https://github.com/akilama471/NexSale-WooCommerce
 * Description:       Lightweight WooCommerce plugin to add custom stock statuses (Discontinued, Coming Soon) with custom messages and catalog visibility controls.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            H.G Akila Madhushanka
 * Author URI:        https://github.com/akilama471
 * Contributors:      akilama471, nextgenware
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       nex-custom-status
 * Domain Path:       /languages
 * Requires Plugins:  woocommerce
 *
 * @package NexCustomStatus
 * @author  H.G Akila Madhushanka (Contribution: akilama471, nextgenware)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NEXCS_VERSION', '1.0.0' );
define( 'NEXCS_PLUGIN_FILE', __FILE__ );
define( 'NEXCS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'NEXCS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Declare WooCommerce HPOS compatibility.
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

/**
 * Bootstrap plugin after all plugins are loaded.
 */
function nexcs_init(): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', 'nexcs_woocommerce_missing_notice' );
		return;
	}

	require_once NEXCS_PLUGIN_DIR . 'includes/class-nexcs-stock-status.php';
	require_once NEXCS_PLUGIN_DIR . 'includes/class-nexcs-admin-settings.php';

	NexCS_Stock_Status::init();
	if ( is_admin() ) {
		NexCS_Admin_Settings::init();
	}
}
add_action( 'plugins_loaded', 'nexcs_init' );

/**
 * Admin notice when WooCommerce is not active.
 */
function nexcs_woocommerce_missing_notice(): void {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	?>
	<div class="notice notice-error">
		<p><?php esc_html_e( 'NexCustomStatus requires WooCommerce to be installed and active.', 'nex-custom-status' ); ?></p>
	</div>
	<?php
}
