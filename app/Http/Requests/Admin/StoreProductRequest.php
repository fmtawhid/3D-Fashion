<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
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
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($this->route('product'))],
            'sku' => ['required', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($this->route('product'))],
            'brand' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:50000'],
            'regular_price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000000'],
            'status' => ['required', Rule::in(['draft', 'active', 'archived'])],
            'is_featured' => ['sometimes', 'boolean'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'attribute_values' => ['nullable', 'array'],
            'attribute_values.*' => ['integer', 'distinct', 'exists:attribute_values,id'],
            'attribute_images' => ['nullable', 'array'],
            'attribute_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_attribute_images' => ['nullable', 'array'],
            'remove_attribute_images.*' => ['integer', 'distinct', 'exists:attribute_values,id'],
            'images' => ['nullable', 'array', 'max:20'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_order' => ['nullable', 'array'],
            'image_order.*' => ['integer'],
            'new_image_order' => ['nullable', 'array'],
            'new_image_order.*' => ['integer', 'distinct'],
            'gallery_order' => ['nullable', 'array'],
            'gallery_order.*' => ['required', 'string', 'distinct', 'regex:/^(new-\d+|\d+)$/'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer', 'distinct'],
            'primary_image' => ['nullable', 'regex:/^(new-\d+|\d+)$/'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator): void {
                $salePrice = $this->input('sale_price');
                $regularPrice = $this->input('regular_price');

                if ($salePrice !== null && $regularPrice !== null && (float) $salePrice > (float) $regularPrice) {
                    $validator->errors()->add('sale_price', 'Sale price cannot be greater than the regular price.');
                }
            },
        ];
    }
}
