<?php
/**
 * Abstract Provider class.
 *
 * @package WPBoilerplateStarter\Shared\Abstracts
 */

namespace WPBoilerplateStarter\Shared\Abstracts;

defined('ABSPATH') || exit;

use WPBoilerplateStarter\Shared\Contracts\ServiceProviderInterface;

/**
 * Class AbstractProvider
 *
 * Base class for all service providers.
 */
abstract class AbstractProvider implements ServiceProviderInterface {

    /**
     * Register the service provider.
     *
     * @return void
     */
    abstract public function register(): void;

    /**
     * Check if current request is admin.
     *
     * @return bool
     */
    protected function isAdmin(): bool {
        return is_admin();
    }

    /**
     * Check if current request is REST API.
     *
     * @return bool
     */
    protected function isRestRequest(): bool {
        return defined('REST_REQUEST') && REST_REQUEST;
    }

    /**
     * Check if current request is AJAX.
     *
     * @return bool
     */
    protected function isAjax(): bool {
        return wp_doing_ajax();
    }

    /**
     * Check if current request is cron.
     *
     * @return bool
     */
    protected function isCron(): bool {
        return wp_doing_cron();
    }
}
