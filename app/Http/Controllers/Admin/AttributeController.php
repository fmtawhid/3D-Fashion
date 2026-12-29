<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAttributeRequest;
use App\Models\Attribute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttributeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $attributes = Attribute::query()
            ->withCount('values')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhere('type', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.attributes.index', compact('attributes', 'search'));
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
        $attribute->load(['values.products']);

        return view('admin.attributes.show', compact('attribute'));
    }

    public function edit(Attribute $attribute): View
    {
        $attribute->load('values');

        return view('admin.attributes.edit', compact('attribute'));
    }

    public function update(StoreAttributeRequest $request, Attribute $attribute): RedirectResponse
    {
        $data = $request->validated();
        $values = $data['values'] ?? [];
        $deleteValueIds = $data['delete_values'] ?? [];
        unset($data['values'], $data['delete_values']);
        $data['is_filterable'] = $request->boolean('is_filterable');

        $deleteValues = $attribute->values()->whereIn('id', $deleteValueIds)->get();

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

        DB::transaction(function () use ($attribute, $data, $values, $deleteValues): void {
            $attribute->update($data);

            foreach ($deleteValues as $value) {
                $value->delete();
            }

            foreach ($values as $valueData) {
                $valueId = $valueData['id'] ?? null;
                unset($valueData['id']);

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
                    $attribute->values()->create([
                        'value' => $valueData['value'],
                        'slug' => $this->valueSlug($attribute, $valueData['value']),
                        'swatch_color' => $valueData['swatch_color'] ?? null,
                    ]);
                }
            }
        });

        return to_route('admin.attributes.edit', $attribute)->with('success', 'Attribute updated successfully.');
    }

    public function destroy(Attribute $attribute): RedirectResponse
    {
        if ($attribute->values()->whereHas('products')->exists()) {
            return back()->with('error', 'Remove this attribute’s values from products before deleting it.');
        }

        $attribute->delete();

        return to_route('admin.attributes.index')->with('success', 'Attribute deleted successfully.');
    }

    /**
     * @param  array<int|string, array<string, mixed>>  $values
     */
    private function saveValues(Attribute $attribute, array $values): void
    {
        foreach ($values as $valueData) {
            $attribute->values()->create([
                'value' => $valueData['value'],
                'slug' => $this->valueSlug($attribute, $valueData['value']),
                'swatch_color' => $valueData['swatch_color'] ?? null,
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
}
