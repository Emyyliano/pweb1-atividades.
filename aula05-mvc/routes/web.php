<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\VeiculoController;

Route::get('/', [PaginaController::class, 'home'])->name('home');
Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

Route::get('/veiculos', [VeiculoController::class, 'index'])->name('veiculos.index');
Route::get('/veiculos/novo', [VeiculoController::class, 'create'])->name('veiculos.create');
Route::post('/veiculos', [VeiculoController::class, 'store'])->name('veiculos.store');
Route::get('/veiculos/{id}', [VeiculoController::class, 'show'])
    ->whereNumber('id')
    ->name('veiculos.show');



Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}! Bem-vindo ao SUTE.";
});

Route::post('/mensagem', function () {
    return 'Mensagem recebida pelo SUTE';
});

Route::redirect('/inicio', '/');

Route::fallback(function () {
    return response('Essa página não existe no sistema SUTE.', 404);
});