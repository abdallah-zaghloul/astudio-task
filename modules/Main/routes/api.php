<?php

use Illuminate\Support\Facades\Route;
use Modules\Main\Http\Controllers\UserAuthController;

Route::group([
    'as' => 'auth.user.',
    'prefix' => 'auth',
    'controller' => UserAuthController::class
], function () {
    Route::post('register', 'register')
        ->name('register');

    Route::post('login', 'login')
        ->name('login');

    Route::post('logout', 'logout')
        ->middleware('auth:api')
        ->name('logout');

    Route::get('/', 'profile')
        ->middleware('auth:api')
        ->name('profile');
});
