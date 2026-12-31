<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StorePosOrderRequest extends FormRequest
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
            'warehouse_id' => ['required', 'integer', 'exists:warehouses,id'],
            'customer_user_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'user')],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', Rule::in(['cash', 'card'])],
            'discount_amount' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.options' => ['sometimes', 'array'],
            'items.*.options.*' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Validate that submitted product options belong to each selected product.
     *
     * @return array<int, \Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $items = $this->input('items', []);
                $products = Product::query()
                    ->with('attributeValues.attribute')
                    ->whereKey(collect($items)->pluck('product_id')->all())
                    ->get()
                    ->keyBy('id');

                foreach ($items as $index => $item) {
                    $product = $products->get($item['product_id']);
                    $optionGroups = $product->attributeValues
                        ->groupBy(fn ($value): string => $value->attribute->slug);
                    $submittedOptions = $item['options'] ?? [];

                    foreach ($optionGroups as $attributeSlug => $values) {
                        $attributeName = $values->first()->attribute->name;

                        if (! isset($submittedOptions[$attributeSlug]) || ! $values->contains('value', $submittedOptions[$attributeSlug])) {
                            $validator->errors()->add(
                                "items.{$index}.options",
                                "Choose a valid {$attributeName} option for {$product->name}.",
                            );
                        }
                    }

                    foreach (array_keys($submittedOptions) as $attributeSlug) {
                        if (! $optionGroups->has($attributeSlug)) {
                            $validator->errors()->add(
                                "items.{$index}.options",
                                "The selected option is not available for {$product->name}.",
                            );
                        }
                    }
                }
            },
        ];
    }
}
