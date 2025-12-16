<?php
/**
 * Dependency Injection Container Configuration.
 *
 * This file defines how services are instantiated and wired together.
 * When using a DI container like PHP-DI, add your definitions here.
 *
 * @package WPBoilerplateStarter\Config
 */

defined('ABSPATH') || exit;

/**
 * Container definitions.
 *
 * Example with PHP-DI:
 *
 * use function DI\autowire;
 * use function DI\get;
 *
 * return [
 *     // Interfaces to implementations
 *     LoggerInterface::class => autowire(FileLogger::class),
 *
 *     // Services with dependencies
 *     ExampleService::class => autowire()
 *         ->constructorParameter('logger', get(LoggerInterface::class)),
 *
 *     // Providers
 *     ExampleProvider::class => autowire(),
 * ];
 */

return [
    // Add your container definitions here
];
