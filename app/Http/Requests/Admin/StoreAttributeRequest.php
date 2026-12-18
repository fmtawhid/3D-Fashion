<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAttributeRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('attributes', 'slug')->ignore($this->route('attribute'))],
            'type' => ['required', Rule::in(['select', 'color', 'button'])],
            'is_filterable' => ['sometimes', 'boolean'],
            'values' => ['nullable', 'array'],
            'values.*.id' => ['nullable', 'integer', 'exists:attribute_values,id'],
            'values.*.value' => ['required', 'string', 'max:255', 'distinct'],
            'values.*.swatch_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'values.*.images' => ['nullable', 'array', 'max:12'],
            'values.*.images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'values.*.delete_images' => ['nullable', 'array'],
            'values.*.delete_images.*' => ['integer', 'distinct'],
            'delete_values' => ['nullable', 'array'],
            'delete_values.*' => ['integer', 'distinct', 'exists:attribute_values,id'],
        ];
    }
}
