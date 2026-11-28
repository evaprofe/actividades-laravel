<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;

/**
 * Actividad 8: API REST de productos.
 * (No confundir con App\Http\Controllers\ProductController, que es el CRUD web.)
 */
class ProductController extends Controller
{
    /**
     * GET /api/products → 200 con la lista de productos.
     */
    public function index()
    {
        return ProductResource::collection(Product::orderBy('name')->get());
    }

    /**
     * POST /api/products → 201 con el producto creado (422 si no valida).
     */
    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated());

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/products/{product} → 200 con el producto (404 si no existe).
     */
    public function show(Product $product)
    {
        return new ProductResource($product);
    }

    /**
     * PUT /api/products/{product} → 200 con el producto modificado (422 si no valida).
     */
    public function update(ProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return new ProductResource($product);
    }

    /**
     * DELETE /api/products/{product} → 204 sin contenido.
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->noContent();
    }
}
