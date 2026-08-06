<?php
/**
 * Product Context Builder
 *
 * @package SR_AI_Agent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build Product Context
 *
 * @return string
 */
function sr_ai_get_product_context() {

	if ( ! class_exists( 'WooCommerce' ) ) {
		return '';
	}

	$products = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => -1,
			'orderby' => 'title',
			'order'   => 'ASC',
		)
	);

	if ( empty( $products ) ) {
		return '';
	}

	$context = '';

	$no_quantity_products = array(
		'Meta Ads & Boost',
		'Canva Premium Subscription',
		'YouTube Premium',
		'Gemini Pro',
	);

	foreach ( $products as $product ) {

		$title       = trim( $product->get_name() );
		$price       = html_entity_decode( wp_strip_all_tags( wc_price( $product->get_price() ) ) );
		$description = trim( wp_strip_all_tags( $product->get_short_description() ) );

		if ( empty( $description ) ) {
			$description = 'No short description available.';
		}

		$has_quantity = ! in_array( $title, $no_quantity_products, true );

		$context .= "========================================\n";
		$context .= "Product\n\n";

		if ( $has_quantity ) {

			$context .= "Title:\n{$title} 1000\n\n";
			$context .= "Quantity:\n1000\n\n";

		} else {

			$context .= "Title:\n{$title}\n\n";

		}

		$context .= "Price:\n{$price}\n\n";
		$context .= "Short Description:\n{$description}\n\n";

	}

	$context .= "========================================\n";

	return $context;

}