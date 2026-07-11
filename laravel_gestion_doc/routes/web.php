<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DocumentosController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('documentos.index');
});


Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::resource('archivar', DocumentosController::class)->only(['index', 'create', 'store', 'destroy']);;
    Route::get('/documentos', function () {
        return view('documentos.index');
    })->name('documentos.index');
});
