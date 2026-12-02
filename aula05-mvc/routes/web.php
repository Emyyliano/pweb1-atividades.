<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PaginaController;

Route::get('/', [PaginaController::class, 'home'])->name('home');
Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/sobre', function () {
    return view('sobre');
})->name('sobre');

Route::get('/contato', function () {
    return view('contato');
})->name('contato');

Route::get('/veiculos/{id}', function (int $id) {
    return "Detalhes do veículo número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}! Bem-vindo ao SUTE.";
});
Route::post('/mensagem', function () {
    return 'Mensagem recebida pelo SUTE';
});

Route::get('/veiculos', function () {
    $veiculos = [
        ['id' => 1, 'tipo' => 'Ônibus', 'placa' => 'SUT-1020', 'capacidade' => 45, 'ativo' => true],
        ['id' => 2, 'tipo' => 'Van', 'placa' => 'SUT-3040', 'capacidade' => 15, 'ativo' => true],
        ['id' => 3, 'tipo' => 'Micro-ônibus', 'placa' => 'SUT-5060', 'capacidade' => 28, 'ativo' => false],
    ];

    $aviso = "<script>alert('XSS executado!');</script> Manutenção preventiva sexta-feira.";

    return view('veiculos.index', compact('veiculos', 'aviso'));
})->name('veiculos.index');

Route::redirect('/inicio', '/');

Route::fallback(function () {
    return response('Essa página não existe no sistema SUTE.', 404);
});

