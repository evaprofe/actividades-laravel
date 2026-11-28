{{-- Componente anónimo: se usa como <x-card ...>descripción</x-card> --}}
@props([
    'imagen',
    'alt',
    'titulo',
    'precio',
    'categoria',
    'enlace',
])

<article {{ $attributes->merge(['class' => 'card']) }}>
    <img src="{{ asset($imagen) }}" alt="{{ $alt }}">
    <div class="card__cuerpo">
        <span class="card__categoria">{{ $categoria }}</span>
        <h2>{{ $titulo }}</h2>
        <p class="card__precio">{{ number_format($precio, 2, ',', '.') }} €</p>
        <p>{{ $slot }}</p>
        <a class="boton" href="{{ $enlace }}" target="_blank" rel="noopener">Saber más</a>
    </div>
</article>
