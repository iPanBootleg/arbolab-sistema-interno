<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\MatriculaController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\CertificadoController;

// Login Routes
Route::get('/login', [LoginController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'store'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Alunos
    Route::resource('alunos', AlunoController::class);
    
    // Matrículas
    Route::resource('matriculas', MatriculaController::class);
    Route::post('/matriculas/{matricula}/cancelar', [MatriculaController::class, 'cancelar'])->name('matriculas.cancelar');
    Route::post('/matriculas/{matricula}/trancar', [MatriculaController::class, 'trancar'])->name('matriculas.trancar');
    Route::post('/matriculas/{matricula}/reativar', [MatriculaController::class, 'reativar'])->name('matriculas.reativar');
    
    // Pagamentos
    Route::resource('pagamentos', PagamentoController::class);
    
    // Certificados
    Route::resource('certificados', CertificadoController::class, ['only' => ['index', 'show']]);
});

// Root route: redirecionar para login se não autenticado, dashboard se autenticado
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});
