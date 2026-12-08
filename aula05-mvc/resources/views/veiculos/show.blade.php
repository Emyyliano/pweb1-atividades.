@extends('layouts.app')

@section('titulo', 'Detalhes do Veículo — SUTE')

@section('conteudo')
    <h1>Detalhes do Veículo</h1>

    <p>{{ $veiculo->getResumo() }}</p>

    <ul>
        <li><strong>ID:</strong> {{ $veiculo->id }}</li>
        <li><strong>Tipo:</strong> {{ $veiculo->getTipo() }}</li>
        <li><strong>Placa:</strong> {{ $veiculo->placa }}</li>
        <li><strong>Capacidade:</strong> {{ $veiculo->capacidade }} lugares</li>
        <li><strong>Status:</strong> {{ $veiculo->ativo ? 'Em operação' : 'Em manutenção' }}</li>
    </ul>

    <p><a href="{{ route('veiculos.index') }}">← Voltar para a frota</a></p>
@endsection