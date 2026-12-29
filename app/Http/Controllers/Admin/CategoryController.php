<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\MediaLibraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $categories = Category::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%')
                        ->orWhere('note', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function create(MediaLibraryService $media): View
    {
        return view('admin.categories.create', [
            'category' => new Category,
            'mediaImages' => $media->images(),
        ]);
    }

    public function store(StoreCategoryRequest $request, MediaLibraryService $media): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $media->validatePath($data['image'] ?? null, 'image');

        Category::create($data);

        return to_route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function show(Category $category): View
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category, MediaLibraryService $media): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
            'mediaImages' => $media->images(),
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category, MediaLibraryService $media): RedirectResponse
    {
        $data = $request->validated();
        $previousImage = $category->image;
        $data['image'] = $media->validatePath($data['image'] ?? null, 'image');

        $category->update($data);
        $media->deleteUnmanagedIfUnreferenced($previousImage);

        return to_route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category, MediaLibraryService $media): RedirectResponse
    {
        $image = $category->image;
        $category->delete();
        $media->deleteUnmanagedIfUnreferenced($image);

        return to_route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
