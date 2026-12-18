<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAttributeRequest;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\AttributeValueImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class AttributeController extends Controller
{
    public function index(): View
    {
        $attributes = Attribute::query()->withCount('values')->orderBy('name')->paginate(15);

        return view('admin.attributes.index', compact('attributes'));
    }

    public function create(): View
    {
        return view('admin.attributes.create', ['attribute' => new Attribute]);
    }

    public function store(StoreAttributeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $values = $data['values'] ?? [];
        unset($data['values']);
        $data['is_filterable'] = $request->boolean('is_filterable', true);

        $attribute = DB::transaction(function () use ($data, $values): Attribute {
            $attribute = Attribute::query()->create($data);
            $this->saveValues($attribute, $values);

            return $attribute;
        });

        return to_route('admin.attributes.edit', $attribute)->with('success', 'Attribute created successfully.');
    }

    public function show(Attribute $attribute): View
    {
        $attribute->load(['values.images', 'values.products']);

        return view('admin.attributes.show', compact('attribute'));
    }

    public function edit(Attribute $attribute): View
    {
        $attribute->load('values.images');

        return view('admin.attributes.edit', compact('attribute'));
    }

    public function update(StoreAttributeRequest $request, Attribute $attribute): RedirectResponse
    {
        $data = $request->validated();
        $values = $data['values'] ?? [];
        $deleteValueIds = $data['delete_values'] ?? [];
        unset($data['values'], $data['delete_values']);
        $data['is_filterable'] = $request->boolean('is_filterable');

        $deleteValues = $attribute->values()->whereIn('id', $deleteValueIds)->with('images')->get();

        if ($deleteValues->count() !== count(array_unique($deleteValueIds))) {
            throw ValidationException::withMessages([
                'delete_values' => 'One or more selected values do not belong to this attribute.',
            ]);
        }

        foreach ($deleteValues as $value) {
            if ($value->products()->exists()) {
                throw ValidationException::withMessages([
                    'delete_values' => "Remove {$value->value} from products before deleting it.",
                ]);
            }
        }

        $deletedImages = collect();

        DB::transaction(function () use ($request, $attribute, $data, $values, $deleteValues, &$deletedImages): void {
            $attribute->update($data);

            foreach ($deleteValues as $value) {
                $deletedImages = $deletedImages->merge($value->images);
                $value->delete();
            }

            foreach ($values as $valueIndex => $valueData) {
                $valueId = $valueData['id'] ?? null;
                $files = $request->file('values.'.$valueIndex.'.images', []);
                $removeImageIds = $request->input('values.'.$valueIndex.'.delete_images', []);
                unset($valueData['id'], $valueData['images'], $valueData['delete_images']);

                if ($valueId !== null) {
                    $value = $attribute->values()->find($valueId);

                    if ($value === null) {
                        throw ValidationException::withMessages([
                            'values' => 'An attribute value does not belong to this attribute.',
                        ]);
                    }

                    $value->update([
                        'value' => $valueData['value'],
                        'slug' => $this->valueSlug($attribute, $valueData['value'], $value->id),
                        'swatch_color' => $valueData['swatch_color'] ?? null,
                    ]);
                } else {
                    $value = $attribute->values()->create([
                        'value' => $valueData['value'],
                        'slug' => $this->valueSlug($attribute, $valueData['value']),
                        'swatch_color' => $valueData['swatch_color'] ?? null,
                    ]);
                }

                if ($valueId !== null && $removeImageIds !== []) {
                    $images = $value->images()->whereIn('id', $removeImageIds)->get();

                    if ($images->count() !== count(array_unique($removeImageIds))) {
                        throw ValidationException::withMessages([
                            'values' => 'One or more gallery images do not belong to the selected value.',
                        ]);
                    }

                    $deletedImages = $deletedImages->merge($images);
                    $value->images()->whereIn('id', $removeImageIds)->delete();
                }

                $this->storeValueImages($value, $files);
            }
        });

        $this->removeStoredImages($deletedImages);

        return to_route('admin.attributes.edit', $attribute)->with('success', 'Attribute updated successfully.');
    }

    public function destroy(Attribute $attribute): RedirectResponse
    {
        if ($attribute->values()->whereHas('products')->exists()) {
            return back()->with('error', 'Remove this attribute’s values from products before deleting it.');
        }

        $images = AttributeValueImage::query()
            ->whereIn('attribute_value_id', $attribute->values()->select('id'))
            ->get();
        $attribute->delete();
        $this->removeStoredImages($images);

        return to_route('admin.attributes.index')->with('success', 'Attribute deleted successfully.');
    }

    /**
     * @param  array<int|string, array<string, mixed>>  $values
     */
    private function saveValues(Attribute $attribute, array $values): void
    {
        foreach ($values as $valueData) {
            $value = $attribute->values()->create([
                'value' => $valueData['value'],
                'slug' => $this->valueSlug($attribute, $valueData['value']),
                'swatch_color' => $valueData['swatch_color'] ?? null,
            ]);

            $this->storeValueImages($value, $valueData['images'] ?? []);
        }
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    private function storeValueImages(AttributeValue $value, array $files): void
    {
        $sortOrder = $value->images()->max('sort_order') + 1;
        $hasPrimary = $value->images()->where('is_primary', true)->exists();

        foreach ($files as $index => $file) {
            $path = $file->store('attribute-values', 'public');

            if (! is_string($path)) {
                throw new RuntimeException('An attribute value image could not be stored.');
            }

            $value->images()->create([
                'path' => $path,
                'sort_order' => $sortOrder + $index,
                'is_primary' => ! $hasPrimary && $index === 0,
            ]);
        }
    }

    private function valueSlug(Attribute $attribute, string $value, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($value);
        $slug = $baseSlug !== '' ? $baseSlug : Str::lower(Str::random(10));
        $suffix = 2;

        while ($attribute->values()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * @param  Collection<int, AttributeValueImage>  $images
     */
    private function removeStoredImages(Collection $images): void
    {
        $disk = Storage::disk('public');

        foreach ($images as $image) {
            if ($disk->exists($image->path) && ! $disk->delete($image->path)) {
                throw new RuntimeException('An attribute value image could not be deleted from storage.');
            }
        }
    }
}
