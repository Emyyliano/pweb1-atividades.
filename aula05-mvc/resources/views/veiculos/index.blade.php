@extends('layouts.app')

@section('titulo', 'Frota de Veículos — SUTE')

@section('conteudo')
    <h2>Frota de Veículos</h2>

    <ul>
        @forelse ($veiculos as $veiculo)
            <li>
                {{ $veiculo->getResumo() }}
                — <a href="{{ route('veiculos.show', $veiculo->id) }}">Ver detalhes</a>
            </li>
        @empty
            <li>Nenhum veículo cadastrado na frota.</li>
        @endforelse
    </ul>
@endsection