<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
            'nombres_completos' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:usuarios,email',
            'tipo_identificacion' => 'required|string|in:cedula,pasaporte,extranjeria',
            'identificacion' => 'required|string|max:50|unique:usuarios,identificacion',
            'telefono' => 'nullable|string|max:20',
            'contraseña' => 'required|string|min:8|confirmed',
            // Removido 'rol' - ya no puede elegirlo
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'nombres_completos.required' => 'El nombre completo es obligatorio',
            'email.required' => 'El email es obligatorio',
            'email.email' => 'El email debe tener un formato válido',
            'email.unique' => 'Este email ya está registrado',
            'tipo_identificacion.required' => 'El tipo de identificación es obligatorio',
            'tipo_identificacion.in' => 'El tipo de identificación debe ser: cedula, pasaporte o extranjeria',
            'identificacion.required' => 'La identificación es obligatoria',
            'identificacion.unique' => 'Esta identificación ya está registrada',
            'contraseña.required' => 'La contraseña es obligatoria',
            'contraseña.min' => 'La contraseña debe tener al menos 8 caracteres',
            'contraseña.confirmed' => 'La confirmación de contraseña no coincide',
        ];
    }
}
