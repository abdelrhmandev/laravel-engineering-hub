<?php

use App\Livewire\Admin\CMS\ClientCategories\ClientCategoryForm;
use App\Livewire\Admin\CMS\ClientCategories\ClientCategoryList;
use App\Livewire\Admin\CMS\Clients\ClientForm;
use App\Livewire\Admin\CMS\Clients\ClientList;
use Illuminate\Support\Facades\Route;

Route::prefix('clientcategories')
    ->name('clientcategories.')
    ->group(function () {
        Route::get('/', ClientCategoryList::class)->name('index');
        Route::get('/create', ClientCategoryForm::class)->name('create');
        Route::get('/edit/{clientcategory}', ClientCategoryForm::class)->name('edit');
    });

Route::prefix('clients')
    ->name('clients.')
    ->group(function () {
        Route::get('/', ClientList::class)->name('index');
        Route::get('/create', ClientForm::class)->name('create');
        Route::get('/edit/{client}', ClientForm::class)->name('edit');
    });
