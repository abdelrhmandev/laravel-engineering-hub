<?php

use App\Livewire\Admin\CMS\Blocks\BlockManager;
use App\Models\Block;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

function createBlockForManagerTest(array $attributes = []): Block
{
    return Block::create(array_merge([
        'title' => [
            'en' => 'Test Block',
            'ar' => 'بلوك تجريبي',
        ],
        'type' => 'hero',
        'is_active' => true,
        'show_title' => true,
    ], $attributes));
}

function authenticateAdminForBlockManagerTest(): User
{
    app(PermissionRegistrar::class)->forgetCachedPermissions();

    $admin = User::factory()->create([
        'is_active' => true,
    ]);

    $admin->setAttribute('guard_name', 'admin');

    // Grant the permissions used by AuthorizesActions.
    foreach (['blocks.edit', 'blocks.cancelForm'] as $permissionName) {
        $permission = Permission::firstOrCreate([
            'name' => $permissionName,
            'guard_name' => 'admin',
        ]);

        $admin->givePermissionTo($permission);
    }

    test()->actingAs($admin, 'admin');

    return $admin;
}

it('renders the block manager', function () {
    Livewire::test(BlockManager::class)
        ->assertStatus(200);
});

it('initializes the default block type', function () {
    Livewire::test(BlockManager::class)
        ->assertSet('type', 'hero');
});

it('validates required block title fields', function () {
    Livewire::test(BlockManager::class)
        ->set('title.en', '')
        ->call('saveBlock')
        ->assertHasErrors(['title.en']);
});

it('creates a block with valid data', function () {
    authenticateAdminForBlockManagerTest();

    $title = [
        'en' => 'Test Block en',
        'ar' => 'Test Block ar',
    ];

    Livewire::test(BlockManager::class)
        ->set('title', $title)
        ->set('type', 'hero')
        ->call('saveBlock')
        ->assertHasNoErrors();

    $block = Block::query()
        ->where('type', 'hero')
        ->latest('id')
        ->first();

    expect($block)->not->toBeNull()
        ->and($block->title)->toEqual($title);
});

it('loads an existing block for editing', function () {
    authenticateAdminForBlockManagerTest();

    $block = createBlockForManagerTest();

    Livewire::test(BlockManager::class)
        ->call('edit', $block->id)
        ->assertSet('editingId', $block->id)
        ->assertSet('type', 'hero')
        ->assertSet('is_active', true);
});

it('can cancel editing and reset the form', function () {
    authenticateAdminForBlockManagerTest();

    $block = createBlockForManagerTest();

    Livewire::test(BlockManager::class)
        ->call('edit', $block->id)
        ->call('cancelForm')
        ->assertSet('editingId', null);
});

it('toggles a block active status', function () {
    $block = createBlockForManagerTest([
        'is_active' => true,
    ]);

    Livewire::test(BlockManager::class)
        ->call('toggleActive', $block->id);

    expect((bool) $block->fresh()->is_active)->toBeFalse();
});

it('adds and removes repeatable rows', function () {
    Livewire::test(BlockManager::class)
        ->call('addRepeatableRow')
        ->assertCount('repeatableRows', 2)
        ->call('removeRepeatableRow', 1)
        ->assertCount('repeatableRows', 1);
});

it('does not remove the last repeatable row', function () {
    Livewire::test(BlockManager::class)
        ->call('removeRepeatableRow', 0)
        ->assertCount('repeatableRows', 1);
});

it('deletes a block when deletion is confirmed', function () {
    $block = createBlockForManagerTest();

    Livewire::test(BlockManager::class)
        ->set('deletingId', $block->id)
        ->call('delete');

    expect(Block::find($block->id))->toBeNull();
});
