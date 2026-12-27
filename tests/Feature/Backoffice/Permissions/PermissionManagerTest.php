<?php

use App\Livewire\Admin\CMS\Permissions\PermissionManager;
use App\Models\User;
use Database\Seeders\AdminPermissionSeeder;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
});

it('rejects synchronization without the sync permission', function () {
    actingAsAdmin(['permissions.index']);

    Livewire::test(PermissionManager::class)
        ->call('syncAll')
        ->assertForbidden();
});

it('allows synchronization with the sync permission', function () {
    actingAsAdmin(['permissions.index', 'permissions.sync']);

    Livewire::test(PermissionManager::class)
        ->call('syncAll')
        ->assertOk();

    expect(Permission::query()
        ->where('guard_name', 'admin')
        ->where('name', 'permissions.sync')
        ->exists())->toBeTrue();
});

it('allows super admin to synchronize before permissions sync exists', function () {
    $admin = User::factory()->create(['is_active' => true]);
    $admin->guard_name = 'admin';
    $admin->assignRole(Role::findOrCreate('super-admin', 'admin'));
    test()->actingAs($admin, 'admin');

    expect(Permission::query()
        ->where('guard_name', 'admin')
        ->where('name', 'permissions.sync')
        ->exists())->toBeFalse();

    Livewire::test(PermissionManager::class)
        ->call('syncAll')
        ->assertOk();

    expect(Permission::query()
        ->where('guard_name', 'admin')
        ->where('name', 'permissions.sync')
        ->exists())->toBeTrue();
});

it('assigns permissions sync to super admin through the admin permission seeder', function () {
    (new AdminPermissionSeeder)->run();

    $role = Role::query()
        ->where('guard_name', 'admin')
        ->where('name', 'super-admin')
        ->firstOrFail();

    expect($role->hasPermissionTo('permissions.sync', 'admin'))->toBeTrue();
});

it('is safe and idempotent when the admin permission seeder runs twice', function () {
    (new AdminPermissionSeeder)->run();
    (new AdminPermissionSeeder)->run();

    expect(Permission::query()
        ->where('guard_name', 'admin')
        ->where('name', 'permissions.sync')
        ->count())->toBe(1);

    expect(Role::query()
        ->where('guard_name', 'admin')
        ->where('name', 'super-admin')
        ->firstOrFail()
        ->permissions()
        ->where('name', 'permissions.sync')
        ->count())->toBe(1);
});

it('preserves custom super admin permissions when the admin permission seeder runs', function () {
    $customPermission = Permission::findOrCreate('custom.super-admin-capability', 'admin');
    $superAdmin = Role::findOrCreate('super-admin', 'admin');
    $superAdmin->givePermissionTo($customPermission);

    (new AdminPermissionSeeder)->run();

    expect($superAdmin->fresh()
        ->hasPermissionTo('custom.super-admin-capability', 'admin'))->toBeTrue();
});

it('does not assign permissions sync to ordinary administrative roles', function () {
    $ordinaryRole = Role::findOrCreate('permission-viewer', 'admin');

    (new AdminPermissionSeeder)->run();

    expect($ordinaryRole->fresh()
        ->hasPermissionTo('permissions.sync', 'admin'))->toBeFalse();
});

it('discovers admin permissions independently of other guards', function () {
    actingAsAdmin(['permissions.index', 'permissions.sync']);

    Permission::findOrCreate('users.index', 'web');

    Livewire::test(PermissionManager::class)
        ->assertSet('permissions', function (array $permissions): bool {
            return ! in_array('users.index', $permissions, true);
        })
        ->assertSet('generatedPermissions', function (array $generatedPermissions): bool {
            return collect($generatedPermissions)
                ->flatMap(fn (array $permissions): array => array_keys($permissions))
                ->contains('users.index');
        });
});
