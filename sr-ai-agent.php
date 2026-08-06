<?php
/**
 * Plugin Name: SR AI Agent
 * Plugin URI: https://shohelranaweb.com
 * Description: A lightweight and extensible AI Agent for WordPress with support for OpenAI, Gemini, and OpenRouter.
 * Version: 1.0.2
 * Author: Shohel Rana
 * Author URI: https://shohelranaweb.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sr-ai-agent
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
|--------------------------------------------------------------------------
| Plugin Constants
|--------------------------------------------------------------------------
*/

define( 'SR_AI_AGENT_VERSION', '1.0.2' );

define( 'SR_AI_AGENT_FILE', __FILE__ );

define( 'SR_AI_AGENT_PATH', plugin_dir_path( __FILE__ ) );

define( 'SR_AI_AGENT_URL', plugin_dir_url( __FILE__ ) );


/*
|--------------------------------------------------------------------------
| Include Required Files
|--------------------------------------------------------------------------
*/

require_once SR_AI_AGENT_PATH . 'admin/register-settings.php';
require_once SR_AI_AGENT_PATH . 'admin/settings-page.php';

require_once SR_AI_AGENT_PATH . 'includes/helper.php';
require_once SR_AI_AGENT_PATH . 'includes/system-prompt.php';
require_once SR_AI_AGENT_PATH . 'includes/product-context.php';
require_once SR_AI_AGENT_PATH . 'includes/ai-engine.php';
require_once SR_AI_AGENT_PATH . 'includes/ajax-chat.php';

require_once SR_AI_AGENT_PATH . 'templates/widget.php';
require_once SR_AI_AGENT_PATH . 'includes/providers/openai.php';
require_once SR_AI_AGENT_PATH . 'includes/providers/gemini.php';
require_once SR_AI_AGENT_PATH . 'includes/providers/openrouter.php';


/*
|--------------------------------------------------------------------------
| Load Admin Assets
|--------------------------------------------------------------------------
*/


function sr_ai_agent_admin_assets( $hook ) {

	if ( strpos( $hook, 'sr-ai-agent' ) === false ) {
		return;
	}

	// Admin CSS
	wp_enqueue_style(
		'sr-ai-agent-admin',
		SR_AI_AGENT_URL . 'assets/css/admin.css',
		array(),
		SR_AI_AGENT_VERSION
	);

	// Admin JavaScript
	wp_enqueue_script(
		'sr-ai-agent-admin',
		SR_AI_AGENT_URL . 'assets/js/admin.js',
		array( 'jquery' ),
		SR_AI_AGENT_VERSION,
		true
	);

}


add_action( 'admin_enqueue_scripts', 'sr_ai_agent_admin_assets' );


/*
|--------------------------------------------------------------------------
| Load Frontend Assets
|--------------------------------------------------------------------------
*/


function sr_ai_agent_frontend_assets() {

    wp_enqueue_style(
        'sr-ai-agent-widget',
        SR_AI_AGENT_URL . 'assets/css/widget.css',
        array(),
        SR_AI_AGENT_VERSION
    );

    wp_enqueue_script(
        'sr-ai-agent-widget',
        SR_AI_AGENT_URL . 'assets/js/widget.js',
        array(),
        SR_AI_AGENT_VERSION,
        true
    );

    wp_localize_script(
        'sr-ai-agent-widget',
        'sr_ai_agent',
        array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'sr_ai_chat_nonce' ),
        )
    );

}
add_action( 'wp_enqueue_scripts', 'sr_ai_agent_frontend_assets' );





/*
|--------------------------------------------------------------------------
| Plugin Activation
|--------------------------------------------------------------------------
*/

function sr_ai_agent_activate() {

	if ( get_option( 'sr_ai_provider' ) === false ) {
		update_option( 'sr_ai_provider', 'gemini' );
	}

}
register_activation_hook( __FILE__, 'sr_ai_agent_activate' );


/*
|--------------------------------------------------------------------------
| Plugin Deactivation
|--------------------------------------------------------------------------
*/

function sr_ai_agent_deactivate() {

	// Reserved for future use.

}
register_deactivation_hook( __FILE__, 'sr_ai_agent_deactivate' );