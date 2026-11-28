<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * GET /product → listado de todos los productos.
     */
    public function index()
    {
        $products = Product::orderBy('name')->get();

        return view('products.index', compact('products'));
    }

    /**
     * GET /product/create → formulario vacío.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * POST /product → guarda el producto nuevo.
     * (En la actividad 7 añadiremos la validación.)
     */
    public function store(Request $request)
    {
        Product::create($request->only(['name', 'description', 'price', 'stock']));

        return redirect()->route('product.index');
    }

    /**
     * GET /product/{product} → detalle de un producto.
     * Laravel busca el producto por su id automáticamente (route model binding).
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * GET /product/{product}/edit → formulario relleno con los datos actuales.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * PUT /product/{product} → guarda los cambios.
     */
    public function update(Request $request, Product $product)
    {
        $product->update($request->only(['name', 'description', 'price', 'stock']));

        return redirect()->route('product.show', $product);
    }

    /**
     * DELETE /product/{product} → borra el producto.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('product.index');
    }
}
