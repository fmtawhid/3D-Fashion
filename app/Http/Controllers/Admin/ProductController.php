<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\PurchaseItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with(['category', 'images' => fn ($query) => $query->where('is_primary', true)])
            ->latest()
            ->paginate(12);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.create', $this->formData(new Product));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $attributeValueIds = $data['attribute_values'] ?? [];
        unset($data['attribute_values'], $data['attribute_value_images'], $data['images'], $data['image_order'], $data['new_image_order'], $data['gallery_order'], $data['delete_images'], $data['primary_image']);
        $data['is_featured'] = $request->boolean('is_featured');

        $product = DB::transaction(function () use ($request, $data, $attributeValueIds): Product {
            $product = Product::query()->create($data);
            $product->attributeValues()->sync($attributeValueIds);
            $this->storeAttributeValueImages($request->file('attribute_value_images', []), $attributeValueIds);
            $storedImages = $this->storeImages($product, $request->file('images', []), $request->input('new_image_order', []));
            $this->applyGalleryOrder($product, $storedImages, $request->input('gallery_order', []));
            $this->setPrimaryImage($product, $request->input('primary_image'), $storedImages);

            return $product;
        });

        return to_route('admin.products.show', $product)->with('success', 'Product created successfully.');
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'images', 'attributeValues.attribute', 'warehouses']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', $this->formData($product));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $attributeValueIds = $data['attribute_values'] ?? [];
        unset($data['attribute_values'], $data['attribute_value_images'], $data['images'], $data['image_order'], $data['new_image_order'], $data['gallery_order'], $data['delete_images'], $data['primary_image']);
        $data['is_featured'] = $request->boolean('is_featured');
        $deleteIds = $request->input('delete_images', []);
        $deleteImages = $product->images()->whereIn('id', $deleteIds)->get();

        if ($deleteImages->count() !== count(array_unique($deleteIds))) {
            throw ValidationException::withMessages([
                'delete_images' => 'One or more selected images do not belong to this product.',
            ]);
        }

        DB::transaction(function () use ($request, $product, $data, $attributeValueIds, $deleteImages): void {
            $product->update($data);
            $product->attributeValues()->sync($attributeValueIds);
            $this->storeAttributeValueImages($request->file('attribute_value_images', []), $attributeValueIds);

            foreach ($deleteImages as $image) {
                $image->delete();
            }

            $order = array_flip(array_map('intval', $request->input('image_order', [])));
            foreach ($product->images()->get() as $image) {
                $image->update(['sort_order' => $order[$image->id] ?? $image->sort_order]);
            }

            $storedImages = $this->storeImages($product, $request->file('images', []), $request->input('new_image_order', []));
            $this->applyGalleryOrder($product, $storedImages, $request->input('gallery_order', []));
            $this->setPrimaryImage($product, $request->input('primary_image'), $storedImages);
        });

        $disk = Storage::disk('public');
        foreach ($deleteImages as $image) {
            if ($disk->exists($image->path) && ! $disk->delete($image->path)) {
                throw new RuntimeException('A product image could not be deleted from storage.');
            }
        }

        return to_route('admin.products.show', $product)->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if (
            $product->stockMovements()->exists()
            || $product->warehouses()->exists()
            || OrderItem::query()->where('product_id', $product->id)->exists()
            || PurchaseItem::query()->where('product_id', $product->id)->exists()
        ) {
            return back()->with('error', 'Products with inventory history cannot be deleted. Archive the product instead.');
        }

        $imagePaths = $product->images()->pluck('path');
        $product->delete();

        foreach ($imagePaths as $path) {
            $disk = Storage::disk('public');
            if ($disk->exists($path) && ! $disk->delete($path)) {
                throw new RuntimeException('A product image could not be deleted from storage.');
            }
        }

        return to_route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * @return array{product: Product, categories: Collection, attributes: Collection}
     */
    private function formData(Product $product): array
    {
        return [
            'product' => $product->load(['images', 'attributeValues']),
            'categories' => Category::query()->orderBy('title')->get(),
            'attributes' => Attribute::query()->with(['values.images'])->orderBy('name')->get(),
        ];
    }

    /**
     * @param  array<int, UploadedFile|null>  $images
     * @param  array<int, int|string>  $imageOrder
     * @return array<string, ProductImage>
     */
    private function storeImages(Product $product, array $images, array $imageOrder): array
    {
        $existingCount = $product->images()->count();
        $storedImages = [];
        $validImages = [];

        foreach ($images as $index => $image) {
            if ($image instanceof UploadedFile && $image->getError() !== UPLOAD_ERR_NO_FILE) {
                $validImages[$index] = $image;
            }
        }

        $imageIndexes = array_values(array_unique(array_filter(
            array_map('intval', $imageOrder),
            fn (int $index): bool => array_key_exists($index, $validImages),
        )));
        $imageIndexes = array_merge($imageIndexes, array_values(array_diff(array_keys($validImages), $imageIndexes)));

        foreach ($imageIndexes as $sortPosition => $index) {
            $image = $validImages[$index];
            $path = $this->storeUploadedImage($image, 'products');

            $storedImages['new-'.$index] = $product->images()->create([
                'path' => $path,
                'sort_order' => $existingCount + $sortPosition,
                'is_primary' => false,
            ]);
        }

        return $storedImages;
    }

    /**
     * @param  array<int|string, array<int, UploadedFile|null>>  $uploadedImages
     * @param  array<int, int|string>  $selectedValueIds
     */
    private function storeAttributeValueImages(array $uploadedImages, array $selectedValueIds): void
    {
        $selectedIds = array_fill_keys(array_map('intval', $selectedValueIds), true);

        foreach ($uploadedImages as $valueId => $files) {
            $valueId = (int) $valueId;

            if (! isset($selectedIds[$valueId])) {
                throw ValidationException::withMessages([
                    'attribute_value_images' => 'Images can only be uploaded for attribute values selected on this product.',
                ]);
            }

            $value = AttributeValue::query()->findOrFail($valueId);
            $sortOrder = (int) ($value->images()->max('sort_order') ?? -1) + 1;
            $hasPrimary = $value->images()->where('is_primary', true)->exists();

            foreach ($files as $file) {
                if (! $file instanceof UploadedFile || $file->getError() === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                $path = $this->storeUploadedImage($file, 'attribute-values');
                $value->images()->create([
                    'path' => $path,
                    'sort_order' => $sortOrder++,
                    'is_primary' => ! $hasPrimary,
                ]);
                $hasPrimary = true;
            }
        }
    }

    private function storeUploadedImage(UploadedFile $image, string $directory): string
    {
        if ($image->getError() !== UPLOAD_ERR_OK) {
            throw ValidationException::withMessages([
                'images' => $image->getErrorMessage() ?: 'The image upload failed. Please choose the image again.',
            ]);
        }

        $temporaryPath = $image->getPathname();

        if ($temporaryPath === '' || ! is_file($temporaryPath) || ! is_readable($temporaryPath)) {
            throw ValidationException::withMessages([
                'images' => 'The uploaded image temporary file could not be read. Please choose it again.',
            ]);
        }

        $path = $directory.'/'.$image->hashName();
        $stream = fopen($temporaryPath, 'rb');

        if ($stream === false) {
            throw ValidationException::withMessages([
                'images' => 'The uploaded image could not be opened. Please choose it again.',
            ]);
        }

        try {
            if (! Storage::disk('public')->put($path, $stream)) {
                throw new RuntimeException('The uploaded image could not be stored.');
            }
        } finally {
            fclose($stream);
        }

        return $path;
    }

    /**
     * @param  array<string, ProductImage>  $newImages
     */
    private function setPrimaryImage(Product $product, ?string $selection, array $newImages): void
    {
        if ($selection === null && $product->images()->where('is_primary', true)->exists()) {
            return;
        }

        $image = $selection === null
            ? $product->images()->orderBy('sort_order')->first()
            : ($newImages[$selection] ?? $product->images()->find($selection));

        if ($selection !== null && $image === null) {
            throw ValidationException::withMessages([
                'primary_image' => 'The selected primary image does not belong to this product.',
            ]);
        }

        $product->images()->update(['is_primary' => false]);
        $image?->update(['is_primary' => true]);
    }

    /**
     * @param  array<string, ProductImage>  $newImages
     * @param  array<int, string>  $galleryOrder
     */
    private function applyGalleryOrder(Product $product, array $newImages, array $galleryOrder): void
    {
        $images = $product->images()->get()->keyBy(fn (ProductImage $image): string => (string) $image->id)->all();
        foreach ($newImages as $key => $image) {
            $images[$key] = $image;
        }
        $orderedImages = [];

        foreach ($galleryOrder as $key) {
            if (isset($images[$key]) && ! isset($orderedImages[$key])) {
                $orderedImages[$key] = $images[$key];
            }
        }

        foreach ($images as $key => $image) {
            if (! isset($orderedImages[$key])) {
                $orderedImages[$key] = $image;
            }
        }

        foreach (array_values($orderedImages) as $sortOrder => $image) {
            $image->update(['sort_order' => $sortOrder]);
        }
    }
}
