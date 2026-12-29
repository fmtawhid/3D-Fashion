<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RackRequest;
use App\Models\Product;
use App\Models\Rack;
use App\Services\MediaLibraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RackController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $racks = Rack::query()
            ->with('product')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhereHas('product', fn ($query) => $query->where('name', 'like', '%'.$search.'%'));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.racks.index', compact('racks', 'search'));
    }

    public function create(MediaLibraryService $media): View
    {
        return view('admin.racks.create', [
            'rack' => new Rack,
            'products' => Product::query()->orderBy('name')->get(),
            'mediaImages' => $media->images(),
        ]);
    }

    public function store(RackRequest $request, MediaLibraryService $media): RedirectResponse
    {
        $data = $this->validatedData($request, $media);
        $rack = Rack::query()->create($data);

        return to_route('admin.racks.show', $rack)->with('success', 'Rack created successfully.');
    }

    public function show(Rack $rack): View
    {
        $rack->load('product');

        return view('admin.racks.show', compact('rack'));
    }

    public function edit(Rack $rack, MediaLibraryService $media): View
    {
        return view('admin.racks.edit', [
            'rack' => $rack,
            'products' => Product::query()->orderBy('name')->get(),
            'mediaImages' => $media->images(),
        ]);
    }

    public function update(RackRequest $request, Rack $rack, MediaLibraryService $media): RedirectResponse
    {
        $previousImages = [$rack->image_one, $rack->image_two];
        $rack->update($this->validatedData($request, $media));

        foreach ($previousImages as $image) {
            $media->deleteUnmanagedIfUnreferenced($image);
        }

        return to_route('admin.racks.show', $rack)->with('success', 'Rack updated successfully.');
    }

    public function destroy(Rack $rack, MediaLibraryService $media): RedirectResponse
    {
        $images = [$rack->image_one, $rack->image_two];
        $rack->delete();

        foreach ($images as $image) {
            $media->deleteUnmanagedIfUnreferenced($image);
        }

        return to_route('admin.racks.index')->with('success', 'Rack deleted successfully.');
    }

    /**
     * @return array{name: string, product_id: int, image_one: string|null, image_two: string|null}
     */
    private function validatedData(RackRequest $request, MediaLibraryService $media): array
    {
        $data = $request->validated();
        $data['image_one'] = $media->validatePath($data['image_one'] ?? null, 'image_one');
        $data['image_two'] = $media->validatePath($data['image_two'] ?? null, 'image_two');

        if ($data['image_one'] !== null && $data['image_one'] === $data['image_two']) {
            throw ValidationException::withMessages([
                'image_two' => 'Choose a different image for the second image.',
            ]);
        }

        return $data;
    }
}
