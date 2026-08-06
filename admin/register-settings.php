<?php
/**
 * Register Plugin Settings
 *
 * @package SR_AI_Agent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all plugin settings.
 */
function sr_ai_agent_register_settings() {

	register_setting(
		'sr_ai_agent_settings_group',
		'sr_ai_provider',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => 'gemini',
		)
	);

	register_setting(
		'sr_ai_agent_settings_group',
		'sr_ai_api_key',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);

	register_setting(
		'sr_ai_agent_settings_group',
		'sr_ai_model',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);

}
add_action( 'admin_init', 'sr_ai_agent_register_settings' );