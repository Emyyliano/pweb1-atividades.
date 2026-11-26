<?php

namespace App\Http\Controllers;

class ProdutoController extends Controller
{
    private function produtos(): array
    {
        return [
            1 => ['nome' => 'Queijo Coalho', 'preco' => 28.0, 'categoria' => 'laticinios', 'estoque' => 12],
            2 => ['nome' => 'Doce de Leite Caseiro', 'preco' => 15.5, 'categoria' => 'doces', 'estoque' => 8],
            3 => ['nome' => 'Mel de Abelha Nativa', 'preco' => 35.0, 'categoria' => 'mel', 'estoque' => 0],
            4 => ['nome' => 'Rapadura Preta', 'preco' => 6.0, 'categoria' => 'doces', 'estoque' => 20],
            5 => ['nome' => 'Manteiga da Terra', 'preco' => 18.0, 'categoria' => 'laticinios', 'estoque' => 5],
        ];
    }

    public function index()
    {
        $produtos = $this->produtos();

        return view('produtos.index', compact('produtos'));
    }

    public function show(int $id)
    {
        $produtos = $this->produtos();

        if (!isset($produtos[$id])) {
            abort(404);
        }

        $produto = $produtos[$id];

        return view('produtos.show', compact('id', 'produto'));
    }

    public function categoria(string $categoria)
    {
        $produtos = array_filter(
            $this->produtos(),
            fn ($produto) => $produto['categoria'] === $categoria
        );

        if (empty($produtos)) {
            abort(404);
        }

        return view('produtos.index', compact('produtos', 'categoria'));
    }

    public function showJson(int $id)
    {
        $produtos = $this->produtos();

        if (!isset($produtos[$id])) {
            return response()->json([
                'erro' => "Produto {$id} não encontrado",
            ], 404);
        }

        return response()->json(array_merge(['id' => $id], $produtos[$id]), 200);
    }
}