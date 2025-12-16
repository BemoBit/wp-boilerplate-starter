<?php
/**
 * Singleton Trait.
 *
 * @package WPBoilerplateStarter\Shared\Traits
 */

namespace WPBoilerplateStarter\Shared\Traits;

defined('ABSPATH') || exit;

/**
 * Trait SingletonTrait
 *
 * Provides singleton functionality for classes.
 */
trait SingletonTrait {

    /**
     * The single instance of the class.
     *
     * @var static|null
     */
    private static ?self $instance = null;

    /**
     * Get the single instance of the class.
     *
     * @return static
     */
    public static function getInstance(): static {
        if (null === self::$instance) {
            self::$instance = new static();
        }

        return self::$instance;
    }

    /**
     * Prevent cloning.
     *
     * @return void
     */
    private function __clone(): void {}

    /**
     * Prevent unserializing.
     *
     * @throws \Exception When trying to unserialize.
     * @return void
     */
    public function __wakeup(): void {
        throw new \Exception('Cannot unserialize singleton');
    }
}
