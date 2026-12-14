<?php

use App\Livewire\Admin\Auth\ConfirmPassword;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

beforeEach(function () {
    $this->admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('StrongPassword123!'),
        'is_active' => true,
    ]);

    $this->actingAs($this->admin, 'admin');
});

it('renders the confirm password page', function () {
    Livewire::test(ConfirmPassword::class)
        ->assertOk();
});

it('confirms the admin password when it is correct', function () {
    Livewire::test(ConfirmPassword::class)
        ->set('password', 'StrongPassword123!')
        ->call('confirmPassword')
        ->assertHasNoErrors()
        ->assertRedirect(route('admin.security'));

    expect(session('auth.password_confirmed_at'))
        ->toBeInt();
});

it('rejects an incorrect admin password', function () {
    Livewire::test(ConfirmPassword::class)
        ->set('password', 'WrongPassword123!')
        ->call('confirmPassword')
        ->assertHasErrors(['password']);

    expect(session('auth.password_confirmed_at'))->toBeNull();
});

it('does not confirm the password when the password is empty', function () {
    Livewire::test(ConfirmPassword::class)
        ->set('password', '')
        ->call('confirmPassword')
        ->assertHasErrors(['password']);

    expect(session('auth.password_confirmed_at'))->toBeNull();
});
