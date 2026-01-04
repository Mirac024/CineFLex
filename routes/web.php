<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', function () {
    return view('home');
});

Route::get('/forgot-password', [AuthController::class,  'forgotPasswordPage'])->name('the page for people that forgot their password. input their email here');
Route::post('requestReset', [AuthController::class, 'requestReset'])->name('function logic to trigger mail being sent for password change');
Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordPage'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'storeNewPassword'])->name('password updaten');
