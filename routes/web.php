<?php

use App\Http\Controllers\CategoriesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/categories', [CategoriesController::class, 'index']);
Route::get('/categories/create', [CategoriesController::class, 'create']);
Route::post('/categories', [CategoriesController::class, 'store']);
Route::get('/categories/{category}/show', [CategoriesController::class, 'show']);
Route::get('/categories/{category}/edit', [CategoriesController::class, 'edit']);
Route::patch('/categories/{category}/update', [CategoriesController::class, 'update']);
Route::delete('/categories/{category}/destroy', [CategoriesController::class, 'destroy']);
