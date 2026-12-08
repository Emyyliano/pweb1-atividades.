<?php

namespace App\Domain;

class Onibus extends Veiculo
{
    public function getTipo(): string
    {
        return 'Ônibus Escolar';
    }
}