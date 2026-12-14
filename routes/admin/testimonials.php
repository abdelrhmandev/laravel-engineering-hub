<?php

use App\Livewire\Admin\CMS\Testimonials\TestimonialForm;
use App\Livewire\Admin\CMS\Testimonials\TestimonialList;
use Illuminate\Support\Facades\Route;

Route::prefix('testimonials')
    ->name('testimonials.')
    ->group(function () {
        Route::get('/', TestimonialList::class)->name('index');
        Route::get('/create', TestimonialForm::class)->name('create');
        Route::get('/edit/{testimonial}', TestimonialForm::class)->name('edit');
    });
