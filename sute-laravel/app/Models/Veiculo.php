<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Veiculo extends Model
{
    protected $fillable = [
        'tipo',
        'placa',
        'capacidade',
        'acessivel',
        'numero_eixos',
    ];

    protected $casts = [
        'acessivel' => 'boolean',
    ];

    public function rotas()
    {
        return $this->hasMany(Rota::class);
    }

    // Mantém a regra de cálculo de manutenção (Van com 20% de desconto, Ônibus multiplicado pelos eixos)
    public function calcularCustoManutencao(float $quilometros = 100.0): float
    {
        $custoBase = $quilometros * 2.0;

        if ($this->tipo === 'Van') {
            return $custoBase * 0.8;
        }

        $eixos = $this->numero_eixos ?? 2;
        return $custoBase * $eixos;
    }
}