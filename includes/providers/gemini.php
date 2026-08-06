<?php
/**
 * Gemini Provider
 *
 * @package SR_AI_Agent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Generate Response From Gemini
 *
 * @param string $message User Message.
 *
 * @return array
 */
function sr_ai_gemini_generate( $message ) {

	$api_key = trim( get_option( 'sr_ai_api_key', '' ) );
	$model   = trim( get_option( 'sr_ai_model', 'gemini-2.5-pro' ) );

	if ( empty( $api_key ) ) {

		return array(
			'success' => false,
			'message' => 'Gemini API Key is missing.',
		);

	}

	$url = sprintf(
		'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
		rawurlencode( $model ),
		rawurlencode( $api_key )
	);
	
	
	
	$prompt = sr_ai_build_system_prompt();

$body = array(
	'contents' => array(
		array(
			'parts' => array(
				array(
					'text' => $prompt . "\n\nCustomer Question:\n" . $message,
				),
			),
		),
	),
	'generationConfig' => array(
		'maxOutputTokens' => 500,
	),
);
	
     

	$response = wp_remote_post(
		$url,
		array(
			'headers' => array(
				'Content-Type' => 'application/json',
			),
			'body'    => wp_json_encode( $body ),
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

	if (
		empty(
			$data['candidates'][0]['content']['parts'][0]['text']
		)
	) {

		return array(
			'success' => false,
			'message' => 'No response received from Gemini.',
		);

	}

	return array(
		'success' => true,
		'message' => $data['candidates'][0]['content']['parts'][0]['text'],
	);

}