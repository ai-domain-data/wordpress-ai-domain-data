<?php
/**
 * Plugin Name: AI Domain Data
 * Plugin URI: https://github.com/ai-domain-data/wordpress-ai-domain-data
 * Description: Stop AI hallucination about your domain. Publish authoritative identity data that AI systems read directly from your site—no SaaS, no vendor lock-in.
 * Version: 0.1.1
 * Author: AI Domain Data Standard Contributors
 * Author URI: https://ai-domain-data.org
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ai-domain-data
 * Requires at least: 5.0
 * Tested up to: 6.8
 * Requires PHP: 7.4
 *
 * @package AI_Domain_Data
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Define plugin constants.
define( 'AIDD_VERSION', '0.1.1' );
define( 'AIDD_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'AIDD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * The core plugin class.
 */
require_once AIDD_PLUGIN_DIR . 'includes/class-ai-domain-data.php';

/**
 * Activation hook.
 */
function aidd_activate() {
	// Flush rewrite rules on activation.
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'aidd_activate' );

/**
 * Deactivation hook.
 */
function aidd_deactivate() {
	// Flush rewrite rules on deactivation.
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'aidd_deactivate' );

/**
 * Begins execution of the plugin.
 */
function aidd_run() {
	$plugin = new AIDD_Core();
	$plugin->run();
}
aidd_run();

