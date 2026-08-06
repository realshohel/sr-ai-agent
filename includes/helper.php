<?php
/**
 * Helper Functions
 *
 * @package SR_AI_Agent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get Plugin Version
 *
 * @return string
 */
function sr_ai_agent_version() {

	return SR_AI_AGENT_VERSION;

}

/**
 * Get Current AI Provider
 *
 * @return string
 */
function sr_ai_get_provider() {

	return get_option( 'sr_ai_provider', 'gemini' );

}

/**
 * Get Current AI Model
 *
 * @return string
 */
function sr_ai_get_model() {

	return get_option( 'sr_ai_model', '' );

}

/**
 * Check API Key
 *
 * @return bool
 */
function sr_ai_has_api_key() {

	return ! empty( get_option( 'sr_ai_api_key', '' ) );

}