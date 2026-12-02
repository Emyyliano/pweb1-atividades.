<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rota extends Model
{
    protected $fillable = [
        'nome',
        'distancia_km',
        'veiculo_id',
    ];

    // Agregação: Rota pode ter um Veículo
    public function veiculo()
    {
        return $this->belongsTo(Veiculo::class);
    }

    // Composição: Rota tem vários Alunos
    public function alunos()
    {
        return $this->hasMany(Aluno::class);
    }

    public function calcularCustoMensalPrefeitura(float $valorPorAluno = 85.00): float
    {
        return $this->alunos->count() * $valorPorAluno;
    }
}