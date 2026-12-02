<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sobre', function () {
    return 'Sistema Único de Transportes Escolares (SUTE)';
})->name('sobre');

Route::get('/contato', function () {
    return view('contato');
});

Route::get('/veiculos/{id}', function (int $id) {
    return "Detalhes do veículo número {$id}";
})->whereNumber('id');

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

