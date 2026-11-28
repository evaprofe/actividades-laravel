<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Formato JSON de un producto en la API (los nombres de los campos, en castellano).
 */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->name,
            'descripcion' => $this->description,
            'precio' => number_format($this->price, 2, ',', '.') . ' €',
            'stock' => $this->stock,
            'creado' => $this->created_at?->format('Y-m-d H:i'),
        ];
    }
}
