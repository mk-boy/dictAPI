<?php

use App\Http\Controllers\Api\OrganizationController;
use App\Http\Controllers\Api\BuildingController;
use Illuminate\Support\Facades\Route;

Route::middleware('api.key')->group(function () {
    // Organizations
    Route::get('/organizations', [OrganizationController::class, 'index']);
    Route::get('/organizations/{id}', [OrganizationController::class, 'show']);

    // Buildings
    Route::get('/buildings', [BuildingController::class, 'index']);
    Route::get('/buildings/{id}', [BuildingController::class, 'show']);
    Route::get('/buildings/{id}/organizations', [BuildingController::class, 'organizations']);
});

