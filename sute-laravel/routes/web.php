<?php

use App\Http\Controllers\SuteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SuteController::class, 'index'])->name('sute.index');

// Rotas
Route::post('/rotas', [SuteController::class, 'storeRota'])->name('rotas.store');
Route::delete('/rotas/{rota}', [SuteController::class, 'destroyRota'])->name('rotas.destroy');
Route::patch('/rotas/{rota}/veiculo', [SuteController::class, 'vincularVeiculo'])->name('rotas.vincular');

// Veículos
Route::post('/veiculos', [SuteController::class, 'storeVeiculo'])->name('veiculos.store');
Route::delete('/veiculos/{veiculo}', [SuteController::class, 'destroyVeiculo'])->name('veiculos.destroy');

// Alunos
Route::post('/alunos', [SuteController::class, 'storeAluno'])->name('alunos.store');
Route::patch('/alunos/{aluno}/mover', [SuteController::class, 'moverAluno'])->name('alunos.mover');
Route::delete('/alunos/{aluno}', [SuteController::class, 'destroyAluno'])->name('alunos.destroy');

// Exportar JSON
Route::get('/json', [SuteController::class, 'exportarJson'])->name('sute.json');