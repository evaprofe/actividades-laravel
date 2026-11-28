@extends('landing.layouts.landing')

@section('title', 'Editar producto')

@section('content')
    <h1>Editar: {{ $product->name }}</h1>

    <form class="formulario" action="{{ route('product.update', $product) }}" method="POST" novalidate>
        @csrf
        @method('PUT')
        @include('products._errors')
        @include('products._form')

        <button type="submit" class="boton">Guardar cambios</button>
        <a href="{{ route('product.show', $product) }}">Cancelar</a>
    </form>
@endsection
