@extends('layouts.app')

@section('titulo', 'Equipas')

@section('conteudo')
    <h1>Equipas</h1>

    <div class="grelha">
        @foreach ($equipas as $equipa)
            <article class="cartao">
                <h2><a href="{{ route('equipas.show', $equipa) }}">{{ $equipa->nome }}</a></h2>
                <x-etiqueta>{{ $equipa->escalao }}</x-etiqueta>
                <p>{{ $equipa->jogadores_count }} jogadores</p>
            </article>
        @endforeach
    </div>
@endsection
