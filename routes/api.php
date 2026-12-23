<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SurveyController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/survey', [SurveyController::class, 'store']);

Route::post('/email', [SurveyController::class, 'sendEmail']);
