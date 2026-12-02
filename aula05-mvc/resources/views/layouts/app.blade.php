<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo', 'SUTE — Transporte Escolar')</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    <header>
        <h1>SUTE — Sistema Único de Transportes Escolares</h1>
        @include('partials.menu')
    </header>

    <main>
        @yield('conteudo')
    </main>

    <footer>
        <p>SUTE — Prefeitura Municipal de Boa Viagem/CE</p>
    </footer>
</body>
</html>