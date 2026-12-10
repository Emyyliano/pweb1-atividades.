@extends('layouts.app')

@section('titulo', 'Simulação')

@section('conteudo')
    <h1>Simulação de custo</h1>

    <p>
        {{ $veiculo->getPlaca() }} · {{ $quantidade }} km
        · R$ {{ number_format($total, 2, ',', '.') }}
    </p>
@endsection