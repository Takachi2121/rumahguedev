<?php

use App\Http\Controllers\EmailController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RABController;
use App\Http\Controllers\RecommendController;
use App\Http\Controllers\SocialController;
use Illuminate\Support\Facades\Route;

Route::prefix('')->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('rumahgue');
    Route::post('/send-rab', [EmailController::class, 'send'])->name('send-rab');
    Route::post('/getRecommend', [RecommendController::class, 'getRecommend'])->name('get-recommend');
    Route::post('/getRab', [RABController::class, 'getRAB'])->name('get-rab');
    Route::post('/preview-rab', [EmailController::class,'previewPDF'])->name('preview-rab');
});
Route::prefix('login')->group(function(){
    Route::get('/', [PageController::class, 'loginView'])->name('login');
    Route::post('/verify', [LoginController::class, 'login'])->name('loginVerify');
    Route::post('/otp/request', [LoginController::class, 'requestOTP'])->name('request-otp');
    Route::post('/otp/verify-mitra', [LoginController::class, 'submitMitraForm'])->name('verify-mitra');
    Route::post('/otp/verify-final', [LoginController::class, 'verifyRegister'])->name('verify-register');
    Route::get('/auth/google', [SocialController::class, 'redirect'])->name('redirect');
    Route::get('/auth/google/callback', [SocialController::class, 'callback'])->name('callback');
    Route::post('/logout', [LoginController::class, 'logout'])->name('rumahgue-logout');
});

Route::prefix('register-mitra')->group(function(){
    Route::get('/', [PageController::class, 'registerMitra'])->name('daftarMitra');
});
