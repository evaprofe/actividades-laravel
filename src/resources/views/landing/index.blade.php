@extends('landing.layouts.landing')

@section('title', 'Inicio')

@section('content')
    <section class="portada">
        <h1>Tokio</h1>
        <p class="lema">Productos japoneses: ropa, comida, zapatillas y mucho más.</p>
        <img src="{{ asset('img/portada.svg') }}" alt="Silueta de Tokio con un torii y el sol rojo al atardecer">
        <p><a class="boton" href="{{ route('services') }}">Ver productos</a></p>
    </section>
@endsection
