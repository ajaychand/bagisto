<?php

use Illuminate\Support\Facades\Route;
use Webkul\Requirement\Http\Controllers\QuoteRequestController;

Route::prefix('requirements')
    ->middleware(['customer'])
    ->controller(QuoteRequestController::class)
    ->group(function (): void {
        Route::get('', 'index')->name('shop.requirements.index');

        Route::get('create', 'create')->name('shop.requirements.create');

        Route::post('', 'store')
            ->middleware('throttle:10,1')
            ->name('shop.requirements.store');

        Route::get('{uuid}', 'show')->name('shop.requirements.show');
    });
