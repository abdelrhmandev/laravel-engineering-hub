```php
<?php

use App\Livewire\Admin\Auth\ForgotPassword;
use App\Models\User;
use App\Notifications\AdminResetPasswordNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

it('renders the forgot password page', function () {
    Livewire::test(ForgotPassword::class)
        ->assertOk();
});

it('sends a password reset link to a registered admin', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('OldPassword123!'),
        'is_active' => true,
    ]);

    Livewire::test(ForgotPassword::class)
        ->set('email', 'admin@example.com')
        ->call('forgotPassword')
        ->assertHasNoErrors()
        ->assertSet('email', '');

    Notification::assertSentTo(
        $user,
        AdminResetPasswordNotification::class
    );
});

it('shows an error for an email that is not registered', function () {
    Livewire::test(ForgotPassword::class)
        ->set('email', 'missing@example.com')
        ->call('forgotPassword')
        ->assertHasErrors(['email']);
});

it('validates the email field', function () {
    Livewire::test(ForgotPassword::class)
        ->set('email', '')
        ->call('forgotPassword')
        ->assertHasErrors(['email' => 'required']);

    Livewire::test(ForgotPassword::class)
        ->set('email', 'invalid-email')
        ->call('forgotPassword')
        ->assertHasErrors(['email' => 'email']);
});
