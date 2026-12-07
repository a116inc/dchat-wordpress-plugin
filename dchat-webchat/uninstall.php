<?php
/**
 * Uninstall routine for the dChat Webchat plugin.
 *
 * Removes the plugin's single option when the plugin is deleted from
 * wp-admin.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'dchat_webchat_slug' );
