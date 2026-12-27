<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Permission::findOrCreate('permissions.sync', 'admin');

        Role::findOrCreate('super-admin', 'admin')
            ->givePermissionTo(Permission::query()->where('guard_name', 'admin')->get());

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
