<?php

namespace App\Http\Controllers;

use App\Domain\Onibus;
use App\Domain\Van;

class VeiculoController extends Controller
{
    private function frota(): array
    {
        return [
            1 => new Onibus(1, 'ABC-1234', 44, true),
            2 => new Van(2, 'DEF-5678', 15, true),
            3 => new Onibus(3, 'GHI-9012', 48, false),
        ];
    }

    public function index()
    {
        $veiculos = $this->frota();
        return view('veiculos.index', compact('veiculos'));
    }

    public function show(int $id)
    {
        $veiculos = $this->frota();

        if (!isset($veiculos[$id])) {
            abort(404);
        }

        $veiculo = $veiculos[$id];
        return view('veiculos.show', compact('veiculo'));
    }
}