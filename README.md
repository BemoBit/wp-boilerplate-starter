# WP Boilerplate Starter

A modern WordPress plugin boilerplate with **Feature-Based (DDD) architecture** for building scalable, maintainable plugins.

## Features

- **PHP 8.1+** with modern syntax (enums, readonly, typed properties)
- **PSR-4 autoloading** via Composer
- **Feature-Based architecture** (Vertical Slicing / DDD)
- **Service Provider pattern** for modular hook registration
- **WordPress Coding Standards** (WPCS) configuration
- **PHPUnit** testing setup
- **@wordpress/scripts** for asset building

## Requirements

- PHP 8.1 or higher
- WordPress 6.0 or higher
- Composer
- Node.js 18+ (for asset building)

## Installation

1. Clone this repository into your `wp-content/plugins` directory:

```bash
cd wp-content/plugins
git clone https://github.com/your-username/wp-boilerplate-starter.git
```

2. Install PHP dependencies:

```bash
cd wp-boilerplate-starter
composer install
```

3. Install Node.js dependencies (optional, for asset building):

```bash
npm install
```

4. Activate the plugin in WordPress admin.

## Directory Structure

```
wp-boilerplate-starter/
├── wp-boilerplate-starter.php    # Entry point
├── uninstall.php                 # Cleanup on deletion
├── composer.json                 # PHP dependencies
├── package.json                  # JS/CSS build tools
├── .phpcs.xml.dist               # WPCS linting config
├── phpunit.xml.dist              # Test config
│
├── src/
│   ├── Core/                     # Plugin bootstrap & lifecycle
│   │   ├── Plugin.php            # Main bootstrapper
│   │   ├── Activator.php         # Activation tasks
│   │   └── Deactivator.php       # Deactivation tasks
│   │
│   ├── Features/                 # Domain features (vertical slices)
│   │   └── {FeatureName}/        # Each feature is self-contained
│   │       ├── Admin/            # Admin UI
│   │       ├── Api/              # REST API controllers
│   │       ├── Frontend/         # Public-facing logic
│   │       ├── Models/           # Data models
│   │       ├── Services/         # Business logic
│   │       ├── Data/             # DTOs
│   │       └── {Feature}Provider.php
│   │
│   ├── Shared/                   # Cross-cutting concerns
│   │   ├── Contracts/            # Interfaces
│   │   ├── Abstracts/            # Abstract classes
│   │   ├── Traits/               # Reusable traits
│   │   ├── Enums/                # PHP 8.1+ Enums
│   │   ├── Exceptions/           # Custom exceptions
│   │   └── Utils/                # Helpers
│   │
│   └── Infrastructure/           # Technical services
│       ├── Database/             # Migrations, schemas
│       ├── Cache/                # Caching layer
│       ├── Queue/                # Background jobs
│       └── Http/                 # HTTP client wrappers
│
├── resources/                    # Source files (SCSS, JS source)
├── assets/                       # Compiled CSS/JS (gitignored)
├── templates/                    # Theme-overridable templates
├── views/                        # Internal admin views
├── languages/                    # i18n files
├── config/                       # DI container config
├── tests/                        # Unit & Integration tests
└── bin/                          # CLI scripts
```

## Creating a New Feature

1. Create a new directory under `src/Features/`:

```
src/Features/YourFeature/
├── Admin/
├── Api/
├── Frontend/
├── Services/
├── Data/
└── YourFeatureProvider.php
```

2. Create the Provider class:

```php
<?php
namespace WPBoilerplateStarter\Features\YourFeature;

use WPBoilerplateStarter\Shared\Abstracts\AbstractProvider;

class YourFeatureProvider extends AbstractProvider {
    public function register(): void {
        add_action('init', [$this, 'init']);
        // Add more hooks as needed
    }

    public function init(): void {
        // Feature initialization
    }
}
```

3. Register the provider in `src/Core/Plugin.php`:

```php
private array $providers = [
    \WPBoilerplateStarter\Features\YourFeature\YourFeatureProvider::class,
];
```

## Feature Communication

Features should communicate via WordPress hooks, not direct service injection:

```php
// In FeatureA - Fire an event
do_action('wp_boilerplate_starter_something_happened', $data);

// In FeatureB - Listen to the event
add_action('wp_boilerplate_starter_something_happened', [$this, 'handleEvent']);
```

## Available Commands

### PHP

```bash
# Install dependencies
composer install

# Run linting
composer lint

# Fix linting issues
composer lint:fix

# Run tests
composer test

# Run unit tests only
composer test:unit
```

### JavaScript/CSS

```bash
# Install dependencies
npm install

# Start development build (watch mode)
npm start

# Production build
npm run build

# Lint JavaScript
npm run lint:js

# Lint CSS
npm run lint:css
```

## Customization

1. **Rename the plugin**: Update the following:
   - Folder name
   - Main plugin file name
   - Plugin header in main file
   - Namespace in all PHP files (`WPBoilerplateStarter` → `YourNamespace`)
   - Text domain (`wp-boilerplate-starter` → `your-text-domain`)
   - Constants prefix (`WP_BOILERPLATE_STARTER_` → `YOUR_PREFIX_`)
   - Composer autoload namespace in `composer.json`

2. **Add DI Container**: Install PHP-DI or similar:
   ```bash
   composer require php-di/php-di
   ```
   Then configure in `config/container.php`.

## Security

This boilerplate follows WordPress security best practices:

- Direct file access prevention (`defined('ABSPATH') || exit;`)
- Capability checks (`current_user_can()`)
- Nonce verification (`wp_verify_nonce()`)
- Data sanitization (`sanitize_*()` functions)
- Output escaping (`esc_*()` functions)
- Prepared SQL statements (`$wpdb->prepare()`)

## License

GPL-2.0-or-later

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request
