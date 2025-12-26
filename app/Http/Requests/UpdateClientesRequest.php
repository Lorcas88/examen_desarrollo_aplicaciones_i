<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientesRequest extends FormRequest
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
        $clienteId = $this->route('cliente') ? $this->route('cliente')->id : null;

        return [
            'rut' => ['sometimes','required', 'string', 'max:12', "unique:clientes,rut,{$clienteId}", new \App\Rules\RutVerifier()],
            'rubro' => ['sometimes','required', 'string', 'max:100'],
            'razon_social' => ['sometimes', 'required', 'string', 'max:191'],
            'telefono' => ['sometimes','required', 'string', 'min:9', 'max:9'],
            'direccion' => ['sometimes','required', 'string'],
            'nombre_contacto' => ['sometimes','required', 'string', 'max:100'],
            'email_contacto' => ['sometimes','required', 'email', 'max:191'],
        ];
    }
}
