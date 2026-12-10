<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;


Route::get('/', [PaginaController::class, 'inicio']);
Route::get('/', [PaginaController::class, 'inicio'])
->name('inicio');
Route::get('/sobre', [PaginaController::class, 'sobre'])
->name('sobre');

Route::redirect('/loja', '/ola');
Route::permanentRedirect('/mercado', '/ola');

Route::get('/produto/{id}', function (int $id) {
    return "Produto número $id";
})->whereNumber('id');

Route::get('/saudacao/{nome?}',
[PaginaController::class, 'saudacao'])
->name('saudacao');

Route::any('/qualquer', function () {
    return 'Você usou: ' . request()->method();
});

Route::match(['get', 'post'], '/contato', function () {
    return 'Contato recebido via ' . request()->method();
});

Route::get('/horario-de-funcionamento', function () {
    return 'Sábados, das 6h às 11h.';
})->name('horario');

Route::get('/links', function () {
    return '<a href="' . route('horario') . '">'
    . 'Ver o horário da feira</a>';
});

Route::get('/soma/{a}/{b}',
    [PaginaController::class, 'soma'])
    ->whereNumber(['a', 'b'])
    ->name('soma');
