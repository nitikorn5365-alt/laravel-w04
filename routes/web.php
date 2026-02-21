<?php
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\CommunitiesController;
use App\Http\Controllers\GalleryImageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
Route::get('/tag', [TagController::class, 'index']);
Route::get('/communities', [CommunitiesController::class, 'index']);
Route::get('/activities', [ActivitiesController::class, 'index']);
Route::get('/gallery_image', [GalleryImageController::class, 'index']);
Route::get('/', function () {
    return view('welcome');
});
