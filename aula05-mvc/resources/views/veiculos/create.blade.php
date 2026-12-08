@extends('layouts.app')

@section('titulo', 'Cadastrar Veículo')

@section('conteudo')
    <h1>Cadastrar Novo Veículo</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('veiculos.store') }}" method="POST">
        @csrf

        <div>
            <label for="tipo">Tipo:</label>
            <select name="tipo" id="tipo" required>
                <option value="onibus" @selected(old('tipo') === 'onibus')>Ônibus</option>
                <option value="van" @selected(old('tipo') === 'van')>Van</option>
            </select>
        </div>

        <div>
            <label for="placa">Placa:</label>
            <input type="text" name="placa" id="placa" value="{{ old('placa') }}" required>
        </div>

        <div>
            <label for="capacidade">Capacidade (lugares):</label>
            <input type="number" name="capacidade" id="capacidade" value="{{ old('capacidade') }}" min="1" max="80" required>
        </div>

        <div>
            <label>
                <input type="checkbox" name="ativo" value="1" @checked(old('ativo', true))>
                Em operação
            </label>
        </div>

        <button type="submit">Salvar veículo</button>
    </form>

    <p><a href="{{ route('veiculos.index') }}">← Voltar para a frota</a></p>
@endsection