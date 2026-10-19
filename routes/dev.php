<?php

use App\Http\Controllers\Auth\DevLoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Local development routes
|--------------------------------------------------------------------------
|
| Only loaded when APP_ENV=local. Never add anything here that production
| needs.
|
| /dev/login/member  → sign in as the seeded member
| /dev/login/admin   → sign in as the seeded admin
|
*/

Route::get('/dev/login/{role}', DevLoginController::class)->name('dev.login');
