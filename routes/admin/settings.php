<?php

use App\Livewire\Admin\CMS\Settings\SettingManager;
use Illuminate\Support\Facades\Route;

Route::get('/settings', SettingManager::class)->name('settings.index');
