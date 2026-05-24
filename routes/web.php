<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SeanceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\ResultatExamenController;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/nos-formations', [PublicController::class, 'formations'])->name('formations.public');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::get('/apropos', fn () => view('apropos'))->name('apropos');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    /*
    |--------------------------------------
    | DEFAULT DASHBOARD (redirect handler)
    |--------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{id}', [MessageController::class, 'show'])->name('messages.show');

        Route::get('users/export-pdf', [UserController::class, 'exportPdf'])->name('users.exportPdf');
        Route::get('formations/export-pdf', [FormationController::class, 'exportPdf'])->name('formations.exportPdf');
        Route::get('seances/export-pdf', [SeanceController::class, 'exportPdf'])->name('seances.exportPdf');
        Route::get('paiements/export-pdf', [PaiementController::class, 'exportPdf'])->name('paiements.exportPdf');

        Route::resource('users', UserController::class);
        Route::resource('formations', FormationController::class)->except(['show']);
        Route::resource('seances', SeanceController::class);
        Route::resource('paiements', PaiementController::class);

        Route::get('/reservations', [ReservationController::class, 'indexAdmin'])->name('reservations.index');
        Route::patch('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.updateStatus');
    });

    /*
    |--------------------------------------------------------------------------
    | ASSISTANTE
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:assistante'])->prefix('assistante')->name('assistante.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('seances', SeanceController::class);
        Route::resource('paiements', PaiementController::class);

        Route::get('/seances/export-pdf', [SeanceController::class, 'exportPdf'])->name('seances.exportPdf');
        Route::get('/paiements/export-pdf', [PaiementController::class, 'exportPdf'])->name('paiements.exportPdf');

        Route::get('/reservations', [ReservationController::class, 'indexAdmin'])->name('reservations.index');
        Route::patch('/reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.updateStatus');
    });

    /*
    |--------------------------------------------------------------------------
    | MONITEUR
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:moniteur'])->prefix('moniteur')->name('moniteur.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/seances', [SeanceController::class, 'index'])->name('seances.index');
        Route::get('/planning', [SeanceController::class, 'index'])->name('planning');

        Route::get('/dashboard/resultat_examens', [ResultatExamenController::class, 'index'])->name('resultat_examens.index');
        Route::get('/dashboard/resultat_examens/create', [ResultatExamenController::class, 'create'])->name('resultat_examens.create');
        Route::post('/dashboard/resultat_examens', [ResultatExamenController::class, 'store'])->name('resultat_examens.store');
    });

    /*
    |--------------------------------------------------------------------------
    | CANDIDAT
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:candidat'])->prefix('candidat')->name('candidat.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/formations', [PublicController::class, 'formations'])->name('formations');

        Route::resource('reservations', ReservationController::class)
            ->only(['index', 'create', 'store', 'destroy']);

        Route::get('/paiements', [PaiementController::class, 'indexCandidat'])->name('paiements.index');
        Route::get('/paiements/{paiement}/pay', [PaiementController::class, 'pay'])->name('paiements.pay');
        Route::post('/paiements/{paiement}/success', [PaiementController::class, 'success'])->name('paiements.success');
        Route::get('/paiements/{paiement}/invoice', [PaiementController::class, 'downloadInvoice'])->name('paiements.invoice');
    });

    /*
    |--------------------------------------------------------------------------
    | PROFILE (COMMON)
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';