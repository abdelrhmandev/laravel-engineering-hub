<?php

use App\Livewire\Admin\Auth\Login;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

it('renders the admin login page', function () {
    Livewire::test(Login::class)
        ->assertOk();
});

it('allows an active admin to log in with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('StrongPassword123!'),
        'is_active' => true,
    ]);

    Livewire::test(Login::class)
        ->set('email', 'admin@example.com')
        ->set('password', 'StrongPassword123!')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($user, 'admin');
});

it('rejects invalid credentials', function () {
    User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('CorrectPassword123!'),
        'is_active' => true,
    ]);

    Livewire::test(Login::class)
        ->set('email', 'admin@example.com')
        ->set('password', 'WrongPassword123!')
        ->call('login')
        ->assertHasErrors(['email']);

    $this->assertGuest('admin');
});

it('rejects inactive admin accounts', function () {
    User::factory()->create([
        'email' => 'inactive@example.com',
        'password' => Hash::make('StrongPassword123!'),
        'is_active' => false,
    ]);

    Livewire::test(Login::class)
        ->set('email', 'inactive@example.com')
        ->set('password', 'StrongPassword123!')
        ->call('login')
        ->assertHasErrors(['email']);

    $this->assertGuest('admin');
});

it('validates required login fields', function () {
    Livewire::test(Login::class)
        ->set('email', '')
        ->set('password', '')
        ->call('login')
        ->assertHasErrors([
            'email' => 'required',
            'password' => 'required',
        ]);
});
