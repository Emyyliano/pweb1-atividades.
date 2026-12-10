<?php

declare(strict_types=1);

namespace App\Domain\Transporte;

class Onibus extends Veiculo
{
    public function tipo(): string
    {
        return 'Ônibus';
    }

    public function calcularCusto(int $quilometros): float
    {
        return $quilometros * 5.50;
    }

    protected function capacidadeMaxima(): int
    {
        return 60;
    }
}