<?php

use App\Http\Controllers\Auth\DevLoginController;
use App\Http\Controllers\Dev\MailPreviewController;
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
| /dev/mail          → preview every email in English and French
|
*/

Route::get('/dev/login/{role}', DevLoginController::class)->name('dev.login');
Route::get('/dev/mail', [MailPreviewController::class, 'index'])->name('dev.mail.index');
Route::get('/dev/mail/{email}', [MailPreviewController::class, 'show'])->name('dev.mail.show');
