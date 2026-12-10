@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>Página não encontrada</h1>
    <p>Verifique o endereço ou <a href="{{ route('inicio') }}">volte ao início</a>.</p>
@endsection