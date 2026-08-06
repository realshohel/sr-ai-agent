<?php
/**
 * OpenRouter Provider
 *
 * @package SR_AI_Agent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate Response From OpenRouter
 *
 * @param string $message User Message.
 *
 * @return array
 */
function sr_ai_openrouter_generate( $message ) {

	$api_key = trim( get_option( 'sr_ai_api_key', '' ) );
	$model   = trim( get_option( 'sr_ai_model', 'openai/gpt-5.5' ) );

	if ( empty( $api_key ) ) {

		return array(
			'success' => false,
			'message' => 'OpenRouter API Key is missing.',
		);

	}

	$response = wp_remote_post(
		'https://openrouter.ai/api/v1/chat/completions',
		array(
			'headers' => array(
				'Authorization' => 'Bearer ' . $api_key,
				'Content-Type'  => 'application/json',
			),


           'body' => wp_json_encode(
          array(
        'model'      => $model,
        
        'messages' => array(

    array(
        'role'    => 'system',
        'content' => sr_ai_build_system_prompt(),
    ),

    array(
        'role'    => 'user',
        'content' => $message,
    ),

    ),
        
        
        'max_tokens' => 500,
    )
    ),



			'timeout' => 30,
		)
	);

	if ( is_wp_error( $response ) ) {

		return array(
			'success' => false,
			'message' => $response->get_error_message(),
		);

	}

	$status = wp_remote_retrieve_response_code( $response );

    if ( 200 !== $status ) {

    return array(
        'success' => false,
        'message' => wp_remote_retrieve_body( $response ),
    );

    }

	$data = json_decode(
		wp_remote_retrieve_body( $response ),
		true
	);

	if ( empty( $data['choices'][0]['message']['content'] ) ) {

		return array(
			'success' => false,
			'message' => 'No response received from OpenRouter.',
		);

	}

	return array(
		'success' => true,
		'message' => trim( $data['choices'][0]['message']['content'] ),
	);

}