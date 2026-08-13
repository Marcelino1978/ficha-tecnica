<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NaveSearchController;
use App\Livewire\FichaWizard;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth'])->group(function () {
    Route::get('/naves/registrar', function () {
        return view('naves.buscar');
    })->name('naves.buscar');

    Route::post('/naves/procesar-busqueda', [NaveSearchController::class, 'procesarBusqueda'])->name('naves.procesar-busqueda');
    Route::get('/naves/{nave}/ficha', FichaWizard::class)->name('ficha.wizard');
});

require __DIR__.'/auth.php';