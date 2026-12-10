@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <h1>{{ $sistema }}</h1>
    <p>{{ $tema }}</p>
    <p>Consulte ônibus e vans, veja a capacidade de cada veículo e estime o custo de uma viagem.</p>
@endsection