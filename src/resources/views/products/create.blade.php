@extends('landing.layouts.landing')

@section('title', 'Nuevo producto')

@section('content')
    <h1>Nuevo producto</h1>

    <form class="formulario" action="{{ route('product.store') }}" method="POST" novalidate>
        @csrf
        @include('products._errors')
        @include('products._form')

        <button type="submit" class="boton">Guardar</button>
        <a href="{{ route('product.index') }}">Cancelar</a>
    </form>
@endsection
