<?php

use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LhkController;
use App\Http\Controllers\MOUController;
use App\Http\Controllers\SKController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\UserController;
use App\Models\SuratMasuk;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/update',function(){
Artisan::call('storage:link');
});

Route::get('/', function () {
    return redirect()->route('dashboard');
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {

    Route::resource('users', UserController::class);
    Route::get('dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::get('/lhk', [LHKController::class, 'index'])->name('lhk.index');
    Route::get('/lhk/create', [LHKController::class, 'create'])->name('lhk.create');
    Route::post('/lhk/store', [LHKController::class, 'store'])->name('lhk.store');
    Route::get('/lhk/edit/{id}', [LHKController::class, 'edit'])->name('lhk.edit');
    Route::put('/lhk/update/{id}', [LHKController::class, 'update'])->name('lhk.update');
    Route::delete('/lhk/destroy/{id}', [LHKController::class, 'destroy'])->name('lhk.destroy');
    Route::get('/lhk/download/{id}', [LHKController::class, 'download'])->name('lhk.download');
    Route::get('/lhk/show/{id}', [LHKController::class, 'show'])->name('lhk.show');
    Route::resource('suratmasuk', SuratMasukController::class);


    Route::get('mou', [MOUController::class, 'index'])->name('mou.index');
    Route::get('mou/create', [MOUController::class, 'create'])->name('mou.create');
    Route::post('mou/store', [MOUController::class, 'store'])->name('mou.store');
    Route::get('mou/edit/{id}', [MOUController::class, 'edit'])->name('mou.edit');
    Route::put('mou/update/{id}', [MOUController::class, 'update'])->name('mou.update');
    Route::delete('mou/destroy/{id}', [MOUController::class, 'destroy'])->name('mou.destroy');
    Route::get('mou/download/{id}', [MOUController::class, 'download'])->name('mou.download');
    Route::get('mou/show/{id}', [MOUController::class, 'show'])->name('mou.show');


    Route::get('sk', [SKController::class, 'index'])->name('sk.index');
    Route::get('sk/create', [SKController::class, 'create'])->name('sk.create');
    Route::post('sk/store', [SKController::class, 'store'])->name('sk.store');
    Route::get('sk/edit/{id}', [SKController::class, 'edit'])->name('sk.edit');
    Route::put('sk/update/{id}', [SKController::class, 'update'])->name('sk.update');
    Route::delete('sk/destroy/{id}', [SKController::class, 'destroy'])->name('sk.destroy');
    Route::get('sk/download/{id}', [SKController::class, 'download'])->name('sk.download');
    Route::get('sk/show/{id}', [SKController::class, 'show'])->name('sk.show');



    Route::get('surat-keluar', [SuratKeluarController::class, 'index'])->name('surat-keluar.index');
    Route::get('surat-keluar/create', [SuratKeluarController::class, 'create'])->name('surat-keluar.create');
    Route::post('surat-keluar/store', [SuratKeluarController::class, 'store'])->name('surat-keluar.store');
    Route::get('surat-keluar/edit/{id}', [SuratKeluarController::class, 'edit'])->name('surat-keluar.edit');
    Route::put('surat-keluar/update/{id}', [SuratKeluarController::class, 'update'])->name('surat-keluar.update');
    Route::delete('surat-keluar/destroy/{id}', [SuratKeluarController::class, 'destroy'])->name('surat-keluar.destroy');
    Route::get('surat-keluar/downloadberkas/{id}', [SuratKeluarController::class, 'downloadberkas'])->name('surat-keluar.downloadberkas');
    Route::get('surat-keluar/downloadttd/{id}', [SuratKeluarController::class, 'downloadttd'])->name('surat-keluar.downloadttd');
    Route::get('surat-keluar/show/{id}', [SuratKeluarController::class, 'show'])->name('surat-keluar.show');

    Route::get('surat-masuk', [SuratMasukController::class, 'index'])->name('surat-masuk.index');
    Route::get('surat-masuk/create', [SuratMasukController::class, 'create'])->name('surat-masuk.create');
    Route::post('surat-masuk/store', [SuratMasukController::class, 'store'])->name('surat-masuk.store');
    Route::get('surat-masuk/edit/{id}', [SuratMasukController::class, 'edit'])->name('surat-masuk.edit');
    Route::put('surat-masuk/update/{id}', [SuratMasukController::class, 'update'])->name('surat-masuk.update');
    Route::delete('surat-masuk/destroy/{id}', [SuratMasukController::class, 'destroy'])->name('surat-masuk.destroy');
    Route::get('surat-masuk/downloadberkas/{id}', [SuratMasukController::class, 'downloadberkas'])->name('surat-masuk.downloadberkas');
    Route::get('surat-masuk/downloadttd/{id}', [SuratMasukController::class, 'downloadttd'])->name('surat-masuk.downloadttd');
    Route::get('surat-masuk/{id}', [SuratMasukController::class, 'show'])->name('surat-masuk.show');

    Route::get('backup-database', [DatabaseController::class, 'downloadDatabase'])->name('backup.database');
    Route::get('hapus-database', [DatabaseController::class, 'hapus'])->name('hapus.database');

    Route::get('database',function(){
        return view('database');
    })->name('database.index');
});
