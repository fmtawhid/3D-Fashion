<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->latest()->paginate(12);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create', ['category' => new Category]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $image = $this->uploadedImage($request);

        if ($image !== null) {
            $data['image'] = $this->storeImage($image);
        }

        Category::create($data);

        return to_route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function show(Category $category): View
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $previousImage = $category->image;

        $image = $this->uploadedImage($request);

        if ($image !== null) {
            $data['image'] = $this->storeImage($image);
        } else {
            unset($data['image']);
        }

        $category->update($data);

        if ($previousImage !== $category->image) {
            $this->deleteImage($previousImage);
        }

        return to_route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $image = $category->image;
        $category->delete();
        $this->deleteImage($image);

        return to_route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }

    private function storeImage(UploadedFile $image): string
    {
        $temporaryPath = $image->getPathname();

        if ($temporaryPath === '' || ! is_file($temporaryPath) || ! is_readable($temporaryPath)) {
            throw ValidationException::withMessages([
                'image' => 'The uploaded image temporary file could not be read. Please choose it again.',
            ]);
        }

        $path = 'categories/'.$image->hashName();
        $stream = fopen($temporaryPath, 'rb');

        if ($stream === false) {
            throw ValidationException::withMessages([
                'image' => 'The uploaded image could not be opened. Please choose it again.',
            ]);
        }

        try {
            if (! Storage::disk('public')->put($path, $stream)) {
                throw new RuntimeException('The category image could not be stored.');
            }
        } finally {
            fclose($stream);
        }

        return $path;
    }

    private function uploadedImage(Request $request): ?UploadedFile
    {
        $image = $request->file('image');

        if (! ($image instanceof UploadedFile) || $image->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($image->getError() !== UPLOAD_ERR_OK) {
            throw ValidationException::withMessages([
                'image' => $image->getErrorMessage() ?: 'The category image upload failed. Please try again.',
            ]);
        }

        return $image;
    }

    private function deleteImage(?string $path): void
    {
        $disk = Storage::disk('public');

        if ($path !== null && $disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('The category image could not be deleted.');
        }
    }
}
