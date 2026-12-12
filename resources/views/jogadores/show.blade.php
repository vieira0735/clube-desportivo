@extends('layouts.app')

@section('titulo', $jogador->nome)

@section('conteudo')
    <header class="ficha">
        <span class="numero-grande">{{ $jogador->numero }}</span>
            <div>
                <h1>{{ $jogador->nome }}</h1>
                <x-etiqueta>{{ $jogador->posicao }}</x-etiqueta>
            </div>
        <img class="foto-ficha" src="{{ $jogador->foto_url }}" alt="Foto de {{ $jogador->nome }}">
    </header>

    <dl>
    <dt>Equipa</dt>
    <dd><a href="{{ route('equipas.show', $jogador->equipa) }}">{{ $jogador->equipa->nome }}</a></dd>
    <dt>Nascimento</dt>
    <dd>{{ $jogador->data_nascimento->format('d/m/Y') }}</dd>
    <dt>Altura</dt>
    <dd>{{ $jogador->altura_cm ? $jogador->altura_cm.' cm' : 'Não indicada' }}</dd>
    <dt>Nacionalidade</dt>
    <dd>{{ $jogador->nacionalidade }}</dd>
    <dt>Pé preferido</dt>
    <dd>{{ $jogador->pe_preferido ?? 'Sem dados' }}</dd>
    <dt>Jogos</dt>
    <dd>{{ $jogador->jogos ?? 'Sem dados' }}</dd>

    @if ($jogador->posicao === 'Guarda-redes')
        <dt>Golos sofridos</dt>
        <dd>{{ $jogador->golos_sofridos ?? 'Sem dados' }}</dd>
    @else
        <dt>Golos marcados</dt>
        <dd>{{ $jogador->golos ?? 'Sem dados' }}</dd>
        <dt>Assistências</dt>
        <dd>{{ $jogador->assistencias ?? 'Sem dados' }}</dd>
    @endif
</dl>

    <p>{{ $jogador->biografia }}</p>
@endsection
