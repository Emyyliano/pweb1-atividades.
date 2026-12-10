<?php

declare(strict_types=1);

namespace App\Domain\Transporte;

class Van extends Veiculo
{
    public function tipo(): string
    {
        return 'Van';
    }

    public function calcularCusto(int $quilometros): float
    {
        return $quilometros * 3.20;
    }

    protected function capacidadeMaxima(): int
    {
        return 20;
    }
}