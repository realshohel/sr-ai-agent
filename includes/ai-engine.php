<?php
/**
 * AI Engine
 *
 * Handles AI provider routing.
 *
 * @package SR_AI_Agent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate AI Response
 *
 * @param string $message User message.
 *
 * @return array
 */
function sr_ai_generate_response( $message ) {

	$provider = get_option( 'sr_ai_provider', 'gemini' );

	switch ( $provider ) {

		case 'openai':
			return sr_ai_openai_generate( $message );

		case 'gemini':
			return sr_ai_gemini_generate( $message );

		case 'openrouter':
			return sr_ai_openrouter_generate( $message );

		default:

			return array(
				'success' => false,
				'message' => 'Invalid AI provider.',
			);

	}

}





/**
 * Check AI Connection
 *
 * @return string
 */
function sr_ai_check_connection() {

	$provider = get_option( 'sr_ai_provider', 'gemini' );

	switch ( $provider ) {

		case 'openai':
			$result = sr_ai_openai_generate( 'Hi' );
			break;

		case 'gemini':
			$result = sr_ai_gemini_generate( 'Hi' );
			break;

		case 'openrouter':
			$result = sr_ai_openrouter_generate( 'Hi' );
			break;

		default:
			return '🔴 Disconnected';

	}

	if ( ! empty( $result['success'] ) ) {
		return '🟢 Connected';
	}

	return '🔴 Disconnected';

}