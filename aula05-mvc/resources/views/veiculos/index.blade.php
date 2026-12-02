@extends('layouts.app')

@section('titulo', 'Frota de Veículos — SUTE')

@section('conteudo')
    <h2>Frota de Veículos</h2>

    <p><strong>Aviso seguro (com escapamento):</strong> {{ $aviso }}</p>

    <ul>
        @forelse ($veiculos as $veiculo)
            <li>
                <strong>{{ $veiculo['tipo'] }}</strong> — Placa: {{ $veiculo['placa'] }}
                ({{ $veiculo['capacidade'] }} lugares) —
                @if ($veiculo['ativo'])
                    Em operação
                @else
                    Em manutenção
                @endif
            </li>
        @empty
            <li>Nenhum veículo cadastrado na frota.</li>
        @endforelse
    </ul>
@endsection