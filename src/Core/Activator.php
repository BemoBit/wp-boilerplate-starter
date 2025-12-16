<?php
/**
 * Plugin activator class.
 *
 * @package WPBoilerplateStarter\Core
 */

namespace WPBoilerplateStarter\Core;

defined('ABSPATH') || exit;

/**
 * Class Activator
 *
 * Handles plugin activation tasks.
 */
class Activator {

    /**
     * Run activation tasks.
     *
     * @return void
     */
    public static function activate(): void {
        self::checkRequirements();
        self::setDefaultOptions();
        self::addCapabilities();
        self::scheduleCronEvents();
        self::flushRewriteRules();
    }

    /**
     * Check plugin requirements.
     *
     * @return void
     */
    private static function checkRequirements(): void {
        if (version_compare(PHP_VERSION, '8.1', '<')) {
            wp_die(
                esc_html__('WP Boilerplate Starter requires PHP 8.1 or higher.', 'wp-boilerplate-starter'),
                esc_html__('Plugin Activation Error', 'wp-boilerplate-starter'),
                ['back_link' => true]
            );
        }

        if (version_compare(get_bloginfo('version'), '6.0', '<')) {
            wp_die(
                esc_html__('WP Boilerplate Starter requires WordPress 6.0 or higher.', 'wp-boilerplate-starter'),
                esc_html__('Plugin Activation Error', 'wp-boilerplate-starter'),
                ['back_link' => true]
            );
        }
    }

    /**
     * Set default plugin options.
     *
     * @return void
     */
    private static function setDefaultOptions(): void {
        add_option('wp_boilerplate_starter_version', WP_BOILERPLATE_STARTER_VERSION);
        add_option('wp_boilerplate_starter_settings', self::getDefaultSettings());
    }

    /**
     * Get default settings.
     *
     * @return array<string, mixed>
     */
    private static function getDefaultSettings(): array {
        return [
            'enabled' => true,
        ];
    }

    /**
     * Add custom capabilities.
     *
     * @return void
     */
    private static function addCapabilities(): void {
        $admin = get_role('administrator');
        if ($admin) {
            $admin->add_cap('manage_wp_boilerplate_starter');
        }
    }

    /**
     * Schedule cron events.
     *
     * @return void
     */
    private static function scheduleCronEvents(): void {
        // Example: Schedule a daily cleanup task
        // if (!wp_next_scheduled('wp_boilerplate_starter_daily_cleanup')) {
        //     wp_schedule_event(time(), 'daily', 'wp_boilerplate_starter_daily_cleanup');
        // }
    }

    /**
     * Flush rewrite rules.
     *
     * @return void
     */
    private static function flushRewriteRules(): void {
        flush_rewrite_rules();
    }
}
