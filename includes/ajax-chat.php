<?php
/**
 * AJAX Chat Handler
 *
 * @package SR_AI_Agent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle AI Chat Request
 */
function sr_ai_agent_ajax_chat() {

	// Verify Security Nonce
	check_ajax_referer( 'sr_ai_chat_nonce', 'nonce' );

	// Get User Message
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	// Empty Message Check
	if ( empty( $message ) ) {

		wp_send_json_error(
			array(
				'message' => 'Message cannot be empty.',
			)
		);

	}

	// Generate AI Response
	$response = sr_ai_generate_response( $message );

	// Return Success
	if ( ! empty( $response['success'] ) ) {

		wp_send_json_success(
			array(
				'message' => $response['message'],
			)
		);

	}

	// Return Error
	wp_send_json_error(
		array(
			'message' => $response['message'],
		)
	);

}

// Logged In Users
add_action( 'wp_ajax_sr_ai_chat', 'sr_ai_agent_ajax_chat' );

// Visitors
add_action( 'wp_ajax_nopriv_sr_ai_chat', 'sr_ai_agent_ajax_chat' );