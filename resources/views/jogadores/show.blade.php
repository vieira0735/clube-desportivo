@extends('layouts.app')

@section('titulo', $jogador->nome)

@section('conteudo')
    <h1>{{ $jogador->nome }}</h1>
    <x-etiqueta>{{ $jogador->posicao }}</x-etiqueta>
    <x-etiqueta destaque>N.º {{ $jogador->numero }}</x-etiqueta>

    <dl>
        <dt>Equipa</dt>
        <dd><a href="{{ route('equipas.show', $jogador->equipa) }}">{{ $jogador->equipa->nome }}</a></dd>
        <dt>Data de nascimento</dt>
        <dd>{{ $jogador->data_nascimento->format('d/m/Y') }}</dd>
        <dt>Altura</dt>
        <dd>{{ $jogador->altura_cm ? $jogador->altura_cm.' cm' : 'Não indicada' }}</dd>
    </dl>

    <p>{{ $jogador->biografia }}</p>
@endsection
