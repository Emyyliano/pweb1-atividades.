<?php

use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

// Rotas que chamam o controller
Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/saudacao/{nome?}', [PaginaController::class, 'saudacao'])->name('saudacao');
Route::get('/soma/{a}/{b}', [PaginaController::class, 'soma'])
    ->whereNumber(['a', 'b'])
    ->name('soma');

Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');

// Rota que devolve um texto
Route::get('/ola', function () {
    return 'Olá, Feira Digital!';
});

// Parâmetro obrigatório, só números
Route::get('/produto/{id}', function (int $id) {
    return "Produto número $id";
})->whereNumber('id');

// Route::view: a rota entrega uma view direto, sem closure nem controller
Route::view('/boas-vindas', 'welcome');

// Redirecionamentos
Route::redirect('/loja', '/ola');               // 302: temporário
Route::permanentRedirect('/mercado', '/ola');   // 301: permanente

// Rotas que aceitam mais de um verbo
Route::any('/qualquer', function () {
    return 'Esta rota aceita qualquer verbo. Você usou: ' . request()->method();
});

Route::match(['get', 'post'], '/contato', function () {
    return 'Contato recebido via ' . request()->method();
});

// Rota com nome, e outra que usa o nome para montar o link
Route::get('/horario-de-funcionamento', function () {
    return 'Sábados, das 6h às 11h.';
})->name('horario');

Route::get('/links', function () {
    return '<a href="' . route('horario') . '">Ver o horário da feira</a>';
});
