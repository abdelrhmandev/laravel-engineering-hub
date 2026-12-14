<?php

use App\Livewire\Admin\CMS\Videos\VideoForm;
use App\Livewire\Admin\CMS\Videos\VideoList;
use Illuminate\Support\Facades\Route;

Route::prefix('videos')
    ->name('videos.')
    ->group(function () {
        Route::get('/', VideoList::class)->name('index');
        Route::get('/create', VideoForm::class)->name('create');
        Route::get('/edit/{video}', VideoForm::class)->name('edit');
    });
