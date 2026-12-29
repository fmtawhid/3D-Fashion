<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\PurchaseItem;
use App\Services\MediaLibraryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private MediaLibraryService $media) {}

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $products = Product::query()
            ->with(['category', 'images'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('sku', 'like', '%'.$search.'%')
                        ->orWhere('brand', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhere('status', 'like', '%'.$search.'%')
                        ->orWhereHas('category', function ($query) use ($search): void {
                            $query->where('title', 'like', '%'.$search.'%');
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'search'));
    }

    public function create(): View
    {
        return view('admin.products.create', $this->formData(new Product));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $attributeValueIds = $data['attribute_values'] ?? [];
        $attributeImagePaths = [];
        foreach ($data['attribute_media'] ?? [] as $valueId => $path) {
            $attributeImagePaths[(int) $valueId] = $this->media->validatePath($path, 'attribute_media');
        }
        $imagePaths = $this->media->validatePaths($data['media_images'] ?? [], 'media_images');
        unset($data['attribute_values'], $data['attribute_media'], $data['remove_attribute_images'], $data['media_images'], $data['image_order'], $data['new_image_order'], $data['gallery_order'], $data['delete_images'], $data['primary_image']);
        $data['is_featured'] = $request->boolean('is_featured');

        $product = DB::transaction(function () use ($request, $data, $attributeValueIds, $attributeImagePaths, $imagePaths): Product {
            $product = Product::query()->create($data);
            $this->syncAttributeValues($product, $attributeValueIds, $attributeImagePaths);
            $storedImages = $this->storeImages($product, $imagePaths, $request->input('new_image_order', []));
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
        $attributeImagePaths = [];
        foreach ($data['attribute_media'] ?? [] as $valueId => $path) {
            $attributeImagePaths[(int) $valueId] = $this->media->validatePath($path, 'attribute_media');
        }
        $imagePaths = $this->media->validatePaths($data['media_images'] ?? [], 'media_images');
        unset($data['attribute_values'], $data['attribute_media'], $data['remove_attribute_images'], $data['media_images'], $data['image_order'], $data['new_image_order'], $data['gallery_order'], $data['delete_images'], $data['primary_image']);
        $data['is_featured'] = $request->boolean('is_featured');
        $deleteIds = $request->input('delete_images', []);
        $removeAttributeImageIds = $request->input('remove_attribute_images', []);
        $deleteImages = $product->images()->whereIn('id', $deleteIds)->get();

        if ($deleteImages->count() !== count(array_unique($deleteIds))) {
            throw ValidationException::withMessages([
                'delete_images' => 'One or more selected images do not belong to this product.',
            ]);
        }

        $removedAttributeImagePaths = DB::transaction(function () use ($request, $product, $data, $attributeValueIds, $attributeImagePaths, $removeAttributeImageIds, $deleteImages, $imagePaths): array {
            $product->update($data);
            $removedAttributeImagePaths = $this->syncAttributeValues(
                $product,
                $attributeValueIds,
                $attributeImagePaths,
                $removeAttributeImageIds,
            );

            foreach ($deleteImages as $image) {
                $image->delete();
            }

            $order = array_flip(array_map('intval', $request->input('image_order', [])));
            foreach ($product->images()->get() as $image) {
                $image->update(['sort_order' => $order[$image->id] ?? $image->sort_order]);
            }

            $storedImages = $this->storeImages($product, $imagePaths, $request->input('new_image_order', []));
            $this->applyGalleryOrder($product, $storedImages, $request->input('gallery_order', []));
            $this->setPrimaryImage($product, $request->input('primary_image'), $storedImages);

            return $removedAttributeImagePaths;
        });

        $imagePathsToDelete = $removedAttributeImagePaths;
        foreach ($deleteImages as $image) {
            $imagePathsToDelete[] = $image->path;
        }
        $this->deleteStoredImagePaths($imagePathsToDelete);

        return to_route('admin.products.show', $product)->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if (
            $product->stockMovements()->exists()
            || $product->warehouses()->exists()
            || $product->racks()->exists()
            || ProductReview::query()->where('product_id', $product->id)->exists()
            || OrderItem::query()->where('product_id', $product->id)->exists()
            || PurchaseItem::query()->where('product_id', $product->id)->exists()
        ) {
            return back()->with('error', 'Products with inventory history, racks, or reviews cannot be deleted. Archive the product instead.');
        }

        $imagePaths = $product->images()->pluck('path')->all();
        $imagePaths = array_merge(
            $imagePaths,
            $product->attributeValues()
                ->get()
                ->pluck('pivot.image_path')
                ->filter()
                ->unique()
                ->values()
                ->all(),
        );
        $product->delete();
        $this->deleteStoredImagePaths($imagePaths);

        return to_route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * @return array{product: Product, categories: Collection, attributes: Collection, mediaImages: array<int, array{path: string, name: string, url: string, managed: bool, in_use: bool}>}
     */
    private function formData(Product $product): array
    {
        return [
            'product' => $product->load(['images', 'attributeValues']),
            'categories' => Category::query()->orderBy('title')->get(),
            'attributes' => Attribute::query()->with('values')->orderBy('name')->get(),
            'mediaImages' => $this->media->images(),
        ];
    }

    /**
     * @param  array<int, string>  $images
     * @param  array<int, int|string>  $imageOrder
     * @return array<string, ProductImage>
     */
    private function storeImages(Product $product, array $images, array $imageOrder): array
    {
        $existingCount = $product->images()->count();
        $storedImages = [];

        $imageIndexes = array_values(array_unique(array_filter(
            array_map('intval', $imageOrder),
            fn (int $index): bool => array_key_exists($index, $images),
        )));
        $imageIndexes = array_merge($imageIndexes, array_values(array_diff(array_keys($images), $imageIndexes)));

        foreach ($imageIndexes as $sortPosition => $index) {
            $storedImages['new-'.$index] = $product->images()->create([
                'path' => $images[$index],
                'sort_order' => $existingCount + $sortPosition,
                'is_primary' => false,
            ]);
        }

        return $storedImages;
    }

    /**
     * @param  array<int|string, string|null>  $selectedImagePaths
     * @param  array<int, int|string>  $selectedValueIds
     * @param  array<int, int|string>  $removeImageValueIds
     * @return array<int, string>
     */
    private function syncAttributeValues(Product $product, array $selectedValueIds, array $selectedImagePaths, array $removeImageValueIds = []): array
    {
        $selectedIds = array_values(array_unique(array_map('intval', $selectedValueIds)));
        $selectedLookup = array_fill_keys($selectedIds, true);
        $existingValues = $product->attributeValues()->get()->keyBy('id');
        $removeImageIds = array_values(array_unique(array_map('intval', $removeImageValueIds)));

        foreach (array_keys($selectedImagePaths) as $valueId) {
            if (! isset($selectedLookup[(int) $valueId])) {
                throw ValidationException::withMessages([
                    'attribute_media' => 'Images can only be selected for attribute values selected on this product.',
                ]);
            }
        }

        foreach ($removeImageIds as $valueId) {
            $value = $existingValues->get($valueId);

            if (! isset($selectedLookup[$valueId]) || $value === null || $value->pivot->image_path === null) {
                throw ValidationException::withMessages([
                    'remove_attribute_images' => 'Only existing images for selected product values can be removed.',
                ]);
            }
        }

        $imagesToDelete = [];
        $pivotValues = [];

        foreach ($existingValues as $valueId => $value) {
            if (! isset($selectedLookup[$valueId]) && $value->pivot->image_path !== null) {
                $imagesToDelete[] = $value->pivot->image_path;
            }
        }

        foreach ($selectedIds as $valueId) {
            $value = $existingValues->get($valueId);
            $oldPath = $value?->pivot?->image_path;
            $imagePath = array_key_exists($valueId, $selectedImagePaths)
                ? $selectedImagePaths[$valueId]
                : $oldPath;

            if (in_array($valueId, $removeImageIds, true)) {
                $imagePath = null;
            }

            if ($oldPath !== null && $oldPath !== $imagePath) {
                $imagesToDelete[] = $oldPath;
            }

            $pivotValues[$valueId] = ['image_path' => $imagePath];
        }

        $product->attributeValues()->sync($pivotValues);

        return array_values(array_unique($imagesToDelete));
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deleteStoredImagePaths(array $paths): void
    {
        foreach (array_unique($paths) as $path) {
            $this->media->deleteUnmanagedIfUnreferenced($path);
        }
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
