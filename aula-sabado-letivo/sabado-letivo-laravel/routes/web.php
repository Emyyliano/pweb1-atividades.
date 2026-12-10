<?php

use App\Domain\Transporte\Onibus;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VeiculoController;

Route::get('/', fn () => view('inicio', [
    'sistema' => 'Transporte Escolar',
    'tema' => 'Tema 14 · Cadastro e simulação da frota',
]))->name('inicio');

Route::get('/sobre', fn () => 'Cadastro e simulação da frota de transporte escolar.');

Route::get('/status', fn () => [
    'sistema' => 'Transporte Escolar',
    'tema' => 14,
    'autor' => 'Emyliano Carvalho Costa',
    'versao' => '1.0',
]);

Route::get('/simular/{quantidade}', function (int $quantidade) {
    $onibus = new Onibus('ABC-1234', 44);
    $total = number_format($onibus->calcularCusto($quantidade), 2, ',', '.');

    return "Custo de {$quantidade} km: R$ {$total}";
})->whereNumber('quantidade');

Route::get('/manutencao', fn () => response('Sistema em manutenção', 503));
Route::redirect('/inicio', '/');

Route::get('/veiculos', [VeiculoController::class, 'index'])->name('veiculos.index');

Route::get('/veiculos/novo', [VeiculoController::class, 'create'])->name('veiculos.create');
Route::post('/veiculos', [VeiculoController::class, 'store'])->name('veiculos.store');

Route::get('/veiculos/json', [VeiculoController::class, 'json'])->name('veiculos.json');

Route::get('/veiculos/{indice}', [VeiculoController::class, 'show'])
    ->whereNumber('indice')
    ->name('veiculos.show');

Route::fallback(fn () => response()->view('nao-encontrada', [], 404));