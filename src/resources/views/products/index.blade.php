@extends('landing.layouts.landing')

@section('title', 'Gestión de productos')

@section('content')
    <h1>Gestión de productos</h1>

    <p><a class="boton" href="{{ route('product.create') }}">Nuevo producto</a></p>

    @if ($products->isEmpty())
        <p>Todavía no hay productos.</p>
    @else
        <table class="tabla">
            <caption>Total: {{ $products->count() }} productos</caption>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ number_format($product->price, 2, ',', '.') }} €</td>
                        <td>{{ $product->stock }}</td>
                        <td class="acciones">
                            <a href="{{ route('product.show', $product) }}">Ver</a>
                            <a href="{{ route('product.edit', $product) }}">Editar</a>
                            <form action="{{ route('product.destroy', $product) }}" method="POST"
                                  onsubmit="return confirm('¿Seguro que quieres borrar {{ $product->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="enlace-borrar">Borrar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
