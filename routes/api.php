<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FacilityController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\SettingsController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/facilities', [FacilityController::class, 'index']);
Route::get('/search', [SearchController::class, 'global'])->middleware('auth:sanctum');
Route::post('/settings/verify-password', [SettingsController::class, 'verifyPassword'])->middleware('auth:sanctum');