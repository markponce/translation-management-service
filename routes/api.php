<?php

use App\Http\Controllers\LocaleController;
use App\Http\Controllers\TranslationTagController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::apiResource('v1/locales', LocaleController::class);
Route::get('v1/translations/tags', TranslationTagController::class);
