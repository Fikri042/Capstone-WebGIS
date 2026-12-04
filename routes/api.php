<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\Api\MapController;

use App\Http\Controllers\Api\ChatbotController;

use App\Http\Controllers\Api\RouteController;

Route::get('/krb', [MapController::class, 'getKrb']);
Route::get('/tes-tea', [MapController::class, 'getTesTea']);
Route::get('/zona-bahaya', [MapController::class, 'getKrb']);
Route::get('/jalur-evakuasi', [MapController::class, 'getJalur']);
Route::get('/titik-kumpul', [MapController::class, 'getTitikKumpul']);
Route::get('/tujuan-evakuasi', [RouteController::class, 'tujuan']);
Route::get('/route', [RouteController::class, 'calculateRoute']);
Route::get('/evakuasi-terdekat', [RouteController::class, 'terdekat']);


Route::post('/chatbot', [ChatbotController::class, 'ask'])
    ->middleware('throttle:20,1');
