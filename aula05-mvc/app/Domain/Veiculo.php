<?php

namespace App\Domain;

abstract class Veiculo
{
    public function __construct(
        public int $id,
        public string $placa,
        public int $capacidade,
        public bool $ativo = true
    ) {}

    abstract public function getTipo(): string;

    public function getResumo(): string
    {
        $status = $this->ativo ? 'Em operação' : 'Em manutenção';
        return "{$this->getTipo()} — Placa {$this->placa} ({$this->capacidade} lugares) — {$status}";
    }
}