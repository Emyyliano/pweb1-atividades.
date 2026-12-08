@extends('layouts.app')

@section('titulo', 'Frota de Veículos — SUTE')

@section('conteudo')
    <h1>Frota de Veículos</h1>

    <p><a href="{{ route('veiculos.create') }}">+ Novo veículo</a></p>

    @if (session('sucesso'))
        <p><strong>{{ session('sucesso') }}</strong></p>
    @endif

    <ul>
        @forelse ($veiculos as $id => $veiculo)
            <li>
                {{ $veiculo->getResumo() }}
                — <a href="{{ route('veiculos.show', $veiculo->id ?? $id) }}">Ver detalhes</a>
            </li>
        @empty
            <li>Nenhum veículo cadastrado na frota.</li>
        @endforelse
    </ul>
@endsection