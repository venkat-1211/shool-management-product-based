<?php

use Illuminate\Support\Facades\Route;
use Modules\SuperAdmin\Http\Controllers\MembershipController;

Route::prefix('membership-plans')
    ->name('membership.')
    ->controller(MembershipController::class)
    ->group(function () {
        Route::get('/', 'membershipPlansGet')->name('plans.index');
        Route::post('/', 'store')->name('plans.store');
    });