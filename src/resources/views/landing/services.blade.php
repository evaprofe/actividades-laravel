@extends('landing.layouts.landing')

@section('title', 'Productos')

@section('content')
    <h1>Nuestros productos</h1>
    <p>Una selección de cada categoría de la tienda.</p>

    <div class="rejilla">
        <x-card
            imagen="img/ropa.svg"
            alt="Yukata azul con cinturón obi rojo"
            titulo="Yukata de algodón"
            :precio="49.90"
            categoria="Ropa"
            enlace="https://es.wikipedia.org/wiki/Yukata">
            Kimono ligero de verano, de algodón, con cinturón obi a juego.
        </x-card>

        <x-card
            imagen="img/comida.svg"
            alt="Cuenco de ramen con huevo, alga nori y palillos"
            titulo="Kit de ramen tonkotsu"
            :precio="12.50"
            categoria="Comida"
            enlace="https://es.wikipedia.org/wiki/Ramen">
            Fideos, caldo concentrado y condimentos para preparar dos raciones en casa.
        </x-card>

        <x-card
            imagen="img/zapatillas.svg"
            alt="Zapatilla blanca de estilo retro con franjas rojas"
            titulo="Zapatillas retro"
            :precio="89.00"
            categoria="Zapatillas"
            enlace="https://es.wikipedia.org/wiki/Calzado_deportivo">
            Zapatillas de estilo japonés de los años 60, de piel y suela fina.
        </x-card>

        <x-card
            imagen="img/otros.svg"
            alt="Farolillo japonés de papel rojo"
            titulo="Farolillo de papel"
            :precio="18.00"
            categoria="Otros"
            enlace="https://es.wikipedia.org/wiki/Chōchin">
            Farolillo chōchin de papel y bambú para decorar cualquier rincón.
        </x-card>
    </div>
@endsection
