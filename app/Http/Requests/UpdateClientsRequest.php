<?php

namespace App\Http\Requests;

//use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateClientsRequest extends FormRequest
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
        $id = $this->route('client');

        return [
            'first_name'  => 'sometimes|required|string|max:100',
            'last_name'   => 'sometimes|required|string|max:100',
            'email'       => 'sometimes|required|email|max:150|unique:clients,email,' . $id,
            'phone'       => 'sometimes|required|string|max:20|unique:clients,phone,' . $id,
            'address'     => 'sometimes|nullable|string|max:255',
            'city'        => 'sometimes|nullable|string|max:100',
            'document_id' => 'sometimes|required|string|max:20|unique:clients,document_id,' . $id,
            'is_active'   => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required'  => 'El nombre es obligatorio.',
            'last_name.required'   => 'El apellido es obligatorio.',
            'email.unique'         => 'Ya existe otro cliente con ese correo.',
            'phone.unique'         => 'Ya existe otro cliente con ese teléfono.',
            'document_id.unique'   => 'Ya existe otro cliente con ese documento.',
        ];
    }
}
