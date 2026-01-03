<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', function () {
    return view('home');
});

Route::get('/forgot-password', [AuthController::class,  'forgotPasswordPage'])->name('the page for people that forgot their password. input their email here');
Route::post('/requestreset', [AuthController::class, 'requestReset'])->name('function logic to trigger mail being sent for password change');
