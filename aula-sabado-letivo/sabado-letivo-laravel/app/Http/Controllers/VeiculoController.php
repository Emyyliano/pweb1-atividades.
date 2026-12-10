<?php

namespace App\Http\Controllers;

use App\Domain\Transporte\Onibus;
use App\Domain\Transporte\Van;
use App\Domain\Transporte\Veiculo;

class VeiculoController extends Controller
{
    private function criar(array $dados): Veiculo
    {
        $placa = strtoupper($dados['placa']);
        $capacidade = (int) $dados['capacidade'];

        return match ($dados['tipo']) {
            'onibus' => new Onibus($placa, $capacidade),
            'van' => new Van($placa, $capacidade),
        };
    }

    private function itens(): array
    {
        return [
            new Onibus('ABC-1234', 44),
            new Van('DEF-5678', 15),
            new Onibus('GHI-9012', 48),
        ];
    }

    public function index()
    {
        return view('veiculos.index', ['veiculos' => $this->itens()]);
    }
    public function show(int $indice)
    {
        $veiculo = $this->itens()[$indice] ?? abort(404);

        return view('veiculos.show', compact('veiculo', 'indice'));
    }    
    public function json()
    {
        return response()->json(array_map(
            fn (Veiculo $veiculo) => $veiculo->paraArray(),
            $this->itens(),
        ));
    }   
}