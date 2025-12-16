<?php
/**
 * PHPUnit bootstrap file.
 *
 * @package WPBoilerplateStarter\Tests
 */

// Composer autoloader.
require_once dirname(__DIR__) . '/vendor/autoload.php';

/**
 * For integration tests, you'll need to load the WordPress test suite.
 *
 * Example setup:
 *
 * $_tests_dir = getenv('WP_TESTS_DIR');
 *
 * if (!$_tests_dir) {
 *     $_tests_dir = rtrim(sys_get_temp_dir(), '/\\') . '/wordpress-tests-lib';
 * }
 *
 * if (!file_exists("{$_tests_dir}/includes/functions.php")) {
 *     echo "Could not find {$_tests_dir}/includes/functions.php\n";
 *     exit(1);
 * }
 *
 * // Give access to tests_add_filter() function.
 * require_once "{$_tests_dir}/includes/functions.php";
 *
 * // Manually load the plugin.
 * tests_add_filter('muplugins_loaded', function() {
 *     require dirname(__DIR__) . '/wp-boilerplate-starter.php';
 * });
 *
 * // Start up the WP testing environment.
 * require "{$_tests_dir}/includes/bootstrap.php";
 */
