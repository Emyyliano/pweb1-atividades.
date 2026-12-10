<?php

declare(strict_types=1);

namespace App\Domain\Transporte;

use InvalidArgumentException;

abstract class Veiculo
{
    public function __construct(
        private string $placa,
        private int $capacidade,
    ) {
        $limite = $this->capacidadeMaxima();

        if ($capacidade < 1 || $capacidade > $limite) {
            throw new InvalidArgumentException(
                "A capacidade deve ficar entre 1 e {$limite} lugares."
            );
        }
    }

    public function getPlaca(): string
    {
        return $this->placa;
    }

    public function getCapacidade(): int
    {
        return $this->capacidade;
    }

    abstract public function tipo(): string;

    abstract public function calcularCusto(int $quilometros): float;

    abstract protected function capacidadeMaxima(): int;

    public function paraArray(): array
    {
        return [
            'placa' => $this->getPlaca(),
            'tipo' => $this->tipo(),
            'capacidade' => $this->getCapacidade(),
        ];
    }
}