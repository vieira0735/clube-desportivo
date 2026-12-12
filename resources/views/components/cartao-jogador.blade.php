@props(['jogador'])

<article class="cartao" data-posicao="{{ $jogador->posicao }}">
    <span class="numero" aria-hidden="true">{{ $jogador->numero }}</span>
    <h2><a href="{{ route('jogadores.show', $jogador) }}">{{ $jogador->nome }}</a></h2>
    <x-etiqueta>{{ $jogador->posicao }}</x-etiqueta>
    {{ $slot }}
</article>
