@extends('layouts.app')

@section('titulo', 'Detalhes do Veículo')

@section('conteudo')
    <h1>Detalhes do Veículo #{{ $veiculo->id }}</h1>

    <ul>
        <li><strong>Tipo:</strong> {{ $veiculo->getTipo() }}</li>
        <li><strong>Placa:</strong> {{ $veiculo->placa }}</li>
        <li><strong>Capacidade:</strong> {{ $veiculo->capacidade }} lugares</li>
        <li><strong>Status:</strong> {{ $veiculo->ativo ? 'Em operação' : 'Em manutenção' }}</li>
        <li><strong>Resumo:</strong> {{ $veiculo->getResumo() }}</li>
    </ul>

    <p><a href="{{ route('veiculos.index') }}">← Voltar para a frota</a></p>
@endsection