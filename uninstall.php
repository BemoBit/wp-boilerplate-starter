<?php
/**
 * Plugin uninstall handler.
 *
 * This file runs when the plugin is deleted from WordPress.
 * It should remove all plugin data from the database.
 *
 * @package WPBoilerplateStarter
 */

// Exit if not called by WordPress.
defined('WP_UNINSTALL_PLUGIN') || exit;

/**
 * Delete plugin options.
 */
delete_option('wp_boilerplate_starter_version');
delete_option('wp_boilerplate_starter_settings');

/**
 * Delete custom database tables.
 *
 * Example:
 * global $wpdb;
 * $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}boilerplate_table");
 */

/**
 * Delete user meta.
 *
 * Example:
 * delete_metadata('user', 0, 'wp_boilerplate_starter_preferences', '', true);
 */

/**
 * Remove custom capabilities.
 */
$admin = get_role('administrator');
if ($admin) {
    $admin->remove_cap('manage_wp_boilerplate_starter');
}

/**
 * Clear any remaining transients.
 *
 * Example:
 * delete_transient('wp_boilerplate_starter_cache');
 */

/**
 * Clear scheduled cron events.
 *
 * Example:
 * wp_clear_scheduled_hook('wp_boilerplate_starter_daily_cleanup');
 */
