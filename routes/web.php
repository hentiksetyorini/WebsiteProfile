<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class,'index']);
Route::get('/home', [HomeController::class,'index']);
Route::get('/about', [HomeController::class,'about']);
Route::get('/contact', [HomeController::class,'contact']);
Route::get('/blog', [BlogController::class, 'index']);
Route::get('/blog/article1', [BlogController::class,'article1']);
Route::get('/blog/article2', [BlogController::class,'article2']);
Route::get('/blog/article3', [BlogController::class,'article3']);
// Route::get('/blog/{artikel}', [BlogController::class, 'artikels']);