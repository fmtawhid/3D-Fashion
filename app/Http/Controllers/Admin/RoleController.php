<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::query()
            ->where('guard_name', 'web')
            ->withCount('permissions')
            ->orderBy('name')
            ->paginate(12);

        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        return view('admin.roles.create', [
            'role' => new Role,
            'permissionGroups' => $this->permissionGroups(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->where('guard_name', 'web')],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['integer', 'distinct', Rule::exists('permissions', 'id')->where('guard_name', 'web')],
        ]);

        DB::transaction(function () use ($data): void {
            $role = Role::query()->create([
                'name' => $data['name'],
                'guard_name' => 'web',
            ]);
            $role->syncPermissions($this->permissionsFromIds($data['permissions'] ?? []));
        });

        return to_route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role): View
    {
        abort_unless($role->guard_name === 'web', 404);
        $this->ensureSuperAdminCanBeManaged($role);
        $role->load('permissions');

        return view('admin.roles.edit', [
            'role' => $role,
            'permissionGroups' => $this->permissionGroups(),
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);
        $this->ensureSuperAdminCanBeManaged($role);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($role->id)],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['integer', 'distinct', Rule::exists('permissions', 'id')->where('guard_name', 'web')],
        ]);

        if ($role->name === 'Super Admin' && $data['name'] !== 'Super Admin') {
            return back()->withInput()->withErrors(['name' => 'The Super Admin role cannot be renamed.']);
        }

        DB::transaction(function () use ($data, $role): void {
            if ($role->name !== 'Super Admin') {
                $role->update(['name' => $data['name']]);
            }
            $role->syncPermissions($this->permissionsFromIds($data['permissions'] ?? []));
        });

        return to_route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        abort_unless($role->guard_name === 'web', 404);

        if ($role->name === 'Super Admin') {
            return to_route('admin.roles.index')->with('error', 'The Super Admin role cannot be deleted.');
        }

        $role->delete();

        return to_route('admin.roles.index')->with('success', 'Role deleted successfully.');
    }

    /**
     * @return Collection<string, \Illuminate\Database\Eloquent\Collection<int, Permission>>
     */
    private function permissionGroups(): Collection
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get()
            ->groupBy(fn (Permission $permission): string => Str::before($permission->name, '.'));
    }

    /**
     * @param  array<int, int|string>  $ids
     * @return \Illuminate\Database\Eloquent\Collection<int, Permission>
     */
    private function permissionsFromIds(array $ids): \Illuminate\Database\Eloquent\Collection
    {
        return Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('id', $ids)
            ->get();
    }

    private function ensureSuperAdminCanBeManaged(Role $role): void
    {
        abort_if($role->name === 'Super Admin' && ! auth()->user()->hasRole('Super Admin'), 403);
    }
}
