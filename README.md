<div align="center">
    <h1>Dynamic Components</h1>
</div>

<p align="center">
    <a href="https://packagist.org/packages/pjuros/dynamic-components"><img src="https://img.shields.io/packagist/v/pjuros/dynamic-components.svg?style=flat-square" alt="Packagist"></a>
    <a href="https://packagist.org/packages/pjuros/dynamic-components"><img src="https://img.shields.io/packagist/php-v/pjuros/dynamic-components.svg?style=flat-square" alt="PHP from Packagist"></a>
    <a href="https://packagist.org/packages/pjuros/dynamic-components"><img src="https://badge.laravel.cloud/badge/pjuros/dynamic-components?style=flat" alt="Laravel versions"></a>
    <a href="https://github.com/pjuros/dynamic-components/actions"><img alt="GitHub Workflow Status (main)" src="https://img.shields.io/github/actions/workflow/status/pjuros/dynamic-components/tests.yml?branch=main&label=Tests&style=flat-square"></a>
    <a href="https://packagist.org/packages/pjuros/dynamic-components"><img src="https://img.shields.io/packagist/dt/pjuros/dynamic-components.svg?style=flat-square" alt="Total Downloads"></a>
</p>

Table and form components for Laravel

## Installation

You can install the package via Composer:

```bash
composer require pjuros/dynamic-components
```

You may publish all of the package's resources at once:

```bash
php artisan vendor:publish --tag="dynamic-components"
```

Or, you may publish each resource individually:

### Publishing the Configuration File

```bash
php artisan vendor:publish --tag="dynamic-components-config"
```

### Publishing and Running the Migrations

```bash
php artisan vendor:publish --tag="dynamic-components-migrations"
php artisan migrate
```

### Publishing the Views

```bash
php artisan vendor:publish --tag="dynamic-components-views"
```

### Publishing the Translations

```bash
php artisan vendor:publish --tag="dynamic-components-lang"
```

### Publishing the Public Assets

```bash
php artisan vendor:publish --tag="dynamic-components-assets"
```

## Usage

<!-- Add a basic usage example here. -->

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Thank you for considering contributing to Dynamic Components! Please review our [contributing guide](.github/CONTRIBUTING.md) to get started.

## Security Vulnerabilities

Please review [our security policy](.github/SECURITY.md) on how to report security vulnerabilities.

## Credits

- [Petar Juros](https://github.com/pjuros)
- [All Contributors](../../contributors)

## License

Dynamic Components is open-sourced software licensed under the [MIT license](LICENSE.md).
