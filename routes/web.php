<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CinemaController;


// Homepagina
Route::get('/', function () {
    return view('home');
})->name('home');




//route::get('/Cinemas', [Cinemas::class, 'cinemasCreate'])->name('Cinemas');



// Login routes
route::get('/Auth', [AuthController::class, 'index'])->name('login');
//Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Registratie routes
Route::get('/registratie', [AuthController::class, 'showRegistrationForm'])->name('registratie.show');
Route::post('/registratie', [AuthController::class, 'registratie'])->name('registratie');
//Route::post('/registratie', [AuthController::class, 'registratie'])->name('registratie');


//
//Route::get('/register', function () {
//    return view('Auth.registrationPage');
//})->name('register.page');


//cinemas routes
Route::get('/Edit', function () {
    return view('Cinemas.cinemasEdit');
})->name('Edit');

Route::get('/Cinemas', [CinemaController::class, 'showCinemas'])->name('Cinemas');

Route::get('/Create', function () {
    return view('Cinemas.cinemaCreate');
})->name('Create.page');



Route::get('/Cinemas/createcinema', [CinemaController::class, 'showCreateCinema'])->name('createcinema.show');
Route::post('/Cinemas/createcinema', [CinemaController::class, 'CreateCinemas'])->name('createcinema.post');

Route::get('/Cinemas/{id}/edit', [CinemaController::class, 'showEditCinema'])->name('cinema.edit');
Route::post('/Cinemas/{id}/edit', [CinemaController::class, 'EditCinema'])->name('cinema.update');


Route::post('/Cinemas/{id}/delete', [CinemaController::class, 'deleteCinema'])->name('cinema.delete');




