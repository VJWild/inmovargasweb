<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

// ==========================================
// RUTAS PÚBLICAS (Frontend)
// ==========================================
Route::get('/', [PublicController::class, 'inicio'])->name('inicio');
Route::get('/propiedades', [PublicController::class, 'propiedades'])->name('propiedades.index');
Route::get('/remodelaciones', [PublicController::class, 'remodelaciones'])->name('remodelaciones');
Route::get('/inmotips', [PublicController::class, 'inmotips'])->name('inmotips');
Route::get('/asesores', [PublicController::class, 'asesores'])->name('asesores');
Route::get('/contacto', [PublicController::class, 'contacto'])->name('contacto');

// ==========================================
// RUTAS PÚBLICAS (Frontend)
// ==========================================
Route::get('/', function () {
    return view('public.inicio');
})->name('inicio');

Route::get('/propiedades', function () {
    return view('public.propiedades.index');
})->name('propiedades.index');
Route::get('/propiedades/{id}', [App\Http\Controllers\PublicController::class, 'show'])->name('propiedades.show');

Route::get('/remodelaciones', function () {
    return view('public.remodelaciones');
})->name('remodelaciones');

Route::get('/inmotips', function () {
    return view('public.inmotips');
})->name('inmotips');

Route::get('/asesores', function () {
    return view('public.asesores');
})->name('asesores');

Route::get('/contacto', function () {
    return view('public.contacto');
})->name('contacto');


// ==========================================
// RUTAS PRIVADAS (Panel Administrativo Asesores)
// ==========================================
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard principal
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Gestión de Inmuebles
    // Route::resource('propiedades', PropertyController::class);

    // Perfil del Asesor en sesión
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/perfil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/perfil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
