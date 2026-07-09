<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return redirect('/login');
});


Route::get('/login', [LoginController::class, 'index'])->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);

// untuk Route Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// untuk Route Dashboard
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RapatController;

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    
          // Jadwal Rapat
    Route::resource('rapat', RapatController::class);

    Route::get('/rapat/{rapat}/edit', [RapatController::class, 'edit'])
    ->name('rapat.edit');

    Route::put('/rapat/{rapat}', [RapatController::class, 'update'])
    ->name('rapat.update');

});

Route::get('/calendar/events', [DashboardController::class, 'events'])
    ->name('calendar.events');


// untuk Route register

use App\Http\Controllers\Auth\RegisterController;

Route::get('/register', [RegisterController::class, 'index'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

    //untuk edit rapat