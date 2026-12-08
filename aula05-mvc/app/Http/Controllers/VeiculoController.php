<?php

namespace App\Http\Controllers;

use App\Domain\Onibus;
use App\Domain\Van;
use Illuminate\Http\Request;

class VeiculoController extends Controller
{
    private function frotaPadrao(): array
    {
        return [
            1 => new Onibus(1, 'ABC-1234', 44, true),
            2 => new Van(2, 'DEF-5678', 15, true),
            3 => new Onibus(3, 'GHI-9012', 48, false),
        ];
    }

    private function obterFrota(): array
    {
        $frota = session('sute_veiculos');

        if (!is_array($frota) || empty($frota)) {
            $frota = $this->frotaPadrao();
            session(['sute_veiculos' => $frota]);
            return $frota;
        }

        foreach ($frota as $veiculo) {
            if (!is_object($veiculo) || !method_exists($veiculo, 'getResumo')) {
                $frota = $this->frotaPadrao();
                session(['sute_veiculos' => $frota]);
                break;
            }
        }

        return $frota;
    }

    public function index()
    {
        $veiculos = $this->obterFrota();
        return view('veiculos.index', compact('veiculos'));
    }

    public function show(int $id)
    {
        $veiculos = $this->obterFrota();

        if (!isset($veiculos[$id])) {
            abort(404);
        }

        $veiculo = $veiculos[$id];
        return view('veiculos.show', compact('veiculo'));
    }

    public function create()
    {
        return view('veiculos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => ['required', 'in:onibus,van'],
            'placa' => ['required', 'string', 'max:15'],
            'capacidade' => ['required', 'integer', 'min:1', 'max:80'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $veiculos = $this->obterFrota();
        $proximoId = empty($veiculos) ? 1 : (max(array_keys($veiculos)) + 1);
        $placaFormatada = strtoupper(trim($dados['placa']));
        $ativo = $request->boolean('ativo');

        $novoVeiculo = $dados['tipo'] === 'van'
            ? new Van($proximoId, $placaFormatada, (int) $dados['capacidade'], $ativo)
            : new Onibus($proximoId, $placaFormatada, (int) $dados['capacidade'], $ativo);

        $veiculos[$proximoId] = $novoVeiculo;
        session(['sute_veiculos' => $veiculos]);

        return redirect()
            ->route('veiculos.index')
            ->with('sucesso', "Veículo #{$proximoId} ({$placaFormatada}) cadastrado com sucesso!");
    }
}