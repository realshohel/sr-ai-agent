<?php
/**
 * Floating AI Widget
 *
 * @package SR_AI_Agent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sr_ai_render_widget() {
	?>

	<div id="sr-ai-widget">

		<button id="sr-ai-widget-button" type="button">
			AI Support
		</button>

		<div id="sr-ai-widget-box">

			<div class="sr-ai-widget-header">

				<span>ShohelRanaWeb AI 🟢</span>

				<button id="sr-ai-widget-close" type="button">
					×
				</button>

			</div>

			<div id="sr-ai-widget-messages">

				<div class="sr-ai-message ai">
			      Welcome to ShohelRanaWeb | আমি আপনার Product, Service, Order, Price এবং Delivery সম্পর্কিত যেকোনো প্রশ্নের উত্তর দিতে প্রস্তুত। আজ আপনাকে কীভাবে সাহায্য করতে পারি?
				</div>

			</div>

			<div class="sr-ai-widget-footer">

				<textarea
					id="sr-ai-widget-input"
					rows="2"
					placeholder="Type your message..."></textarea>

				<button
					id="sr-ai-widget-send"
					type="button">

					Send

				</button>

			</div>

		</div>

	</div>

	<?php
}

add_action( 'wp_footer', 'sr_ai_render_widget' );