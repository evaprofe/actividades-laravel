@extends('landing.layouts.landing')

@section('title', 'Contacto')

@section('content')
    <h1>Contacto</h1>

    <div class="contacto">
        <img src="{{ asset('img/mapa.svg') }}" alt="Mapa de la zona con la ubicación de la tienda Tokio marcada">

        <ul class="datos">
            <li><strong>Teléfono:</strong> <a href="tel:+34960000000">960 000 000</a></li>
            <li><strong>Email:</strong> <a href="mailto:info@tokio.test">info@tokio.test</a></li>
            <li><strong>Dirección:</strong> Calle de Ejemplo, 12 · 46000 València</li>
            <li><strong>Horario:</strong> de lunes a sábado, de 10:00 a 20:00</li>
        </ul>
    </div>
@endsection
