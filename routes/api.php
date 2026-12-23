<?php

use App\Http\Controllers\Api\SurveyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/survey', [SurveyController::class, 'store'])->middleware('throttle:60,1');

Route::post('/email', [SurveyController::class, 'sendEmail'])->middleware('throttle:50,60');
