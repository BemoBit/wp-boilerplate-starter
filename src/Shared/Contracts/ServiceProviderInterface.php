<?php
/**
 * Service Provider Interface.
 *
 * @package WPBoilerplateStarter\Shared\Contracts
 */

namespace WPBoilerplateStarter\Shared\Contracts;

defined('ABSPATH') || exit;

/**
 * Interface ServiceProviderInterface
 *
 * All feature providers must implement this interface.
 */
interface ServiceProviderInterface {

    /**
     * Register the service provider.
     *
     * This method is called during plugin bootstrap to register
     * hooks, filters, and other WordPress integrations.
     *
     * @return void
     */
    public function register(): void;
}
