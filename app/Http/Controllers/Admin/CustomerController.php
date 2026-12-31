<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCustomerRequest;
use App\Http\Requests\Admin\UpdateCustomerRequest;
use App\Models\User;
use App\Services\MediaLibraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $customers = User::query()
            ->where('role', 'user')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }

    public function create(MediaLibraryService $media): View
    {
        return view('admin.customers.create', [
            'customer' => new User,
            'mediaImages' => $media->images(),
        ]);
    }

    public function store(StoreCustomerRequest $request, MediaLibraryService $media): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $media->validatePath($data['image'] ?? null, 'image');

        $data['role'] = 'user';
        User::create($data);

        return to_route('admin.customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(User $customer): View
    {
        $this->ensureCustomer($customer);

        return view('admin.customers.show', compact('customer'));
    }

    public function edit(User $customer, MediaLibraryService $media): View
    {
        $this->ensureCustomer($customer);

        return view('admin.customers.edit', [
            'customer' => $customer,
            'mediaImages' => $media->images(),
        ]);
    }

    public function update(UpdateCustomerRequest $request, User $customer, MediaLibraryService $media): RedirectResponse
    {
        $this->ensureCustomer($customer);

        $data = $request->validated();
        $previousImage = $customer->image;
        $data['image'] = $media->validatePath($data['image'] ?? null, 'image');

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $customer->update($data);
        $media->deleteUnmanagedIfUnreferenced($previousImage);

        return to_route('admin.customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(User $customer): RedirectResponse
    {
        $this->ensureCustomer($customer);
        $customer->delete();

        return to_route('admin.customers.index')->with('success', 'Customer deleted successfully.');
    }

    private function ensureCustomer(User $customer): void
    {
        abort_unless($customer->role === 'user', 404);
    }
}
