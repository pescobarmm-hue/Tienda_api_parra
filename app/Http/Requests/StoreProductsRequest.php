<?php

namespace App\Http\Requests;

//use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
class StoreProductsRequest extends FormRequest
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
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'price'       => 'required|numeric|min:0.01|max:999999.99',
            'stock'       => 'required|integer|min:0',
            'sku'         => 'nullable|string|max:60|unique:products,sku',
            'is_active'   => 'nullable|boolean',
            'category_id' => 'required|integer|exists:categories,id',
        ];
    }

    protected function prepareForValidation(): void
    {
        if (!$this->sku && $this->name) {
            $this->merge([
                'sku' => strtoupper(Str::slug($this->name, '-')) . '-' . rand(1000, 9999),
            ]);
        }
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'El nombre del producto es obligatorio.',
            'price.required'       => 'El precio es obligatorio.',
            'price.numeric'        => 'El precio debe ser un número válido.',
            'price.min'            => 'El precio debe ser mayor a 0.',
            'stock.required'       => 'El stock es obligatorio.',
            'stock.min'            => 'El stock no puede ser negativo.',
            'sku.unique'           => 'Ya existe un producto con ese SKU.',
            'category_id.required' => 'La categoría es obligatoria.',
            'category_id.exists'   => 'La categoría seleccionada no existe.',
        ];
    }
}
