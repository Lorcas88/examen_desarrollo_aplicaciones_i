<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductosRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sku' => ['sometimes', 'required', 'string', 'max:191'],
            'nombre' => ['sometimes', 'required', 'string', 'max:191'],
            'descripcion_corta' => ['nullable', 'string'],
            'descripcion_larga' => ['nullable', 'string'],
            'imagen_producto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'precio_venta' => ['sometimes', 'required', 'integer', 'min:0'],
            'precio_neto' => ['nullable', 'integer', 'min:0'],
            'stock_actual' => ['sometimes', 'required', 'integer', 'min:0'],
            'stock_minimo' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
