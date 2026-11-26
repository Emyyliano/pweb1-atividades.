@extends('layouts.app')

@section('titulo', 'Cardápio da Feira')

@section('conteudo')
    <h1>Cardápio da Feira Digital</h1>
    <p>Total de pratos disponíveis: <strong>{{ count($pratos) }}</strong></p>

    <ul>
        @forelse ($pratos as $prato)
            <li>
                {{ $prato['nome'] }} — R$ {{ number_format($prato['preco'], 2, ',', '.') }}
            </li>
        @empty
            <li>Cardápio do dia ainda não definido.</li>
        @endforelse
    </ul>
@endsection