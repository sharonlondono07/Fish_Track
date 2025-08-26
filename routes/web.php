<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AprendizController;
use App\Http\Controllers\Admin\LotController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ProcessingController;
use App\Http\Controllers\Admin\ClassificationController;
use App\Http\Controllers\Admin\PackingController;

Route::get('/', function () {
    return view('welcome');
});

// 👇 Aquí aseguramos que dashboard use el middleware "auth"
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Perfil (para cualquier autenticado)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas del Administrador
Route::middleware(['web', 'auth', 'role:admin'])
->prefix('admin')
->name('admin.')
->group(function () {
    // Dashboard principal
    Route::get('/', [LotController::class, 'dashboard'])->name('dashboard');

    // Gestión de Lotes
    Route::resource('lotes', LotController::class)->only(['index','create','store','show']);

    // Configuración del Sistema
    Route::get('system', [SystemController::class, 'index'])->name('system.index');
    Route::post('system/species', [SystemController::class, 'updateSpecies'])->name('system.species');
    Route::post('system/categories', [SystemController::class, 'updateCategories'])->name('system.categories');
    Route::post('system/report-formats', [SystemController::class, 'updateReportFormats'])->name('system.report-formats');

    // Reportes y Exportación
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('reports/generate', [ReportController::class, 'generateReport'])->name('reports.generate');
    Route::get('reports/traceability', [ReportController::class, 'traceability'])->name('reports.traceability');

    // Procesamiento por etapas
    Route::post('lotes/{lot}/rayado', [ProcessingController::class, 'rayado'])->name('lotes.rayado');
    Route::post('lotes/{lot}/eviscerado', [ProcessingController::class, 'eviscerado'])->name('lotes.eviscerado');
    Route::post('lotes/{lot}/lavado', [ProcessingController::class, 'lavado'])->name('lotes.lavado');

    // Clasificación y empaque
    Route::post('lotes/{lot}/clasificacion', [ClassificationController::class, 'store'])->name('lotes.clasificacion.store');
    Route::delete('lotes/{lot}/clasificacion/{classification}', [ClassificationController::class, 'destroy'])->name('lotes.clasificacion.destroy');

    Route::post('lotes/{lot}/empaque', [PackingController::class, 'store'])->name('lotes.empaque.store');
    Route::post('lotes/{lot}/finalizar', [PackingController::class, 'finalize'])->name('lotes.finalizar');
});

// Rutas para aprendices
Route::middleware(['auth', 'role:aprendiz'])->group(function () {
    Route::get('/aprendiz/dashboard', [AprendizController::class, 'index'])->name('aprendiz.dashboard');
});

require __DIR__.'/auth.php';

