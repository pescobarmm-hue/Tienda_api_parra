<?php

namespace App\Http\Requests;

//use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreClientsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => 'required|email|max:150|unique:clients,email',
            'phone'       => 'required|string|max:20|unique:clients,phone',
            'address'     => 'nullable|string|max:255',
            'city'        => 'nullable|string|max:100',
            'document_id' => 'required|string|max:20|unique:clients,document_id',
            'is_active'   => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required'  => 'El nombre es obligatorio.',
            'last_name.required'   => 'El apellido es obligatorio.',
            'email.required'       => 'El correo electrónico es obligatorio.',
            'email.email'          => 'El formato del correo no es válido.',
            'email.unique'         => 'Ya existe un cliente con ese correo.',
            'phone.required'       => 'El teléfono es obligatorio.',
            'phone.unique'         => 'Ya existe un cliente con ese teléfono.',
            'document_id.required' => 'El número de documento es obligatorio.',
            'document_id.unique'   => 'Ya existe un cliente con ese documento.',
        ];
    }
}



