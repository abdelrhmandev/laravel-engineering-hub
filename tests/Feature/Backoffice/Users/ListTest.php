<?php

use App\Livewire\Admin\CMS\Users\UserList;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)
        ->forgetCachedPermissions();
});

it('allows an authorized admin to view the users list', function () {
    actingAsAdmin(['users.index']);

    User::factory()->count(3)->create();

    Livewire::test(UserList::class)
        ->assertOk();
});

it('searches users by name', function () {
    actingAsAdmin(['users.index']);

    User::factory()->create([
        'name' => 'Ahmed Mohamed',
        'email' => 'ahmed@example.com',
    ]);

    User::factory()->create([
        'name' => 'Omar Ali',
        'email' => 'omar@example.com',
    ]);

    Livewire::test(UserList::class)
        ->set('search', 'Ahmed')
        ->assertSee('Ahmed Mohamed')
        ->assertDontSee('Omar Ali');
});

it('searches users by email', function () {
    actingAsAdmin(['users.index']);

    User::factory()->create([
        'name' => 'Ahmed Mohamed',
        'email' => 'ahmed@example.com',
    ]);

    User::factory()->create([
        'name' => 'Omar Ali',
        'email' => 'omar@example.com',
    ]);

    Livewire::test(UserList::class)
        ->set('search', 'omar@example.com')
        ->assertSee('Omar Ali')
        ->assertDontSee('Ahmed Mohamed');
});

it('filters users by active status', function () {
    actingAsAdmin(['users.index']);

    User::factory()->create([
        'name' => 'Active Test User',
        'is_active' => true,
    ]);

    User::factory()->create([
        'name' => 'Inactive Test User',
        'is_active' => false,
    ]);

    Livewire::test(UserList::class)
        ->set('activeFilter', '1')
        ->assertSee('Active Test User')
        ->assertDontSee('Inactive Test User');
});

it('sorts users by the selected column', function () {
    actingAsAdmin(['users.index']);

    User::factory()->create([
        'name' => 'Alpha Test User',
        'email' => 'alpha@example.com',
    ]);

    User::factory()->create([
        'name' => 'Zulu Test User',
        'email' => 'zulu@example.com',
    ]);

    Livewire::test(UserList::class)
        ->call('sort', 'name')
        ->assertSet('sortBy', 'name')
        ->assertSet('sortDir', 'asc')
        ->call('sort', 'name')
        ->assertSet('sortDir', 'desc');
});

it('paginates the users list', function () {
    actingAsAdmin(['users.index']);

    User::factory()->count(12)->create();

    Livewire::test(UserList::class)
        ->assertOk()
        ->assertSee('Next');
});

it('deletes a user when the admin has delete permission', function () {
    actingAsAdmin(['users.index', 'users.delete']);
    Storage::fake('public');

    $user = User::factory()->create([
        'name' => 'User To Delete',
        'avatar' => 'users/avatars/to-delete.webp',
    ]);
    Storage::disk('public')->put($user->avatar, 'avatar');

    Livewire::test(UserList::class)
        ->call('confirmDelete', $user->id)
        ->call('delete')
        ->assertHasNoErrors();

    $this->assertDatabaseMissing('users', [
        'id' => $user->id,
    ]);
    Storage::disk('public')->assertMissing($user->avatar);
});

it('does not delete the currently authenticated admin', function () {
    $admin = actingAsAdmin(['users.index', 'users.delete']);

    Livewire::test(UserList::class)
        ->call('confirmDelete', $admin->id)
        ->call('delete');

    $this->assertDatabaseHas('users', [
        'id' => $admin->id,
    ]);
});

it('clears a stale delete request when the user no longer exists', function () {
    actingAsAdmin(['users.index', 'users.delete']);

    Livewire::test(UserList::class)
        ->set('deletingId', 999999)
        ->call('delete')
        ->assertHasNoErrors()
        ->assertSet('deletingId', null);
});
