<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Database\QueryException;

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
     * POST /product → valida (StoreProductRequest) y guarda el producto nuevo.
     * Si la validación falla, Laravel vuelve al formulario y este método no se ejecuta.
     */
    public function store(StoreProductRequest $request)
    {
        Product::create($request->validated());

        return redirect()->route('product.index')
            ->with('success', 'Producto creado correctamente.');
    }

    /**
     * GET /product/{product} → detalle de un producto.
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
     * PUT /product/{product} → valida y guarda los cambios.
     */
    public function update(StoreProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return redirect()->route('product.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * DELETE /product/{product} → borra el producto.
     * Si la base de datos no deja borrarlo, se muestra un mensaje de error.
     */
    public function destroy(Product $product)
    {
        try {
            $product->delete();
        } catch (QueryException $e) {
            return redirect()->route('product.index')
                ->with('error', 'No se ha podido eliminar el producto.');
        }

        return redirect()->route('product.index')
            ->with('success', 'Producto eliminado correctamente.');
    }
}
