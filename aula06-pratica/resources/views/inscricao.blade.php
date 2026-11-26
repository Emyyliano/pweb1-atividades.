@extends('layouts.app')

@section('titulo', 'Inscrição de Produtores')

@section('conteudo')
    <h1>Inscrição de Produtores</h1>

    @if (session('sucesso'))
        <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('sucesso') }}
        </div>
    @endif

    <form method="POST" action="{{ route('inscricao.store') }}">
        @csrf

        <div style="margin-bottom: 12px;">
            <label>Nome:</label><br>
            <input type="text" name="nome" value="{{ old('nome') }}">
            @error('nome') <div style="color: #dc2626;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>E-mail:</label><br>
            <input type="text" name="email" value="{{ old('email') }}">
            @error('email') <div style="color: #dc2626;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Produto:</label><br>
            <input type="text" name="produto" value="{{ old('produto') }}">
            @error('produto') <div style="color: #dc2626;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Quantidade:</label><br>
            <input type="number" name="quantidade" value="{{ old('quantidade') }}">
            @error('quantidade') <div style="color: #dc2626;">{{ $message }}</div> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Telefone (11 dígitos, opcional):</label><br>
            <input type="text" name="telefone" value="{{ old('telefone') }}">
            @error('telefone') <div style="color: #dc2626;">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Enviar inscrição</button>
    </form>
@endsection