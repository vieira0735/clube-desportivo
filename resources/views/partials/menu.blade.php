<nav>
    <a href="{{ route('inicio') }}" class="marca">
        <img src="{{ asset('img/logo.png') }}" alt="" height="40">
        <strong>FC Barcelona</strong>
    </a>
    <a href="{{ route('jogadores.index') }}" @class(['ativo' => request()->routeIs('jogadores.*')])>Jogadores</a>
    <a href="{{ route('equipas.index') }}" @class(['ativo' => request()->routeIs('equipas.*')])>Equipas</a>
</nav>