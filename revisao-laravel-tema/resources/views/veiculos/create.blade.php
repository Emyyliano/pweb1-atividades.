@extends('layouts.app')

@section('titulo', 'Cadastrar veículo')

@section('conteudo')
    <h1>Cadastrar veículo</h1>

    <form method="POST" action="{{ route('veiculos.store') }}">
        @csrf

        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo">
            <option value="">Selecione</option>
            <option value="onibus" @selected(old('tipo') === 'onibus')>Ônibus</option>
            <option value="van" @selected(old('tipo') === 'van')>Van</option>
        </select>
        @error('tipo') <p class="erro">{{ $message }}</p> @enderror

        <label for="placa">Placa</label>
        <input id="placa" name="placa" value="{{ old('placa') }}" placeholder="ABC-1234">
        @error('placa') <p class="erro">{{ $message }}</p> @enderror

        <label for="capacidade">Capacidade em lugares</label>
        <input id="capacidade" name="capacidade" inputmode="numeric" value="{{ old('capacidade') }}">
        @error('capacidade') <p class="erro">{{ $message }}</p> @enderror

        <button type="submit">Cadastrar</button>
    </form>
@endsection