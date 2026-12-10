<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Transporte Escolar</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    <header>
        @include('partials.menu')
        
    </header>

    <main>
        @if (session('sucesso'))
            <p class="sucesso" role="status">{{ session('sucesso') }}</p>
        @endif
        @yield('conteudo')
    </main>

    <footer>Emyliano Carvalho Costa · Programação Web I</footer>
</body>
</html>