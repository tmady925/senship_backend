<?php

use Illuminate\Support\Facades\Route;
use App\Auth\Controllers\RequestOtpController;
use App\Auth\Controllers\VerifyOtpController;
use App\Auth\Controllers\SetPinController;
use App\Auth\Controllers\LoginController;
use App\Auth\Controllers\LogoutController;
use App\Auth\Controllers\MeController;
use App\Auth\Controllers\VerifyDeviceOtpController;

Route::prefix('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | OTP
    |--------------------------------------------------------------------------
    */

    // Demande d’OTP (inscription / nouvel appareil)
    Route::post('/request-otp', [RequestOtpController::class, 'store'])
        ->middleware('throttle:5,1'); // 5 OTP / minute

    // Vérification OTP
    Route::post('/verify-otp', [VerifyOtpController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | PIN
    |--------------------------------------------------------------------------
    */

    // Création ou mise à jour du PIN
    Route::post('/set-pin', [SetPinController::class, 'store'])
        ->middleware('auth:sanctum');

    /*
    |--------------------------------------------------------------------------
    |--------------------------------------------------------------------------
    | LOGIN / LOGOUT
    |--------------------------------------------------------------------------
    */

    // Login par téléphone + PIN
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1');

    // Logout (révocation du token)
    Route::post('/logout', [LogoutController::class, 'store'])
        ->middleware('auth:sanctum');

    /*
    |--------------------------------------------------------------------------
    | USER
    |--------------------------------------------------------------------------
    */

    // Utilisateur connecté
    Route::get('/me', MeController::class)
        ->middleware('auth:sanctum');

    /*
    |--------------------------------------------------------------------------
    | DEVICE (NOUVEL APPAREIL)
    |--------------------------------------------------------------------------
    */

    // Validation OTP pour nouvel appareil
    Route::post('/device/verify-otp', [VerifyDeviceOtpController::class, 'store']);
});
