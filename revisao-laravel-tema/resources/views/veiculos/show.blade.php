@extends('layouts.app')

@section('titulo', $veiculo->getPlaca())

@section('conteudo')
    <h1>{{ $veiculo->getPlaca() }}</h1>
    <p>{{ $veiculo->tipo() }} · {{ $veiculo->getCapacidade() }} lugares</p>

    <h2>Custo estimado por viagem</h2>
    <ul>
        @foreach ([1, 2, 5] as $quilometros)
            <li>
                {{ $quilometros }} km:
                R$ {{ number_format($veiculo->calcularCusto($quilometros), 2, ',', '.') }}
            </li>
        @endforeach
    </ul>
@endsection