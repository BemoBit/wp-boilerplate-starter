<?php
/**
 * Plugin deactivator class.
 *
 * @package WPBoilerplateStarter\Core
 */

namespace WPBoilerplateStarter\Core;

defined('ABSPATH') || exit;

/**
 * Class Deactivator
 *
 * Handles plugin deactivation tasks.
 */
class Deactivator {

    /**
     * Run deactivation tasks.
     *
     * @return void
     */
    public static function deactivate(): void {
        self::clearScheduledEvents();
        self::clearTransients();
        self::flushRewriteRules();
    }

    /**
     * Clear scheduled cron events.
     *
     * @return void
     */
    private static function clearScheduledEvents(): void {
        // Example: Clear scheduled cleanup task
        // wp_clear_scheduled_hook('wp_boilerplate_starter_daily_cleanup');
    }

    /**
     * Clear plugin transients.
     *
     * @return void
     */
    private static function clearTransients(): void {
        // Example: Delete plugin transients
        // delete_transient('wp_boilerplate_starter_cache');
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
