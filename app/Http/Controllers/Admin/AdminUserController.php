<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $users = User::query()
            ->where('role', 'admin')
            ->with('roles')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'user' => new User,
            'roles' => $this->availableRoles(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'access_role' => ['required', 'string', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ]);

        $this->ensureRoleCanBeAssigned($data['access_role']);

        DB::transaction(function () use ($data): void {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'admin',
            ]);
            $user->assignRole($data['access_role']);
        });

        return to_route('admin.users.index')->with('success', 'Admin user created successfully.');
    }

    public function edit(User $user): View
    {
        $this->ensureAdminUser($user);
        $this->ensureSuperAdminCanBeManaged($user);
        $user->load('roles');

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $this->availableRoles(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdminUser($user);
        $this->ensureSuperAdminCanBeManaged($user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'password' => ['nullable', 'string', 'min:8'],
            'access_role' => ['required', 'string', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ]);

        $this->ensureRoleCanBeAssigned($data['access_role']);
        $this->ensureSuperAdminIsNotDemoted($user, $data['access_role']);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        DB::transaction(function () use ($data, $user): void {
            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
                ...array_intersect_key($data, ['password' => true]),
            ]);
            $user->syncRoles($data['access_role']);
        });

        return to_route('admin.users.index')->with('success', 'Admin user updated successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureAdminUser($user);

        if ($user->is(auth()->user())) {
            return to_route('admin.users.index')->with('error', 'You cannot delete your own admin account.');
        }

        if ($user->hasRole('Super Admin') && $this->superAdminCount() <= 1) {
            return to_route('admin.users.index')->with('error', 'The last Super Admin account cannot be deleted.');
        }

        if ($user->hasRole('Super Admin') && ! auth()->user()->hasRole('Super Admin')) {
            return to_route('admin.users.index')->with('error', 'Only a Super Admin can manage Super Admin accounts.');
        }

        $user->delete();

        return to_route('admin.users.index')->with('success', 'Admin user deleted successfully.');
    }

    /**
     * @return Collection<int, Role>
     */
    private function availableRoles(): Collection
    {
        return Role::query()
            ->where('guard_name', 'web')
            ->when(! auth()->user()->hasRole('Super Admin'), fn ($query) => $query->where('name', '!=', 'Super Admin'))
            ->orderBy('name')
            ->get();
    }

    private function ensureAdminUser(User $user): void
    {
        abort_unless($user->getAttribute('role') === 'admin', 404);
    }

    private function ensureRoleCanBeAssigned(string $roleName): void
    {
        abort_if($roleName === 'Super Admin' && ! auth()->user()->hasRole('Super Admin'), 403);
    }

    private function ensureSuperAdminCanBeManaged(User $user): void
    {
        abort_if($user->hasRole('Super Admin') && ! auth()->user()->hasRole('Super Admin'), 403);
    }

    private function ensureSuperAdminIsNotDemoted(User $user, string $roleName): void
    {
        if ($user->hasRole('Super Admin') && $roleName !== 'Super Admin' && $this->superAdminCount() <= 1) {
            abort(403, 'The last Super Admin account cannot be demoted.');
        }
    }

    private function superAdminCount(): int
    {
        return User::query()
            ->whereHas('roles', fn ($query) => $query->where('name', 'Super Admin')->where('guard_name', 'web'))
            ->count();
    }
}
