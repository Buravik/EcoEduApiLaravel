<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\VideoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use \App\Http\Controllers\LanguageController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\ScientistController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\OrganismController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\ReserveController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ping', function () {
    return response()->json([
        'status' => 'ok',
        'service' => 'ecoedu-api',
        'time' => now(),
    ]);
});

//middleware('apikey')->
Route::prefix('v1')->middleware('apikey')->group(function () {
    Route::get('/languages',    [LanguageController::class, 'index']);
    Route::get('/sections',     [SectionController::class, 'index']);
    Route::get('/contacts',     [ContactController::class, 'index']);
    Route::get('/scientists',   [ScientistController::class, 'index']);
    Route::get('/quotes',       [QuoteController::class, 'index']);
    Route::get('/videos',       [VideoController::class, 'index']);
    Route::get('/news',         [NewsController::class, 'index']);
    Route::get('/news/{news}',  [NewsController::class, 'show']);
    Route::get('/galleries',    [GalleryController::class, 'index']);
    Route::get('/photos',       [PhotoController::class, 'index']);
    Route::get('/categories',   [CategoryController::class, 'index']);
    Route::get('/criteria',     [CriterionController::class, 'index']);
    Route::get('/organisms',    [OrganismController::class, 'index']);
    Route::get('/organisms/{organism}', [OrganismController::class, 'show']);
    Route::get('/contents', [ContentController::class, 'index']);
    Route::get('/contents/{content}', [ContentController::class, 'show']);
    Route::get('/reserves', [ReserveController::class, 'index']);
    Route::get('/reserves/{reserve}', [ReserveController::class, 'show']);
    // все v1-маршруты здесь
});
