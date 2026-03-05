<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Beranda;
use App\Livewire\Lapak;
use App\Livewire\Notifikasi;
use App\Livewire\Profil;
use App\Livewire\Login;
use App\Livewire\Register;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Auth;

Route::get('/', Beranda::class);
Route::get('/lapak', Lapak::class)->name('lapak');
Route::get('/notifikasi', Notifikasi::class)->name('notifikasi');
Route::get('/profil', Profil::class)->name('profil');

Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');
Route::get('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
