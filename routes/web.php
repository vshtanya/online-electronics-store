<?php

use App\Http\Controllers\FeedbackPageController;
use App\Http\Controllers\MaintextController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;

Route::view('/pages/about', 'pages.about');
Route::view('/pages/contacts', 'pages.contacts');

Route::get('/pages/gallery', [GalleryController::class, 'index']);
Route::get('/pages/feedback', [FeedbackPageController::class, 'create']);
Route::post('/pages/feedback', [FeedbackPageController::class, 'store']);
Route::get('/', [MaintextController::class, 'index']);

Route::get('/{any}', [MaintextController::class, 'index'])
    ->where('any', '^(?!api|pages|up).*$');