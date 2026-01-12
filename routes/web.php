<?php

use App\Http\Controllers\HallsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Middleware\CheckAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\GenreController;
use App\Models\Film;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\AdminsController;
use App\Http\Controllers\locationController;
use App\Http\Controllers\Auth\ForgotPasswordController;

Route::get('/', function () {
    $films = Film::latest()->take(10)->get();
    return view('home', compact('films'));
});

// centrale manager middleware hier kunnen alleen centrale managers dingen doen
/*Route::middleware(CheckAdmin::class)->group(function () {*/
    Route::resource('categories', CategoriesController::class);
    Route::resource('halls', HallsController::class);
/*});*/

Route::get('/forgot-password', [ForgotPasswordController::class,  'forgotPasswordPage'])->name('the page for people that forgot their password. input their email here');
Route::post('requestReset', [ForgotPasswordController::class, 'requestReset'])->name('function logic to trigger mail being sent for password change');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'resetPasswordPage'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'storeNewPassword'])->name('password updaten');

Route::get('/login', [AuthController::class, 'show']);
Route::post('/login', [AuthController::class, 'login']);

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

Route::get('/Cinemas', [CinemaController::class, 'showCinemas'])->name('Cinemas');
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



// Admin routes
Route::get('/admins', [AdminsController::class, 'index'])->name('admins.index');
Route::get('/admins/create', [AdminsController::class, 'create'])->name('admins.create');
Route::get('/admins/{id}/edit', [AdminsController::class, 'edit'])->name('admins.edit');
Route::post('/admins', [AdminsController::class, 'store'])->name('admins.store');
Route::post('/admins/{id}/update', [AdminsController::class, 'update'])->name('admins.update');
Route::post('/admins/{id}/delete', [AdminsController::class, 'destroy'])->name('admins.delete');



// Login routes
route::get('/Auth', [AuthController::class, 'index'])->name('login');
//Route::get('/login', [ForgotPasswordController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Registratie routes
Route::get('/registratie', [AuthController::class, 'showRegistrationForm'])->name('registratie.show');
Route::post('/registratie', [AuthController::class, 'registratie'])->name('registratie');
//Route::post('/registratie', [ForgotPasswordController::class, 'registratie'])->name('registratie');
