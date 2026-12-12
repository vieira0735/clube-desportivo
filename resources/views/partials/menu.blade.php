<nav>
    <strong>Clube Desportivo</strong>
    <a href="{{ route('jogadores.index') }}" @class(['ativo' => request()->routeIs('jogadores.*')])>Jogadores</a>
    <a href="{{ route('equipas.index') }}" @class(['ativo' => request()->routeIs('equipas.*')])>Equipas</a>
</nav>
