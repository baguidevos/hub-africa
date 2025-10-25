<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Performance API routes
Route::get('/performances', [\App\Http\Controllers\Api\PerformanceController::class, 'index'])->name('api.performances');
Route::get('/articles', [\App\Http\Controllers\Api\ArticleController::class, 'index'])->name('api.articles');
Route::get('/outils', [\App\Http\Controllers\Api\OutilsController::class, 'index'])->name('api.outils');
