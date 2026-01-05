<?php

use App\Http\Controllers\locationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\AdminsController;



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
//Route::get('/Edit', function () {
//    return view('Cinemas.cinemasEdit');
//})->name('Edit');


Route::get('/Cinemas', [CinemaController::class, 'showCinemas'])->name('Cinemas');

//Route::get('/Create', function () {
//    return view('Cinemas.cinemaCreate');
//})->name('Create.page');



Route::get('/Cinemas/createcinema', [CinemaController::class, 'showCreateCinema'])->name('createcinema');
Route::post('/Cinemas/createcinema', [CinemaController::class, 'CreateCinemas'])->name('createcinema.post');

Route::get('/Cinemas/{id}/edit', [CinemaController::class, 'showEditCinema'])->name('cinema.edit');
Route::post('/Cinemas/{id}/edit', [CinemaController::class, 'EditCinema'])->name('cinema.update');


Route::post('/Cinemas/{id}/delete', [CinemaController::class, 'deleteCinema'])->name('cinema.delete');


//location
Route::get('/locations/locationDashboard', [LocationController::class, 'showLocation'])->name('locations');
Route::get('/locations/{id}/locationEdit', [LocationController::class, 'ShowEditLocation'])->name('locationEdit');
Route::get('/locations/locationCreate', [LocationController::class, 'ShowCreateLocation'])->name('locationCreate');


Route::post('/locations/{id}/locationDelete', [LocationController::class, 'DeleteLocation'])->name('deletelocation');
Route::post('/locations/{id}/locationEdit', [LocationController::class, 'EditLocation'])->name('locationEdit');
Route::post('/locations/locationCreate', [LocationController::class, 'CreateLocation'])->name('createlocation.post');



//Admins
//
//Route::get('/locations/locationDashboard', [LocationController::class, 'showLocation'])->name('locations');
//Route::get('/locations/{id}/locationEdit', [LocationController::class, 'ShowEditLocation'])->name('locationEdit');
//Route::get('/locations/locationCreate', [LocationController::class, 'ShowCreateLocation'])->name('locationCreate');
//
//
//Route::post('/locations/{id}/locationDelete', [LocationController::class, 'DeleteLocation'])->name('deletelocation');
//Route::post('/locations/{id}/locationEdit', [LocationController::class, 'EditLocation'])->name('locationEdit');
//Route::post('/locations/locationCreate', [LocationController::class, 'CreateLocation'])->name('createlocation.post');


// Admin routes
Route::get('/admins', [AdminsController::class, 'index'])->name('admins.index');
Route::get('/admins/create', [AdminsController::class, 'create'])->name('admins.create');
Route::get('/admins/{id}/edit', [AdminsController::class, 'edit'])->name('admins.edit');
Route::post('/admins', [AdminsController::class, 'store'])->name('admins.store');
Route::post('/admins/{id}/update', [AdminsController::class, 'update'])->name('admins.update');
Route::post('/admins/{id}/delete', [AdminsController::class, 'destroy'])->name('admins.delete');



