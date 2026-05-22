<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOrdersRequest extends FormRequest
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
            'client_id'  => 'sometimes|required|integer|exists:clients,id',
            'product_id' => 'sometimes|required|integer|exists:products,id',
            'quantity'   => 'sometimes|required|integer|min:1',
            'unit_price' => 'sometimes|required|numeric|min:0.01',
            'total'      => 'sometimes|required|numeric|min:0.01',
            'status'     => 'sometimes|string|in:pending,processing,completed,cancelled',
            'notes'      => 'sometimes|nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.exists'  => 'El cliente seleccionado no existe.',
            'product_id.exists' => 'El producto seleccionado no existe.',
            'quantity.min'      => 'La cantidad debe ser al menos 1.',
            'unit_price.min'    => 'El precio unitario debe ser mayor a 0.',
            'total.min'         => 'El total debe ser mayor a 0.',
            'status.in'         => 'Estado inválido. Use: pending, processing, completed o cancelled.',
        ];
    }
}
