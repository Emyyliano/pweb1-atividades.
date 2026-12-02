<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aluno extends Model
{
    protected $fillable = [
        'nome',
        'matricula',
        'rota_id',
    ];

    public function rota()
    {
        return $this->belongsTo(Rota::class);
    }
}