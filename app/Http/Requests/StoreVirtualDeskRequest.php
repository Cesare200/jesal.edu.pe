<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVirtualDeskRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:32'],
            'subject' => ['required', 'string', 'max:191'],
            'description' => ['required', 'string', 'max:5000'],
            'document' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120'],
            'privacy' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'full_name' => 'nombre completo',
            'email' => 'correo electrónico',
            'phone' => 'teléfono',
            'subject' => 'asunto',
            'description' => 'descripción',
            'document' => 'documento PDF',
            'privacy' => 'aceptación del tratamiento de datos',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'document.mimes' => 'El documento debe ser un archivo PDF.',
            'document.extensions' => 'El documento debe tener la extensión .pdf.',
            'document.max' => 'El documento no puede superar los 5 MB.',
            'privacy.accepted' => 'Debes aceptar el tratamiento de tus datos personales.',
        ];
    }
}
