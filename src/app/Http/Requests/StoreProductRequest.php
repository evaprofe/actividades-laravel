<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * ¿Puede este usuario hacer la petición? De momento, sí (la autorización llegará con el login).
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación. Si alguna falla, Laravel vuelve al formulario
     * con los errores y los datos introducidos (para old()).
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Mensajes en castellano (los de Laravel vienen en inglés).
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'name.max' => 'El nombre no puede tener más de 255 caracteres.',
            'description.min' => 'La descripción debe tener al menos 10 caracteres.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'price.min' => 'El precio debe ser de al menos 0,01 €.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',
        ];
    }

    /**
     * Nombres de los campos que aparecen en los mensajes (:attribute).
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'description' => 'descripción',
            'price' => 'precio',
            'stock' => 'stock',
        ];
    }
}
