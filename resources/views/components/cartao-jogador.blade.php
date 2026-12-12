@props(['jogador'])

<article class="cartao">
    <h2><a href="{{ route('jogadores.show', $jogador) }}">{{ $jogador->nome }}</a></h2>
    <x-etiqueta>{{ $jogador->posicao }}</x-etiqueta>
    <x-etiqueta destaque>N.º {{ $jogador->numero }}</x-etiqueta>
    {{ $slot }}
</article>
