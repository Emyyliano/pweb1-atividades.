<?php

namespace App\Domain;

class Van extends Veiculo
{
    public function getTipo(): string
    {
        return 'Van Escolar';
    }
}