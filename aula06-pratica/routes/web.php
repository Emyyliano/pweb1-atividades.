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

