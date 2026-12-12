@extends('layouts.app')

@section('titulo', 'Plantel: '.$equipa->nome)

@section('conteudo')
    <h1>{{ $equipa->nome }}</h1>
    <p>{{ $equipa->escalao }} · Treinador: {{ $equipa->treinador }}</p>

    <div class="grelha">
        @forelse ($jogadores as $jogador)
            <x-cartao-jogador :jogador="$jogador" />
        @empty
            <p>Esta equipa ainda não tem jogadores.</p>
        @endforelse
    </div>
@endsection
