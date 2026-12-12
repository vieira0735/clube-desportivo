@props(['jogador'])

<article class="cartao" data-posicao="{{ $jogador->posicao }}">
    <div class="texto">
        <h2><a href="{{ route('jogadores.show', $jogador) }}">{{ $jogador->nome }}</a></h2>
        <x-etiqueta>{{ $jogador->posicao }}</x-etiqueta>
        {{ $slot }}
    </div>
    <div class="lateral">
        <span class="numero" aria-hidden="true">{{ $jogador->numero }}</span>
        <img class="foto" src="{{ $jogador->foto_url }}" alt="Foto de {{ $jogador->nome }}">
    </div>
</article>