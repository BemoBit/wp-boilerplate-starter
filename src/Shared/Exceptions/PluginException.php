<?php
/**
 * Plugin Exception class.
 *
 * @package WPBoilerplateStarter\Shared\Exceptions
 */

namespace WPBoilerplateStarter\Shared\Exceptions;

defined('ABSPATH') || exit;

/**
 * Class PluginException
 *
 * Base exception class for the plugin.
 */
class PluginException extends \Exception {

    /**
     * Create a new plugin exception.
     *
     * @param string          $message  Exception message.
     * @param int             $code     Exception code.
     * @param \Throwable|null $previous Previous exception.
     */
    public function __construct(
        string $message = '',
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}
