<?php
/**
 * Fired when NexCustomStatus is uninstalled.
 *
 * @package NexCustomStatus
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'nexcs_settings' );
delete_post_meta_by_key( '_nexcs_custom_message' );
wp_cache_delete( 'discontinued_product_ids', 'nexcs' );
