<?php

use App\Http\Controllers\CategoriesController;
use App\Http\Middleware\CheckAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});


Route::middleware(CheckAdmin::class)->group(function () {
    Route::resource('categories', CategoriesController::class);
});
