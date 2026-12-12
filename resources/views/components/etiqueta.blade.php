@props(['destaque' => false])

<span {{ $attributes->class(['etiqueta', 'destaque' => $destaque]) }}>{{ $slot }}</span>
