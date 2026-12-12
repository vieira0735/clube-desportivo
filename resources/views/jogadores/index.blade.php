@extends('layouts.app')

@section('titulo', 'Jogadores')

@section('conteudo')
    <h1>Jogadores</h1>

    <p class="filtros">
        <a href="{{ route('jogadores.index') }}" @class(['ativo' => ! $posicao])>Todos</a>
        @foreach ($posicoes as $opcao)
            <a href="{{ route('jogadores.index', ['posicao' => $opcao]) }}" @class(['ativo' => $posicao === $opcao])>{{ $opcao }}</a>
        @endforeach
    </p>

    <div class="grelha">
        @forelse ($jogadores as $jogador)
            <x-cartao-jogador :jogador="$jogador">
                <p><a href="{{ route('equipas.show', $jogador->equipa) }}">{{ $jogador->equipa->nome }}</a></p>
            </x-cartao-jogador>
        @empty
            <p>Não há jogadores nesta posição.</p>
        @endforelse
    </div>
@endsection
