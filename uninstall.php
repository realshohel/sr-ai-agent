<?php
/**
 * Uninstall SR AI Agent
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'sr_ai_provider' );
delete_option( 'sr_ai_api_key' );
delete_option( 'sr_ai_model' );