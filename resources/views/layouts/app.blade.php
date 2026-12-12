<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Clube Desportivo</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @include('partials.menu')
    <main>
        @yield('conteudo')
    </main>
    @include('partials.rodape')
</body>
</html>
