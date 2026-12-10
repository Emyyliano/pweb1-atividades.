<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarracaController extends Controller
{
    // As barracas da feira. Por enquanto, um array; na Aula 07, o banco.
    private function barracas(): array
    {
        return [
            1 => ['nome' => 'Barraca do Seu Zé', 'produtor' => 'José', 'produtos' => 'queijo e manteiga'],
            2 => ['nome' => 'Doces da Dona Maria', 'produtor' => 'Maria', 'produtos' => 'rapadura e cocada'],
            3 => ['nome' => 'Mel do Sertão', 'produtor' => 'Antônio', 'produtos' => 'mel e cera'],
        ];
    }

    /**
     * GET /barracas  (barracas.index)
     */
    public function index()
    {
        return view('barracas.index', ['barracas' => $this->barracas()]);
    }

    /**
     * GET /barracas/{barraca}  (barracas.show)
     */
    public function show(string $barraca)
    {
        $barracas = $this->barracas();

        if (! isset($barracas[$barraca])) {
            abort(404);
        }

        return view('barracas.show', [
            'id' => $barraca,
            'barraca' => $barracas[$barraca],
        ]);
    }

    // Os outros 5 métodos do resource (create, store, edit, update e destroy)
    // foram gerados pelo --resource, mas não têm rota: o ->only(['index', 'show'])
    // no web.php criou só as rotas de listar e mostrar.
    public function create() {}
    public function store(Request $request) {}
    public function edit(string $barraca) {}
    public function update(Request $request, string $barraca) {}
    public function destroy(string $barraca) {}
}
