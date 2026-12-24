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

Authenticated tables store column visibility, order and page size by default. For a new installation with a standard `users.id` key, publish both migrations once. Skip this step if you disable preferences.

```bash
php artisan vendor:publish --tag="dynamic-components-migrations"
php artisan migrate
```

**Upgrading from v1.0.0:** If you already have `dt_column_preferences`, publish only the new migration. Commit it with your application and run it before serving the updated tables.

```bash
php artisan vendor:publish --tag="dynamic-components-table-preferences-migration"
php artisan migrate
```

If you published the table view, merge the new dropdown from `resources/views/table.blade.php` into your copy.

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

## Page size

The numbered-list button beside Columns opens the page size menu. Its tooltip shows the current number of rows per page. Choosing a size returns to page one and saves the choice in `dt_table_preferences` for the signed-in user and concrete table class. The choices are 5, 10, 15, 20, 25 and 50, with 15 selected initially.

Override the choices and initial size in your `DynamicTable` subclass:

```php
protected array $pageSizes = [10, 25, 50, 100];
public int $pageSize = 25;
```

Use positive integers. A saved value outside the list is ignored. If the initial size is also missing, the first option is used. Set `$pageSizes = []` to hide the selector and keep a fixed size.

For dynamic choices, set `$this->pageSizes` before calling `parent::mount()` so the saved size is checked against your list. Livewire keeps these choices for subsequent requests.

```php
public function mount(): void
{
    $this->pageSizes = range(1, 9);
    parent::mount();
}
```

## Table preferences and tenancy

Both preferences use the configured column model's database connection. Set `column_preferences.enabled` to `false` to disable storage and hide both pickers. Guests always use the declared defaults.

**Separate databases:** resolve the current tenant before every Livewire request. Use tenant-aware form models and table queries. If your application selects the connection per model, extend `Pjuros\DynamicComponents\Models\DTColumnPreference` with your connection or tenancy trait and set `column_preferences.model` to your subclass. No tenancy library is required by the package.

**Shared database:** include a non-null `tenant_id` in both preference tables. Use `(tenant_id, user_id, table_class, field)` for the column preferences unique index and `(tenant_id, user_id, table_class)` for the table preferences primary key. A model global scope alone cannot populate an upsert. Extend the store and bind it in your application's service provider:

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
