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

Livewire 4 form and table base classes for Laravel 12 and 13, with Tabler views and English and Croatian translations.

## Installation

You can install the package via Composer:

```bash
composer require pjuros/dynamic-components
```

Load Tabler CSS and JavaScript and the Tabler Icons webfont in your application layout. Date inputs use `window.flatpickr` when available. Load the Flatpickr stylesheet and any locale you select in `date_locale`. Livewire provides Alpine.js.

The service provider registers views and translations automatically. Publish only the resources you need to customize.

### Publishing the Configuration File

```bash
php artisan vendor:publish --tag="dynamic-components-config"
```

### Publishing and Running the Migrations

Authenticated tables store column visibility and order by default. For a new installation with a standard `users.id` key, publish the migration once. Skip this step if you already have `dt_column_preferences` with `sort_order`, or if you disable preferences.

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

## Usage

Define the concrete Livewire components in your application. They keep your model, query, validation rules, routes and authorization in the host project.

```php
namespace App\Livewire;

use App\Models\Customer;
use Pjuros\DynamicComponents\DynamicForm\DynamicForm;
use Pjuros\DynamicComponents\DynamicForm\Field;

class CustomerForm extends DynamicForm
{
    protected string $model = Customer::class;
    protected string $title = 'New customer';
    protected string $titleField = 'name';
    protected string $routeAfterClose = 'customers.index';

    public function fields(): array
    {
        return [
            Field::create()->label('Name')->model('name')->validation('required|string|max:255'),
        ];
    }
}
```

Render `<livewire:customer-form />` to create a record or `<livewire:customer-form :rowId="$customer->id" />` to edit one. Set `$idField` to look up another key such as `uid`. Save redirects to the close route unless you set `$routeAfterCreate` or `$routeAfterEdit`. Deletion requires `$enableDelete = true`. Forms check `view`, `create`, `update` and `delete` when a policy is registered. Otherwise, protect the component in the host application or override `authorizeRow()`.

Use `FieldType::DATE` with a date cast, `FieldType::MULTISELECT` with an array cast, and `FieldType::PASSWORD` with a hashed cast. Select options are arrays of `['id' => ..., 'name' => ...]`. Configure the date format and currency separators in `config/dynamic-components.php`.

```php
namespace App\Livewire;

use App\Models\Customer;
use Pjuros\DynamicComponents\DynamicTable\Column;
use Pjuros\DynamicComponents\DynamicTable\DynamicTable;
use Illuminate\Database\Eloquent\Builder;

class Customers extends DynamicTable
{
    public function query(): Builder
    {
        return Customer::query();
    }

    public function columns(): array
    {
        return [
            Column::create()->title('Name')->field('name')->sortable()->searchable(),
        ];
    }
}
```

Render `<livewire:customers />`. Use `hidden()` to exclude a column from the picker or `visible(false)` to let users opt in. `field()` accepts separate display, sort and search fields. Supply only trusted SQL expressions for search. The default view escapes ordinary values. `dataFormatters()` return HTML, so escape user content with `e()` inside those callbacks.

## Column preferences and tenancy

The default model uses the application's current database connection. Set `column_preferences.enabled` to `false` to disable storage and hide the picker. Guests always use the declared defaults. Preferences are keyed by user, concrete Livewire class and column field.

**Separate databases:** resolve the current tenant before every Livewire request. Use tenant-aware form models and table queries. If your application selects the connection per model, extend `Pjuros\DynamicComponents\Models\DTColumnPreference` with your connection or tenancy trait and set `column_preferences.model` to your subclass. No tenancy library is required by the package.

**Shared database:** include a non-null `tenant_id` in the preference table and replace the default unique index with `(tenant_id, user_id, table_class, field)`. A model global scope alone cannot populate an upsert. Extend the store and bind it in your application's service provider:

```php
use Pjuros\DynamicComponents\DynamicTable\ColumnPreferenceStore;

class TenantPreferences extends ColumnPreferenceStore
{
    protected function scope(): array
    {
        // Resolve the tenant from your application's trusted request context.
        $tenantId = app('currentTenant')->getKey();
        abort_if($tenantId === null, 403);

        return ['tenant_id' => $tenantId];
    }
}
```

```php
$this->app->bind(ColumnPreferenceStore::class, TenantPreferences::class);
```

The store includes those scope columns in reads, visibility changes, reordering and resets. The host application remains responsible for scoping its business models, including tenant assignment on creation.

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
