<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([AdminPermissionSeeder::class]);

        $this->call([ActivityLogSettingsSeeder::class]);
        $this->call([SettingDatabaseSeeder::class]);
        $this->call([PageDatabaseSeeder::class]);
        $this->call([FaqCategorySeeder::class]);
        $this->call([FaqSeeder::class]);
        $this->call([CountryDatabaseSeeder::class]);
        $this->call([CityDatabaseSeeder::class]);

        $this->call([ClientCategoryDatabaseSeeder::class]);
        $this->call([ClientDatabaseSeeder::class]);

        $this->call([VideoDatabaseSeeder::class]);

        $this->call([MenuDatabaseSeeder::class]);
        $this->call([NewsletterDatabaseSeeder::class]);

        $this->call(BlockDatabaseSeeder::class);

        $user = User::create([
            'password' => Hash::make('d54R{7LiHaqq'),
            'email' => 'abdelrahman@invent.solutions',
            'name' => 'Abdelrahman El Monshed',
        ]);

        $role = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'admin']);
        $permissions = Permission::query()
            ->where('guard_name', 'admin')
            ->pluck('name')
            ->all();
        $role->syncPermissions($permissions);
        $user->assignRole($role);

        $role = Role::firstOrCreate(['name' => 'writer', 'guard_name' => 'admin'], ['name' => 'editor', 'guard_name' => 'admin']);
    }
}
