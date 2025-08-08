<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScreenshotController;



Route::post('/generate', [ScreenshotController::class, 'generateFromImage'])->name('generate');

Route::get('/upload', function () {
    return view('upload');
});

Route::get('/test-ws', function () {
    return view('test-ws');
});

