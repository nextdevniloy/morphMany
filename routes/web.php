<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/video', [VideoController::class, 'index']);
Route::get('/post', [PostController::class, 'index']);
Route::get('/comment', [CommentController::class, 'index']);