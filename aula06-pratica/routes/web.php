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

// --- A03 ---
Route::get('/tabuada/{numero}', function (int $numero) {
    $saida = '';
    for ($i = 1; $i <= 10; $i++) {
        $saida .= "{$numero} x {$i} = " . ($numero * $i) . "<br>";
    }
    return $saida;
})->whereNumber('numero');

Route::get('/idade/{ano}', function (int $ano) {
    $anoAtual = (int) date('Y');
    $idade = $anoAtual - $ano;
    return "Quem nasceu em {$ano} tem ou vai fazer {$idade} anos em {$anoAtual}.";
})->whereNumber('ano');

Route::get('/boas-vindas-turma/{turma?}', fn (string $turma = 'ADS') => "Bem-vinda, turma de {$turma}!");

// --- A04 ---
Route::get('/admin', fn () => response('Área restrita', 403));
Route::get('/em-breve', fn () => response('Página em construção', 503));
Route::redirect('/loja', '/feira', 302);
Route::permanentRedirect('/produtos-antigos', '/produtos');

// --- A06 / A07: Cardápio com Controller ---
Route::get('/cardapio-do-dia', [CardapioController::class, 'index'])->name('cardapio');

// --- A08 / A09: Produtos ---
Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');
Route::get('/produtos/categoria/{categoria}', [ProdutoController::class, 'categoria'])
    ->whereAlpha('categoria')
    ->name('produtos.categoria');
Route::get('/produtos/{id}/json', [ProdutoController::class, 'showJson'])
    ->whereNumber('id')
    ->name('produtos.show-json');
Route::get('/produtos/{id}', [ProdutoController::class, 'show'])
    ->whereNumber('id')
    ->name('produtos.show');

// --- A10: Inscrição ---
Route::get('/inscricao', [InscricaoController::class, 'create'])->name('inscricao.create');
Route::post('/inscricao', [InscricaoController::class, 'store'])->name('inscricao.store');

// --- FALLBACK (SEMPRE POR ÚLTIMO) ---
Route::fallback(fn () => response('<h1>404 - Página não encontrada na Feira Digital</h1>', 404));