<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\GenreController;
use App\Models\Film;

Route::get('/', function () {
    $films = Film::latest()->take(10)->get();
    return view('home', compact('films'));
});

Route::get('/login', [LoginController::class, 'show']);
Route::post('/login', [LoginController::class, 'login']);


Route::get('/films', [FilmController::class, 'index']);
Route::get('/films/create', [FilmController::class, 'create']);
Route::post('/films', [FilmController::class, 'store']);
Route::get('/films/{id}', [FilmController::class, 'show']);
Route::get('/films/{id}/edit', [FilmController::class, 'edit']);
Route::put('/films/{id}', [FilmController::class, 'update']);
Route::delete('/films/{id}', [FilmController::class, 'destroy']);

Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/create', [GenreController::class, 'create']);
Route::post('/genres', [GenreController::class, 'store']);

Route::get('/genres/{id}/edit', [GenreController::class, 'edit']);
Route::put('/genres/{id}', [GenreController::class, 'update']);
Route::delete('/genres/{id}', [GenreController::class, 'destroy']);




Route::get('/logout', function () {
    session()->forget('user_id');
    return redirect('/login');
});
