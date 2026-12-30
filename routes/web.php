<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PenawaranController;
use App\Http\Controllers\RABController;
use App\Http\Controllers\RecommendController;
use App\Http\Controllers\SocialController;
use Illuminate\Support\Facades\Route;

Route::prefix('')->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('rumahgue');
    Route::post('/send-rab', [EmailController::class, 'send'])->middleware(['auth', 'throttle:5,10'])->name('send-rab');
    Route::post('/getRecommend', [RecommendController::class, 'getRecommend'])->name('get-recommend');
    Route::post('/getRab', [RABController::class, 'getRAB'])->name('get-rab');
    Route::post('/preview-rab', [EmailController::class,'previewPDF'])->middleware('throttle:20,1')->name('preview-rab');

    Route::get('/properti', [PageController::class, 'properti'])->name('properti');
    Route::get('/properti/{slug}', [PageController::class, 'detailProperti'])->name('properti.detail');
    Route::get('/berita', [PageController::class, 'berita'])->name('berita');
    Route::get('/berita/{slug}', [PageController::class, 'detailBerita'])->name('berita.detail');
    Route::view('/cara-kerja', 'pages.cara-kerja')->name('cara-kerja');
    Route::view('/kontak', 'pages.kontak')->name('kontak');
    Route::view('/kebijakan-privasi', 'pages.privasi')->name('privasi');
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

Route::view('/lupa-password', 'pages.Auth.lupa')->name('password.request');
Route::post('/lupa-password', [AkunController::class, 'kirimLinkReset'])->middleware('throttle:5,10')->name('password.email');
Route::get('/reset-password/{token}', [AkunController::class, 'formReset'])->name('password.reset');
Route::post('/reset-password', [AkunController::class, 'simpanReset'])->middleware('throttle:10,10')->name('password.update');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [AkunController::class, 'profil'])->name('profil');
    Route::post('/profil', [AkunController::class, 'simpanProfil'])->name('profil.simpan');
    Route::post('/profil/password', [AkunController::class, 'gantiPassword'])->middleware('throttle:10,10')->name('profil.password');

    Route::get('/penawaran', [PenawaranController::class, 'form'])->name('penawaran');
    Route::post('/penawaran', [PenawaranController::class, 'simpan'])->middleware('throttle:10,10')->name('penawaran.simpan');
    Route::post('/tawaran/{tawaran}/pilih', [PenawaranController::class, 'pilih'])->name('tawaran.pilih');

    Route::get('/mitra', [PenawaranController::class, 'dashboard'])->name('mitra');
    Route::post('/mitra/tawar/{penawaran}', [PenawaranController::class, 'tawar'])->name('mitra.tawar');
});
