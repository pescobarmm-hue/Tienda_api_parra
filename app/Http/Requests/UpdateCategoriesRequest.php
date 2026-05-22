<?php

namespace App\Http\Requests;

//use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UpdateCategoriesRequest extends FormRequest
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
        $id = $this->route('category');

        return [
            'name'        => 'sometimes|required|string|max:100|unique:categories,name,' . $id,
            'description' => 'sometimes|nullable|string|max:500',
            'slug'        => 'sometimes|nullable|string|max:120|unique:categories,slug,' . $id,
            'is_active'   => 'sometimes|boolean',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('name') && !$this->slug) {
            $this->merge(['slug' => Str::slug($this->name)]);
        }
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.unique'   => 'Ya existe otra categoría con ese nombre.',
            'slug.unique'   => 'Ya existe otra categoría con ese slug.',
        ];
    }
}
