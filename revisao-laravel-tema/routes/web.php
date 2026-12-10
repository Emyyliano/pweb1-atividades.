<?php

use App\Domain\Transporte\Onibus;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VeiculoController;
use Illuminate\Http\Request;

Route::get('/', fn () => view('inicio', [
    'sistema' => 'Transporte Escolar',
    'tema' => 'Tema 14 · Cadastro e simulação da frota',
]))->name('inicio');

Route::view('/sobre', 'sobre', ['versao' => '2.0'])->name('sobre');
Route::view('/manutencao', 'manutencao', [], 503);
Route::permanentRedirect('/catalogo', '/veiculos');

Route::get('/status', fn () => [
    'sistema' => 'Transporte Escolar',
    'tema' => 14,
    'autor' => 'Emyliano Carvalho Costa',
    'versao' => '1.0',
]);
Route::match(['get', 'post'], '/contato', function (Request $request) {
    if ($request->isMethod('post')) {
        $request->validate([
            'mensagem' => ['required', 'string', 'min:10'],
        ]);

        return back()->with('sucesso', 'Mensagem recebida!');
    }

    return view('contato');
})->name('contato');

Route::any('/eco', fn (Request $request) => [
    'verbo' => $request->method(),
    'dados' => $request->all(),
]);

Route::get('/simular/{quantidade}', function (int $quantidade) {
    $onibus = new Onibus('ABC-1234', 44);
    $total = number_format($onibus->calcularCusto($quantidade), 2, ',', '.');

    return "Custo de {$quantidade} km: R$ {$total}";
})->whereNumber('quantidade');


Route::redirect('/inicio', '/');

Route::get('/veiculos', [VeiculoController::class, 'index'])->name('veiculos.index');

Route::get('/veiculos/novo', [VeiculoController::class, 'create'])->name('veiculos.create');
Route::post('/veiculos', [VeiculoController::class, 'store'])->name('veiculos.store');

Route::get('/veiculos/json', [VeiculoController::class, 'json'])->name('veiculos.json');

Route::get('/veiculos/{indice}/simular/{quantidade?}', [VeiculoController::class, 'simular'])
    ->whereNumber(['indice', 'quantidade'])
    ->name('veiculos.simular');
    
Route::get('/veiculos/{indice}', [VeiculoController::class, 'show'])
    ->whereNumber('indice')
    ->name('veiculos.show');

Route::fallback(fn () => response()->view('nao-encontrada', [], 404));