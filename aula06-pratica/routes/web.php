<?php

use App\Http\Controllers\CardapioController;
use App\Http\Controllers\InscricaoController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

// --- ROTAS BASE ---
Route::get('/', fn () => redirect()->route('inicio'));
Route::get('/feira', fn () => '<h1>Bem-vindo à Feira Digital!</h1>')->name('inicio');
Route::get('/quem-somos', fn () => '<h1>Sobre a Feira Digital</h1>')->name('sobre');
Route::get('/contato', fn () => '<h1>Contato da Feira Digital</h1>')->name('contato');

// --- A01 ---
Route::get('/meu-nome', fn () => 'Meu nome é Emyliano Carvalho Costa e estudo ADS no IFCE.');
Route::get('/cartao', function () {
    return '
        <h2>Emyliano Carvalho Costa</h2>
        <p>Semestre: 3º semestre de ADS</p>
        <ul>
            <li>Programação Web</li>
            <li>Música</li>
            <li>Tecnologia</li>
        </ul>
    ';
});

// --- A02 ---
Route::get('/perfil-json', function () {
    return [
        'nome' => 'Emyliano Carvalho Costa',
        'semestre' => 3,
        'media' => 8.5,
        'bolsista' => false,
        'disciplinas' => ['Programação Web I', 'Banco de Dados', 'Engenharia de Software'],
        'endereco' => ['cidade' => 'Boa Viagem', 'uf' => 'CE'],
    ];
});

Route::get('/perfil-criado', function () {
    return response()->json([
        'nome' => 'Emyliano Carvalho Costa',
        'semestre' => 3,
        'media' => 8.5,
        'bolsista' => false,
        'disciplinas' => ['Programação Web I', 'Banco de Dados', 'Engenharia de Software'],
        'endereco' => ['cidade' => 'Boa Viagem', 'uf' => 'CE'],
    ], 201);
});

