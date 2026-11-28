@extends('landing.layouts.landing')

@section('title', $product->name)

@section('content')
    <h1>{{ $product->name }}</h1>

    <dl class="detalle">
        <dt>Descripción</dt>
        <dd>{{ $product->description ?: 'Sin descripción' }}</dd>

        <dt>Precio</dt>
        <dd>{{ number_format($product->price, 2, ',', '.') }} €</dd>

        <dt>Stock</dt>
        <dd>{{ $product->stock }} unidades</dd>

        <dt>Creado</dt>
        <dd>{{ $product->created_at->format('d/m/Y H:i') }}</dd>
    </dl>

    <p class="acciones">
        @if (auth()->user()?->isAdmin())
            <a class="boton" href="{{ route('product.edit', $product) }}">Editar</a>
        @endif
        <a href="{{ route('product.index') }}">Volver al listado</a>
    </p>
@endsection
