<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCustomerRequest;
use App\Http\Requests\Admin\UpdateCustomerRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = User::query()
            ->where('role', 'user')
            ->latest()
            ->paginate(12);

        return view('admin.customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('admin.customers.create', ['customer' => new User]);
    }

    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        $image = $this->uploadedImage($request);

        if ($image !== null) {
            $data['image'] = $this->storeImage($image);
        }

        $data['role'] = 'user';
        User::create($data);

        return to_route('admin.customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(User $customer): View
    {
        $this->ensureCustomer($customer);

        return view('admin.customers.show', compact('customer'));
    }

    public function edit(User $customer): View
    {
        $this->ensureCustomer($customer);

        return view('admin.customers.edit', compact('customer'));
    }

    public function update(UpdateCustomerRequest $request, User $customer): RedirectResponse
    {
        $this->ensureCustomer($customer);

        $data = $request->validated();
        $previousImage = $customer->image;

        $image = $this->uploadedImage($request);

        if ($image !== null) {
            $data['image'] = $this->storeImage($image);
        } else {
            unset($data['image']);
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $customer->update($data);

        if ($previousImage !== $customer->image) {
            $this->deleteImage($previousImage);
        }

        return to_route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

    private function storeImage(UploadedFile $image): string
    {
        $temporaryPath = $image->getPathname();

        if ($temporaryPath === '' || ! is_file($temporaryPath) || ! is_readable($temporaryPath)) {
            throw ValidationException::withMessages([
                'image' => 'The uploaded image temporary file could not be read. Please choose it again.',
            ]);
        }

        $path = 'users/'.$image->hashName();
        $stream = fopen($temporaryPath, 'rb');

        if ($stream === false) {
            throw ValidationException::withMessages([
                'image' => 'The uploaded image could not be opened. Please choose it again.',
            ]);
        }

        try {
            if (! Storage::disk('public')->put($path, $stream)) {
                throw new RuntimeException('The customer image could not be stored.');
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
                'image' => $image->getErrorMessage() ?: 'The image upload failed. Please try again.',
            ]);
        }

        return $image;
    }

    private function deleteImage(?string $path): void
    {
        $disk = Storage::disk('public');

        if ($path !== null && $disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('The previous customer image could not be deleted.');
        }
    }

    private function ensureCustomer(User $customer): void
    {
        abort_unless($customer->role === 'user', 404);
    }
}
