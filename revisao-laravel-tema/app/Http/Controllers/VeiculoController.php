<?php

namespace App\Http\Controllers;

use App\Domain\Transporte\Onibus;
use App\Domain\Transporte\Van;
use App\Domain\Transporte\Veiculo;
use Illuminate\Http\Request;
use InvalidArgumentException;

class VeiculoController extends Controller
{
    private function itens(): array
    {
        $fixos = [
            new Onibus('ABC-1234', 44),
            new Van('DEF-5678', 15),
            new Onibus('GHI-9012', 48),
        ];

        $cadastrados = array_map($this->criar(...), session('veiculos', []));

        return array_merge($fixos, $cadastrados);
    }

    public function create()
    {
        return view('veiculos.create');
    }
    public function index()
    {
        return view('veiculos.index', ['veiculos' => $this->itens()]);
    }
    private function criar(array $dados): Veiculo
    {
        $placa = strtoupper($dados['placa']);
        $capacidade = (int) $dados['capacidade'];

        return match ($dados['tipo']) {
            'onibus' => new Onibus($placa, $capacidade),
            'van' => new Van($placa, $capacidade),
        };
    }
    public function simular(Request $request, int $indice, int $quantidade = 1)
    {
        $veiculo = $this->itens()[$indice] ?? abort(404);
        $total = $veiculo->calcularCusto($quantidade);

        if ($request->query('formato') === 'json') {
            return response()->json([
                'placa' => $veiculo->getPlaca(),
                'quilometros' => $quantidade,
                'total' => $total,
            ]);
        }

        return view('veiculos.simular', compact('veiculo', 'quantidade', 'total'));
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
    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => ['required', 'in:onibus,van'],
            'placa' => ['required', 'string', 'min:7', 'max:8', 'regex:/^[A-Za-z]{3}-?[0-9][A-Za-z0-9][0-9]{2}$/'],
            'capacidade' => ['required', 'integer'],
        ]);

        try {
            $veiculo = $this->criar($dados);
        } catch (InvalidArgumentException $erro) {
            return back()
                ->withErrors(['capacidade' => $erro->getMessage()])
                ->withInput();
        }

        session()->push('veiculos', $dados);

        return redirect()->route('veiculos.index')
            ->with('sucesso', "Veículo {$veiculo->getPlaca()} cadastrado!");
    }
}