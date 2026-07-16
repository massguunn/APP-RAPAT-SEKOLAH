<?php

//Deklarasi variabel
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotulenController;
use App\Http\Controllers\RapatController;
use App\Http\Controllers\PesertaRapatController;
use App\Http\Controllers\PengaturanController;


// kode untuk Route register
Route::get('/register', [RegisterController::class, 'index'])->name('register');

Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

//Kode untuk Route login & logout
Route::get('/', function () {return redirect('/login');});

Route::get('/login', [LoginController::class, 'index'])->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// kode untuk Route Dashboard
Route::middleware('auth')->group(function () {

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class,'index'])
    ->name('admin.dashboard');

Route::get('/wali/dashboard', [DashboardController::class,'waliDashboard'])
    ->name('wali.dashboard');

Route::get('/komite/dashboard', [DashboardController::class,'komiteDashboard'])
    ->name('komite.dashboard');

Route::get('/kepala/dashboard', [DashboardController::class,'kepalaDashboard'])
    ->name('kepala.dashboard');

});


Route::get('/calendar/events', [DashboardController::class, 'events'])->name('calendar.events');
    
// kode untuk route Jadwal Rapat
Route::resource('rapat', RapatController::class);

Route::get('/rapat/{rapat}/edit', [RapatController::class, 'edit'])->name('rapat.edit');

Route::put('/rapat/{rapat}', [RapatController::class, 'update'])->name('rapat.update');

});

//kode untuk route notulen
Route::middleware('auth')->group(function () {

Route::get('/notulen', [NotulenController::class, 'index'])
    ->name('notulen.index');

Route::get('/notulen/create', [NotulenController::class, 'create'])
    ->name('notulen.create');

Route::post('/notulen', [NotulenController::class, 'store'])
    ->name('notulen.store');
    
Route::get('/notulen/{notulen}/edit', [NotulenController::class, 'edit'])
    ->name('notulen.edit');

Route::put('/notulen/{notulen}', [NotulenController::class, 'update'])
    ->name('notulen.update');

Route::get('/notulen/{notulen}', [NotulenController::class, 'show'])
        ->name('notulen.show');

Route::delete('/notulen/{notulen}', [NotulenController::class, 'destroy'])
    ->name('notulen.destroy');

    Route::get('/notulen/{notulen}/cetak',
    [NotulenController::class,'cetak'])
    ->name('notulen.cetak');


});


//kode untuk route peserta rapat 
Route::middleware('auth')->group(function () {

Route::get('/rapat/{rapat}/peserta', [PesertaRapatController::class, 'index'])
    ->name('peserta.index');

Route::get('/rapat/{rapat}/peserta/create', [PesertaRapatController::class, 'create'])
    ->name('peserta.create');

Route::post('/rapat/{rapat}/peserta', [PesertaRapatController::class, 'store'])
    ->name('peserta.store');

Route::delete('/peserta/{peserta}', [PesertaRapatController::class, 'destroy'])
    ->name('peserta.destroy');

Route::put('/peserta/{peserta}', [PesertaRapatController::class, 'update'])
    ->name('peserta.update');

});

//kode untuk route pengaturan
Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');


//kode untuk route presensi
use App\Http\Controllers\PresensiRapatController;

Route::prefix('rapat/{rapat}/presensi')
    ->middleware('auth')
    ->group(function () {

        Route::get('/', [PresensiRapatController::class,'index'])
            ->name('presensi.index');

        Route::post('/generate', [PresensiRapatController::class,'generate'])
            ->name('presensi.generate');

        Route::put('/{presensi}', [PresensiRapatController::class,'update'])
            ->name('presensi.update');

    });