@extends('layouts.app')

@section('titulo', $produto['nome'])

@section('conteudo')
    <h1>{{ $produto['nome'] }}</h1>
    <p><strong>Preço:</strong> R$ {{ number_format($produto['preco'], 2, ',', '.') }}</p>
    <p><strong>Categoria:</strong> {{ $produto['categoria'] }}</p>
    <p>
        <strong>Estoque:</strong>
        @if ($produto['estoque'] === 0)
            Esgotado
        @else
            {{ $produto['estoque'] }} unidades
        @endif
    </p>
    <p><a href="{{ route('produtos.index') }}">Voltar para os produtos</a></p>
@endsection