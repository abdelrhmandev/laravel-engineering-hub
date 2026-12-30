<?php

use App\Livewire\Admin\CMS\Users\UserForm;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
});

it('allows an authorized admin to open the create user form', function () {
    actingAsAdmin(['users.create']);

    Livewire::test(UserForm::class)
        ->assertOk()
        ->assertSet('Id', null);
});

it('loads existing user data into the edit form', function () {
    actingAsAdmin(['users.edit']);

    $user = User::factory()->create([
        'name' => 'Test User',
        'email' => 'test.user@example.com',
        'mobile' => '01012345678',
        'is_active' => true,
    ]);

    Livewire::test(UserForm::class, ['user' => $user])
        ->assertOk()
        ->assertSet('Id', $user->id)
        ->assertSet('name', 'Test User')
        ->assertSet('email', 'test.user@example.com')
        ->assertSet('mobile', '01012345678')
        ->assertSet('is_active', true);
});

it('validates required fields when creating a user', function () {
    actingAsAdmin(['users.create']);

    Livewire::test(UserForm::class)
        ->set('name', '')
        ->set('email', '')
        ->set('password', '')
        ->call('save')
        ->assertHasErrors(['name', 'email', 'password']);
});

it('creates a user with valid data', function () {
    actingAsAdmin(['users.create']);

    $role = Role::findOrCreate('Test Role', 'admin');

    Livewire::test(UserForm::class)
        ->set('name', 'New Test User')
        ->set('email', 'new.user@example.com')
        ->set('mobile', '01012345678')
        ->set('password', 'StrongPassword123!')
        ->set('is_active', true)
        ->set('selectedRoles', [$role->id])
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('users', [
        'name' => 'New Test User',
        'email' => 'new.user@example.com',
        'mobile' => '01012345678',
    ]);
});

it('updates an existing user with valid data', function () {
    actingAsAdmin(['users.edit']);

    $role = Role::findOrCreate('Test Role', 'admin');

    $user = User::factory()->create([
        'name' => 'Old User Name',
        'email' => 'old.user@example.com',
    ]);

    Livewire::test(UserForm::class, ['user' => $user])
        ->set('name', 'Updated User Name')
        ->set('email', 'updated.user@example.com')
        ->set('selectedRoles', [$role->id])
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated User Name',
        'email' => 'updated.user@example.com',
    ]);
});

it('prevents an admin from deleting their own account from the edit form', function () {
    $admin = actingAsAdmin(['users.edit', 'users.delete']);

    Livewire::test(UserForm::class, ['user' => $admin])
        ->call('confirmDelete', $admin->id)
        ->call('delete')
        ->assertHasNoErrors();

    $this->assertModelExists($admin);
});

it('generates a password', function () {
    actingAsAdmin(['users.create']);

    Livewire::test(UserForm::class)
        ->call('generatePassword')
        ->assertSet('password', fn ($password) => is_string($password) && strlen($password) === 12
        );
});
