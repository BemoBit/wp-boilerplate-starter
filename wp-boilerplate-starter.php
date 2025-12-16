<?php
/**
 * Plugin Name: WP Boilerplate Starter
 * Plugin URI: https://github.com/your-username/wp-boilerplate-starter
 * Description: A modern WordPress plugin boilerplate with Feature-Based (DDD) architecture.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Author: Your Name
 * Author URI: https://your-website.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-boilerplate-starter
 * Domain Path: /languages
 *
 * @package WPBoilerplateStarter
 */

defined('ABSPATH') || exit;

/**
 * Plugin version.
 */
define('WP_BOILERPLATE_STARTER_VERSION', '1.0.0');

/**
 * Plugin directory path.
 */
define('WP_BOILERPLATE_STARTER_PATH', plugin_dir_path(__FILE__));

/**
 * Plugin directory URL.
 */
define('WP_BOILERPLATE_STARTER_URL', plugin_dir_url(__FILE__));

/**
 * Plugin basename.
 */
define('WP_BOILERPLATE_STARTER_BASENAME', plugin_basename(__FILE__));

/**
 * Autoloader.
 */
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
}

/**
 * Lifecycle hooks (must be in main file).
 */
register_activation_hook(__FILE__, [WPBoilerplateStarter\Core\Activator::class, 'activate']);
register_deactivation_hook(__FILE__, [WPBoilerplateStarter\Core\Deactivator::class, 'deactivate']);

/**
 * Bootstrap the plugin.
 */
add_action('plugins_loaded', function () {
    (new WPBoilerplateStarter\Core\Plugin())->boot();
});
