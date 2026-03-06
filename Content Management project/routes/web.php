<?php

use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'index']);
Route::resource('blogs', BlogController::class)->except(['destroy']);
Route::patch('/blogs/{blog}/toggle-publish', [BlogController::class, 'togglePublish'])
    ->name('blogs.toggle-publish');
