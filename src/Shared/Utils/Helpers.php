<?php
/**
 * Helper functions.
 *
 * @package WPBoilerplateStarter\Shared\Utils
 */

namespace WPBoilerplateStarter\Shared\Utils;

defined('ABSPATH') || exit;

/**
 * Class Helpers
 *
 * Static helper methods for the plugin.
 */
class Helpers {

    /**
     * Get plugin option.
     *
     * @param string $key     Option key.
     * @param mixed  $default Default value.
     * @return mixed
     */
    public static function getOption(string $key, mixed $default = null): mixed {
        $options = get_option('wp_boilerplate_starter_settings', []);
        return $options[$key] ?? $default;
    }

    /**
     * Update plugin option.
     *
     * @param string $key   Option key.
     * @param mixed  $value Option value.
     * @return bool
     */
    public static function updateOption(string $key, mixed $value): bool {
        $options = get_option('wp_boilerplate_starter_settings', []);
        $options[$key] = $value;
        return update_option('wp_boilerplate_starter_settings', $options);
    }

    /**
     * Check if current user has plugin capability.
     *
     * @return bool
     */
    public static function currentUserCan(): bool {
        return current_user_can('manage_wp_boilerplate_starter');
    }

    /**
     * Get asset URL.
     *
     * @param string $path Asset path relative to assets directory.
     * @return string
     */
    public static function assetUrl(string $path): string {
        return WP_BOILERPLATE_STARTER_URL . 'assets/' . ltrim($path, '/');
    }

    /**
     * Get asset path.
     *
     * @param string $path Asset path relative to assets directory.
     * @return string
     */
    public static function assetPath(string $path): string {
        return WP_BOILERPLATE_STARTER_PATH . 'assets/' . ltrim($path, '/');
    }

    /**
     * Get template path.
     *
     * @param string $template Template name.
     * @return string
     */
    public static function templatePath(string $template): string {
        $theme_path = get_stylesheet_directory() . '/wp-boilerplate-starter/' . $template;
        $plugin_path = WP_BOILERPLATE_STARTER_PATH . 'templates/' . $template;

        return file_exists($theme_path) ? $theme_path : $plugin_path;
    }

    /**
     * Load a template.
     *
     * @param string              $template Template name.
     * @param array<string,mixed> $args     Template arguments.
     * @return void
     */
    public static function loadTemplate(string $template, array $args = []): void {
        $path = self::templatePath($template);

        if (file_exists($path)) {
            extract($args, EXTR_SKIP);
            include $path;
        }
    }
}
