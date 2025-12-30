<?php

use App\Http\Controllers\HallsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::resource('halls', HallsController::class);
