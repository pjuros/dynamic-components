<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Pjuros\DynamicComponents\DynamicTable\Column;
use Pjuros\DynamicComponents\DynamicTable\DynamicTable;

class PageSizeTable extends DynamicTable
{
    public function query(): Builder
    {
        return User::query();
    }

    public function columns(): array
    {
        return [Column::create()->field('id')];
    }
}

class CustomPageSizeTable extends PageSizeTable
{
    protected array $pageSizes = [8, 16];
}

class AnotherPageSizeTable extends PageSizeTable {}

class MountedPageSizeTable extends PageSizeTable
{
    public function mount(): void
    {
        $this->pageSizes = range(1, 9);
        parent::mount();
    }
}

beforeEach(function () {
    config([
        'app.key' => str_repeat('a', 32),
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => ':memory:',
    ]);
    Schema::create('users', function (Blueprint $table) {
        $table->id();
    });
    $this->loadMigrationsFrom(__DIR__.'/../../database/migrations');
    User::insert(array_map(fn ($id) => ['id' => $id], range(1, 21)));
});

it('provides a separate migration for existing installations', function () {
    $paths = ServiceProvider::pathsToPublish(null, 'dynamic-components-table-preferences-migration');
    expect($paths)->toHaveCount(1)
        ->and(array_key_first($paths))->toBeFile()->toEndWith('_create_dt_table_preferences_table.php');
});

it('marks the active page size, resets pagination and remembers changes per user and table', function () {
    $this->actingAs(User::findOrFail(1));
    $table = Livewire::test(PageSizeTable::class)->assertSet('pageSize', 15);
    foreach ([5, 10, 15, 20, 25, 50] as $size) {
        $table->assertSeeHtml("setPageSize($size)");
    }

    $table->call('setPage', 2)
        ->call('setPageSize', 10)
        ->assertSet('paginators.page', 1)
        ->assertViewHas('data', fn ($data) => $data->count() === 10)
        ->assertSeeHtml('wire:click="setPageSize(10)" aria-pressed="true"')
        ->call('setPageSize', 5);

    $this->assertDatabaseCount('dt_table_preferences', 1);
    $this->assertDatabaseHas('dt_table_preferences', [
        'user_id' => 1, 'table_class' => PageSizeTable::class, 'page_size' => 5,
    ]);
    Livewire::test(PageSizeTable::class)->assertSet('pageSize', 5);
    Livewire::test(AnotherPageSizeTable::class)->assertSet('pageSize', 15);
    $this->actingAs(User::findOrFail(2));
    Livewire::test(PageSizeTable::class)->assertSet('pageSize', 15);
});

it('retains sizes assigned during mount across Livewire requests', function () {
    $this->actingAs(User::findOrFail(1));
    Livewire::test(MountedPageSizeTable::class)
        ->assertSeeHtml('setPageSize(9)')
        ->call('setPageSize', 9)
        ->assertSet('pageSize', 9)
        ->assertViewHas('data', fn ($data) => $data->count() === 9)
        ->call('nextPage')
        ->assertSeeHtml('wire:click="setPageSize(9)" aria-pressed="true"')
        ->call('setPageSize', 15)->assertStatus(422);

    Livewire::test(MountedPageSizeTable::class)->assertSet('pageSize', 9);
});

it('prevents clients from adding page size options', function () {
    $this->actingAs(User::findOrFail(1));
    Livewire::test(MountedPageSizeTable::class)->set('pageSizeOptions.0', 1000);
})->throws(CannotUpdateLockedPropertyException::class);

it('uses custom sizes and ignores obsolete stored choices', function () {
    $this->actingAs(User::findOrFail(1));
    DB::table('dt_table_preferences')->insert([
        'user_id' => 1, 'table_class' => CustomPageSizeTable::class, 'page_size' => 25,
    ]);
    Livewire::test(CustomPageSizeTable::class)
        ->assertSet('pageSize', 8)
        ->assertDontSeeHtml('setPageSize(15)')
        ->call('setPageSize', 16)
        ->assertSet('pageSize', 16)
        ->call('setPageSize', 50)->assertStatus(422);
    Livewire::test(CustomPageSizeTable::class)->assertSet('pageSize', 16);
});

it('protects stored preferences for guests and when disabled', function () {
    Livewire::test(PageSizeTable::class)->assertDontSeeHtml('setPageSize(')
        ->call('setPageSize', 10)->assertForbidden();
    $this->actingAs(User::findOrFail(1));
    config(['dynamic-components.column_preferences.enabled' => false]);
    Livewire::test(PageSizeTable::class)->assertDontSeeHtml('setPageSize(')
        ->call('setPageSize', 10)->assertForbidden();
    $this->assertDatabaseCount('dt_table_preferences', 0);
});
