<?php

use App\Livewire\Admin\Auth\ConfirmPassword;
use App\Livewire\Admin\Auth\ForgotPassword;
use App\Livewire\Admin\Auth\Login;
use Livewire\Livewire;

describe('ConfirmPassword', function () {
    it('renders', function () {
        Livewire::test(ConfirmPassword::class)->assertStatus(200);
    });

    it('runs confirmPassword')->todo();
});

describe('ForgotPassword', function () {
    it('renders', function () {
        Livewire::test(ForgotPassword::class)->assertStatus(200);
    });

    it('runs forgotPassword')->todo();
});

describe('Login', function () {
    it('renders', function () {
        Livewire::test(Login::class)->assertStatus(200);
    });

    it('runs login')->todo();
});

describe('ResetPassword', function () {
    it('renders (needs mount param $token)')->todo();

    it('runs resetPassword')->todo();
});
