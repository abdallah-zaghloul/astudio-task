<?php

use Illuminate\Support\Facades\Route;
use Modules\Project\Http\Controllers\AttributeController;
use Modules\Project\Http\Controllers\AttributeValueController;
use Modules\Project\Http\Controllers\AuthProjectController;

Route::apiResource('projects', AuthProjectController::class)
    ->middleware('auth:api')
    ->parameters(['projects' => 'id']);

Route::apiResource('attributes', AttributeController::class)
    ->middleware('auth:api')
    ->parameters(['attributes' => 'id']);

Route::apiResource('attribute_values', AttributeValueController::class)
    ->middleware('auth:api')
    ->parameters(['attribute_values' => 'id']);
