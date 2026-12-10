<?php

namespace App\Http\Controllers;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('inicio', [
            'titulo' => 'Feira Digital do Sertão',
            'subtitulo' => 'Produtos direto do produtor.',
        ]);
    }

    public function sobre()
    {
        return view('sobre');
    }

    // O parâmetro da URL chega ao método e é repassado à view
    public function saudacao(string $nome = 'visitante')
    {
        return view('saudacao', ['nome' => $nome]);
    }

    public function soma(int $a, int $b)
    {
        return "$a + $b = " . ($a + $b);
    }
}
