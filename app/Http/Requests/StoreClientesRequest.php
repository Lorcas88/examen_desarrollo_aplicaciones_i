<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientesRequest extends FormRequest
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
            'rut' => ['required', 'string', 'max:12', 'unique:clientes,rut', new \App\Rules\RutVerifier()],
            'rubro' => ['required', 'string', 'max:100'],
            'razon_social' => ['required', 'string'],
            'telefono' => ['required', 'string', 'max:9'],
            'direccion' => ['required', 'string'],
            'nombre_contacto' => ['required', 'string'],
            'email_contacto' => ['required', 'email'],
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        if ($this->expectsJson()) {
            $response = response()->json([
                'message' => 'La información entregada es inválida.',
                'errors' => $validator->errors()
            ], 422);

            throw new \Illuminate\Http\Exceptions\HttpResponseException($response);
        }

    }
}
