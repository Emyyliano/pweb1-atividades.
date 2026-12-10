<?php

use App\Domain\Transporte\Onibus;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VeiculoController;
use Illuminate\Http\Request;
use App\Http\Controllers\PaginaController;

Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::match(['get', 'post'], '/contato', 'contato')->name('contato');
});

Route::view('/sobre', 'sobre', ['versao' => '2.0'])->name('sobre');
Route::view('/manutencao', 'manutencao', [], 503);
Route::permanentRedirect('/catalogo', '/veiculos');

Route::get('/status', fn () => [
    'sistema' => 'Transporte Escolar',
    'tema' => 14,
    'autor' => 'Emyliano Carvalho Costa',
    'versao' => '1.0',
]);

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

Route::controller(VeiculoController::class)
    ->prefix('veiculos')
    ->name('veiculos.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/json', 'json')->name('json');
        Route::get('/novo', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{indice}', 'show')->whereNumber('indice')->name('show');

        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->whereNumber(['indice', 'quantidade'])
            ->name('simular');
    });
Route::fallback(fn () => response()->view('nao-encontrada', [], 404));