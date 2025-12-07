<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Restaurante;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DuenoDashboardController;
use App\Http\Controllers\AdminRestauranteController;
use App\Http\Controllers\Api\RestauranteApiController;
use App\Http\Controllers\DuenoReservacionController;


/*Route::get('/', function () {
    return view('welcome');
});
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth'])->group(function () {

Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {


    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/restaurantes/create', [AdminRestauranteController::class, 'create'])->name('restaurantes.create');
    Route::post('/restaurantes', [AdminRestauranteController::class, 'store'])->name('restaurantes.store');

    Route::get('/restaurantes/{id}/edit', [AdminRestauranteController::class, 'edit'])->name('restaurantes.edit');
    Route::put('/restaurantes/{id}', [AdminRestauranteController::class, 'update'])->name('restaurantes.update');

    Route::patch('/restaurantes/{id}/toggle', [AdminRestauranteController::class, 'toggleStatus'])->name('restaurantes.toggle');

});

    Route::middleware(['role:dueno'])->prefix('dueno')->name('dueno.')->group(function () {
        Route::get('/dashboard', [DuenoDashboardController::class, 'index'])->name('dashboard');

        Route::post('/reservas/{reservacion}/confirmar', [DuenoDashboardController::class, 'confirmarAsistencia'])->name('reservas.confirmar');
        Route::post('/reservas/{reservacion}/reportar', [DuenoDashboardController::class, 'reportarInasistencia'])->name('reservas.reportar');
    });

});

Route::get('/', function () {

    $paraEstaNoche = Restaurante::where('activo', true)
        ->orderBy('id_restaurante', 'asc')
        ->limit(5)
        ->get();

    $recomendados = Restaurante::where('activo', true)
        ->orderBy('id_restaurante', 'asc')
        ->skip(5)
        ->limit(5)
        ->get();

    $masRestaurantes = Restaurante::where('activo', true)
        ->orderBy('id_restaurante', 'asc')
        ->skip(10)
        ->limit(5)
        ->get();

    return view('index', [
        'restaurantesRecomendados' => $recomendados,
        'restaurantesParaNoche' => $paraEstaNoche,
        'masRestaurantes' => $masRestaurantes
    ]);
})->name('index');


Route::get('/restaurantes/{restaurante}', function (App\Models\Restaurante $restaurante) {
    return "Estás viendo la página de: " . $restaurante->nombre;
})->name('restaurantes.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::patch('/admin/restaurantes/{restaurante}/toggle-activo', [AdminRestauranteController::class, 'toggleActivo'])
    ->name('admin.restaurantes.toggleActivo');

Route::post('/dueno/reservas/{id}/confirmar', [DuenoReservacionController::class, 'confirmar'])
    ->name('dueno.reservas.confirmar');

Route::post('/dueno/reservas/{id}/reportar', [DuenoReservacionController::class, 'reportar'])
    ->name('dueno.reservas.reportar');
require __DIR__ . '/auth.php';
