<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role == 'admin') {
            return redirect()->route('home');
        } else {
            return redirect()->route('dashboard');
        }
    }
    return view('welcome');
});

Route::view('/unauthorized', 'unauthorized')->name('unauthorized');

// Routes for all authenticated users
Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::resource('students', StudentController::class);
    Route::resource('jurusans', JurusanController::class);
    Route::resource('kelas', KelasController::class);
});


Auth::routes();

// Routes requiring admin access
Route::middleware(['auth', 'admin'])->group(function () {
   Route::get('/home', [HomeController::class, 'index'])->name('home');
});

require __DIR__.'/auth.php';
