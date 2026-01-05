<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\StationController;
use App\Http\Controllers\Api\PodcastController;
use App\Http\Controllers\Api\SliderController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\AdController;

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

Route::middleware('api')->prefix('v1')->group(function () {
    // Categorías
    Route::get('categories', [CategoryController::class, 'index']);
    
    // Estaciones
    Route::get('stations', [StationController::class, 'index']);
    Route::get('stations/popular', [StationController::class, 'popular']);
    
    // Podcasts
    Route::get('podcasts', [PodcastController::class, 'index']);
    
    // Sliders
    Route::get('sliders', [SliderController::class, 'index']);
    
    // Configuración
    Route::get('settings', [SettingController::class, 'index']);
    
    // Anuncios
    Route::get('ads', [AdController::class, 'index']);
});
