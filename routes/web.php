<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

// Requiere las rutas del panel de administración
require __DIR__.'/admin.php';

// Redirige la ruta principal al panel de administración
Route::redirect('/', '/admin');

// Grupo de rutas que requieren autenticación y verificación
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Ruta del dashboard principal
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Rutas para la gestión de tickets de soporte
    Route::resource('tickets', TicketController::class)->only(['index', 'create', 'store']);
});