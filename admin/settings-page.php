<?php
/**
 * Plugin Settings Page
 *
 * @package SR_AI_Agent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add Admin Menu
 */
function sr_ai_agent_admin_menu() {

	add_menu_page(
		'SR AI Agent',
		'SR AI Agent',
		'manage_options',
		'sr-ai-agent',
		'sr_ai_agent_settings_page',
		'dashicons-format-chat',
		30
	);

}
add_action( 'admin_menu', 'sr_ai_agent_admin_menu' );

/**
 * Settings Page
 */
function sr_ai_agent_settings_page() {

	$provider = get_option( 'sr_ai_provider', 'gemini' );
	$api_key  = get_option( 'sr_ai_api_key', '' );
	$model    = get_option( 'sr_ai_model', '' );

	$status = sr_ai_check_connection();

	?>

	<div class="wrap sr-ai-agent-admin">

		<h1 class="wp-heading-inline">🤖 SR AI Agent</h1>

		<span style="float:right;font-size:14px;font-weight:600;margin-top:10px;">
			<?php echo esc_html( $status ); ?>
		</span>

		<hr class="wp-header-end">

		<form method="post" action="options.php">

			<?php settings_fields( 'sr_ai_agent_settings_group' ); ?>

			<table class="form-table">

				<tbody>

				<tr>

					<th scope="row">
						<label for="sr_ai_provider">AI Provider</label>
					</th>

					<td>

						<select
							id="sr_ai_provider"
							name="sr_ai_provider">

							<option value="openai" <?php selected( $provider, 'openai' ); ?>>
								OpenAI
							</option>

							<option value="gemini" <?php selected( $provider, 'gemini' ); ?>>
								Gemini
							</option>

							<option value="openrouter" <?php selected( $provider, 'openrouter' ); ?>>
								OpenRouter
							</option>

						</select>

					</td>

				</tr>

				<tr>

					<th scope="row">
						<label for="sr_ai_api_key">API Key</label>
					</th>

					<td>

						<input
							type="password"
							id="sr_ai_api_key"
							name="sr_ai_api_key"
							class="regular-text"
							value="<?php echo esc_attr( $api_key ); ?>">

						<button
							type="button"
							id="toggle-api-key"
							class="button">

							Show

						</button>

					</td>

				</tr>

				<tr>

					<th scope="row">
						<label for="sr_ai_model">Model</label>
					</th>

<td>

    <select
        id="sr_ai_model"
        name="sr_ai_model">

        <option value="">Select Model</option>

        <!-- =========================
             OpenAI
        ========================== -->
        

         <option value="gpt-5.6" <?php selected( $model, 'gpt-5.6' ); ?>>
            GPT-5.6
        </option>

        <option value="gpt-5.6-sol" <?php selected( $model, 'gpt-5.6-sol' ); ?>>
            GPT-5.6 Sol
        </option>

        <option value="gpt-5.6-terra" <?php selected( $model, 'gpt-5.6-terra' ); ?>>
              GPT-5.6 Terra
        </option>

        <option value="gpt-5.6-luna" <?php selected( $model, 'gpt-5.6-luna' ); ?>>
    GPT-5.6 Luna
        </option>
        
        

        <!-- =========================
             Gemini
        ========================== -->

        <option value="gemini-2.5-pro" <?php selected( $model, 'gemini-2.5-pro' ); ?>>
            Gemini 2.5 Pro
        </option>

        <option value="gemini-2.5-flash" <?php selected( $model, 'gemini-2.5-flash' ); ?>>
            Gemini 2.5 Flash
        </option>

        <option value="gemini-2.5-flash-lite" <?php selected( $model, 'gemini-2.5-flash-lite' ); ?>>
            Gemini 2.5 Flash Lite
        </option>

        <!-- =========================
             OpenRouter
        ========================== -->

        <option value="openai/gpt-5.5" <?php selected( $model, 'openai/gpt-5.5' ); ?>>
            OpenRouter - GPT-5.5
        </option>

        <option value="openai/gpt-5-mini" <?php selected( $model, 'openai/gpt-5-mini' ); ?>>
            OpenRouter - GPT-5 Mini
        </option>

        <option value="openai/gpt-5-nano" <?php selected( $model, 'openai/gpt-5-nano' ); ?>>
            OpenRouter - GPT-5 Nano
        </option>

    </select>

</td>



				</tr>

				</tbody>

			</table>

			<?php submit_button( 'Save Changes' ); ?>

		</form>

	</div>

	<?php
}