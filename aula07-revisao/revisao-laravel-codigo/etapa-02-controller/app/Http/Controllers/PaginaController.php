<?php

namespace App\Http\Controllers;

class PaginaController extends Controller
{
    public function inicio()
    {
        return 'Feira Digital do Sertão';
    }

    public function sobre()
    {
        return 'A feira acontece aos sábados, na praça da matriz de Boa Viagem.';
    }

    // Parâmetro opcional: se a URL não trouxer o nome, vale 'visitante'
    public function saudacao(string $nome = 'visitante')
    {
        return "Olá, $nome! Bem-vindo à feira.";
    }

    // Dois parâmetros: chegam na mesma ordem da URL
    public function soma(int $a, int $b)
    {
        return "$a + $b = " . ($a + $b);
    }
}
