<?php

use App\Livewire\Admin\CMS\FaqCategories\FaqCategoryForm;
use App\Livewire\Admin\CMS\FaqCategories\FaqCategoryList;
use App\Livewire\Admin\CMS\Faqs\FaqForm;
use App\Livewire\Admin\CMS\Faqs\FaqList;
use Illuminate\Support\Facades\Route;

Route::prefix('faqcategories')
    ->name('faqcategories.')
    ->group(function () {
        Route::get('/', FaqCategoryList::class)->name('index');
        Route::get('/create', FaqCategoryForm::class)->name('create');
        Route::get('/edit/{faqcategory}', FaqCategoryForm::class)->name('edit');
    });

Route::prefix('faqs')
    ->name('faqs.')
    ->group(function () {
        Route::get('/', FaqList::class)->name('index');
        Route::get('/create', FaqForm::class)->name('create');
        Route::get('/edit/{faq}', FaqForm::class)->name('edit');
    });
