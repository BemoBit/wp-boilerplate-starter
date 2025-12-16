<?php
/**
 * Example Feature Provider.
 *
 * This is a sample feature to demonstrate the Feature-Based architecture.
 * You can use this as a template for creating your own features.
 *
 * @package WPBoilerplateStarter\Features\Example
 */

namespace WPBoilerplateStarter\Features\Example;

defined('ABSPATH') || exit;

use WPBoilerplateStarter\Shared\Abstracts\AbstractProvider;

/**
 * Class ExampleProvider
 *
 * Registers all hooks and filters for the Example feature.
 */
class ExampleProvider extends AbstractProvider {

    /**
     * Register the feature.
     *
     * @return void
     */
    public function register(): void {
        // Register hooks based on context
        add_action('init', [$this, 'init']);

        // Admin-only hooks
        if ($this->isAdmin()) {
            add_action('admin_menu', [$this, 'addAdminMenu']);
            add_action('admin_enqueue_scripts', [$this, 'enqueueAdminAssets']);
        }

        // Frontend-only hooks
        if (!$this->isAdmin()) {
            add_action('wp_enqueue_scripts', [$this, 'enqueueFrontendAssets']);
        }

        // REST API hooks
        add_action('rest_api_init', [$this, 'registerRestRoutes']);
    }

    /**
     * Initialize the feature.
     *
     * @return void
     */
    public function init(): void {
        // Register custom post types, taxonomies, shortcodes, etc.
    }

    /**
     * Add admin menu items.
     *
     * @return void
     */
    public function addAdminMenu(): void {
        // Example: Add a submenu page
        // add_submenu_page(
        //     'options-general.php',
        //     __('Example Settings', 'wp-boilerplate-starter'),
        //     __('Example', 'wp-boilerplate-starter'),
        //     'manage_wp_boilerplate_starter',
        //     'wp-boilerplate-starter-example',
        //     [$this, 'renderAdminPage']
        // );
    }

    /**
     * Render admin page.
     *
     * @return void
     */
    public function renderAdminPage(): void {
        // Load admin view
        // include WP_BOILERPLATE_STARTER_PATH . 'views/example/settings.php';
    }

    /**
     * Enqueue admin assets.
     *
     * @param string $hook Current admin page hook.
     * @return void
     */
    public function enqueueAdminAssets(string $hook): void {
        // Only load on specific pages
        // if ('settings_page_wp-boilerplate-starter-example' !== $hook) {
        //     return;
        // }
        //
        // wp_enqueue_style(
        //     'wp-boilerplate-starter-admin',
        //     WP_BOILERPLATE_STARTER_URL . 'assets/css/admin.css',
        //     [],
        //     WP_BOILERPLATE_STARTER_VERSION
        // );
    }

    /**
     * Enqueue frontend assets.
     *
     * @return void
     */
    public function enqueueFrontendAssets(): void {
        // wp_enqueue_style(
        //     'wp-boilerplate-starter-frontend',
        //     WP_BOILERPLATE_STARTER_URL . 'assets/css/frontend.css',
        //     [],
        //     WP_BOILERPLATE_STARTER_VERSION
        // );
    }

    /**
     * Register REST API routes.
     *
     * @return void
     */
    public function registerRestRoutes(): void {
        // Example: Register a REST route
        // register_rest_route('wp-boilerplate-starter/v1', '/example', [
        //     'methods'             => 'GET',
        //     'callback'            => [$this, 'handleRestRequest'],
        //     'permission_callback' => [$this, 'checkRestPermission'],
        // ]);
    }
}
