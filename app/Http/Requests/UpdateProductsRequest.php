<?php

namespace App\Http\Requests;

//use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductsRequest extends FormRequest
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
        $id = $this->route('product');

        return [
            'name'        => 'sometimes|required|string|max:150',
            'description' => 'sometimes|nullable|string|max:1000',
            'price'       => 'sometimes|required|numeric|min:0.01|max:999999.99',
            'stock'       => 'sometimes|required|integer|min:0',
            'sku'         => 'sometimes|nullable|string|max:60|unique:products,sku,' . $id,
            'is_active'   => 'sometimes|boolean',
            'category_id' => 'sometimes|required|integer|exists:categories,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'El nombre es obligatorio.',
            'price.min'          => 'El precio debe ser mayor a 0.',
            'stock.min'          => 'El stock no puede ser negativo.',
            'sku.unique'         => 'Ya existe otro producto con ese SKU.',
            'category_id.exists' => 'La categoría seleccionada no existe.',
        ];
    }
}
