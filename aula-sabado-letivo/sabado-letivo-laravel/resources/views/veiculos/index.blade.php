@extends('layouts.app')

@section('titulo', 'Veículos')

@section('conteudo')
    <h1>Veículos da frota</h1>

    <ul>
        @forelse ($veiculos as $indice => $veiculo)
            <li>
                <a href="{{ route('veiculos.show', $indice) }}">{{ $veiculo->getPlaca() }}</a>
                · {{ $veiculo->tipo() }}
                · 2 km custam R$ {{ number_format($veiculo->calcularCusto(2), 2, ',', '.') }}
            </li>
        @empty
            <li>Nenhum veículo cadastrado.</li>
        @endforelse
    </ul>
@endsection