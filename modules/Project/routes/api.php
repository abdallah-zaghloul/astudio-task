<?php

use Illuminate\Support\Facades\Route;
use Modules\Project\Http\Controllers\ProjectController;

Route::group([
    'prefix' => 'projects',
    'as' => 'projects.',
    'middleware' => 'auth:api',
    'controller' => ProjectController::class,
], function () {

    Route::get('/', 'list')->name('list');
    Route::post('/', 'create')->name('create');
    Route::get('/{id}', 'show')->name('show');
    Route::put('/{id}', 'update')->name('update');
    Route::delete('/{id}', 'delete')->name('delete');
});
