---
name: dynamic-components-development
description: >
  Configure and apply the Dynamic Components package in Laravel applications.
license: MIT
metadata:
  author: Petar Juros
---

# Dynamic Components

Use this skill when a Laravel application needs to integrate the Dynamic Components package.

## Primary Goal

- apply the `pjuros/dynamic-components` package's public API in the smallest correct way

## Workflow

### 1. Inspect the Laravel app context

- confirm the app is a Laravel project
- inspect the target code paths where the package should be applied

### 2. Apply the package's public API

- Install `pjuros/dynamic-components` with Composer and load Tabler and Tabler Icons in the application layout.
- Extend `Pjuros\DynamicComponents\DynamicTable\DynamicTable` and implement `query()` and `columns()`.
- For authenticated preferences, publish `dynamic-components-migrations` once and run `php artisan migrate`. If `dt_column_preferences` already exists, publish only `dynamic-components-table-preferences-migration` for `dt_table_preferences`.

## Rules, References, and Templates

Read before executing:

- See the package README for table examples and tenant-specific migration keys.

## Examples

- For a table with 25 rows initially, declare `public int $pageSize = 25;` and `protected array $pageSizes = [10, 25, 100];`. Check that selecting 100 persists after reloading as the same user.

## Anti-patterns

- If overriding `mount()`, call `parent::mount()` so the stored page size loads.
