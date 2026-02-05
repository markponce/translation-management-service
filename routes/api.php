<?php

use App\Http\Controllers\ExportController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\TranslationController;
use App\Http\Controllers\TranslationTagController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/v1/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::apiResource('v1/locales', LocaleController::class);

    Route::get('v1/translations/tags', TranslationTagController::class);

    // list translations
    Route::get('v1/translations', [TranslationController::class, 'index']);
    // view translation
    Route::get('v1/translations/key/{translationKey}', [TranslationController::class, 'getByTranslationKey']);
    // create translation
    Route::post('v1/translations', [TranslationController::class, 'save']);
    // update translation (same as post v1/translations)
    Route::patch('v1/translations', [TranslationController::class, 'save']);

    Route::get('v1/translations/export', [ExportController::class, 'export']);
});

Route::post('v1/token/generate', [TokenController::class,  'generate']);
