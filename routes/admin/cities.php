<?php

use App\Livewire\Admin\CMS\Cities\CityForm;
use App\Livewire\Admin\CMS\Cities\CityList;
use Illuminate\Support\Facades\Route;

Route::prefix('cities')
    ->name('cities.')
    ->group(function () {
        Route::get('/', CityList::class)->name('index');
        Route::get('/create', CityForm::class)->name('create');
        Route::get('/edit/{city}', CityForm::class)->name('edit');
    });
