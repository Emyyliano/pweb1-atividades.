<?php

use Illuminate\Support\Facades\Route;

// 1. A rota inicial que já vem no projeto
Route::get('/', function () {
    return view('welcome');
});

// 2. Rota que devolve um texto
Route::get('/ola', function () {
    return 'Olá, Feira Digital!';
});

// 3. Parâmetro obrigatório, só números
Route::get('/produto/{id}', function (int $id) {
    return "Produto número $id";
})->whereNumber('id');

// 4. Parâmetro opcional, com valor padrão
Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, $nome! Bem-vindo à feira.";
})->name('saudacao');

// 5. Route::view: a rota entrega uma view direto, sem closure nem controller
Route::view('/boas-vindas', 'welcome');

// 6. Redirecionamentos
Route::redirect('/loja', '/ola');               // 302: temporário
Route::permanentRedirect('/mercado', '/ola');   // 301: permanente

// 7. Rotas que aceitam mais de um verbo
Route::any('/qualquer', function () {
    return 'Esta rota aceita qualquer verbo. Você usou: ' . request()->method();
});

Route::match(['get', 'post'], '/contato', function () {
    return 'Contato recebido via ' . request()->method();
});

// 8. Rota com nome, e outra que usa o nome para montar o link
Route::get('/horario-de-funcionamento', function () {
    return 'Sábados, das 6h às 11h.';
})->name('horario');

Route::get('/links', function () {
    return '<a href="' . route('horario') . '">Ver o horário da feira</a>';
});
