<?php
/**
 * Main plugin bootstrapper class.
 *
 * @package WPBoilerplateStarter\Core
 */

namespace WPBoilerplateStarter\Core;

defined('ABSPATH') || exit;

/**
 * Class Plugin
 *
 * Main bootstrapper class that initializes the plugin.
 */
class Plugin {

    /**
     * Service providers to register.
     *
     * @var array<class-string>
     */
    private array $providers = [
        // Register your feature providers here:
        // \WPBoilerplateStarter\Features\Example\ExampleProvider::class,
    ];

    /**
     * Boot the plugin.
     *
     * @return void
     */
    public function boot(): void {
        $this->loadTextdomain();
        $this->registerProviders();
    }

    /**
     * Load plugin textdomain for translations.
     *
     * @return void
     */
    private function loadTextdomain(): void {
        load_plugin_textdomain(
            'wp-boilerplate-starter',
            false,
            dirname(WP_BOILERPLATE_STARTER_BASENAME) . '/languages'
        );
    }

    /**
     * Register all service providers.
     *
     * @return void
     */
    private function registerProviders(): void {
        foreach ($this->providers as $providerClass) {
            if (class_exists($providerClass)) {
                $provider = new $providerClass();
                $provider->register();
            }
        }
    }
}
