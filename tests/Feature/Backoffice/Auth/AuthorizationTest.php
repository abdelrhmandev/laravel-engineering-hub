<?php

use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
});

it('allows an authenticated admin to use the admin guard', function () {
    $admin = actingAsAdmin();

    expect(auth('admin')->check())->toBeTrue()
        ->and(auth('admin')->id())->toBe($admin->id);
});

it('creates admin permissions using the admin guard', function () {
    $admin = adminWith(['users.index']);

    $permission = Permission::findByName('users.index', 'admin');

    expect($admin->hasPermissionTo($permission, 'admin'))->toBeTrue();
});

it('does not grant an admin permission that was not assigned', function () {
    $admin = adminWith(['users.index']);
    Permission::findOrCreate('users.delete', 'admin');
    expect($admin->hasPermissionTo('users.index', 'admin'))->toBeTrue()
        ->and($admin->hasPermissionTo('users.delete', 'admin'))->toBeFalse();
});
