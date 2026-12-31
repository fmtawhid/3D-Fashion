<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        foreach ($this->permissionGroups() as $group => $actions) {
            foreach ($actions as $action) {
                Permission::findOrCreate($group.'.'.$action, 'web');
            }
        }

        foreach ($this->legacyPermissionMap() as $legacyName => $targetNames) {
            $legacyPermission = Permission::query()
                ->where('name', $legacyName)
                ->where('guard_name', 'web')
                ->first();

            if (! $legacyPermission) {
                continue;
            }

            $targetPermissions = collect($targetNames)
                ->map(fn (string $name): Permission => Permission::findOrCreate($name, 'web'));

            $this->transferPermission($legacyPermission, $targetPermissions);
        }

        $superAdmin = Role::findOrCreate('Super Admin', 'web');
        $superAdmin->syncPermissions(Permission::query()->where('guard_name', 'web')->get());

        $registrar->forgetCachedPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        foreach ($this->permissionGroups() as $group => $actions) {
            if (in_array($group, ['dashboard', 'users', 'roles'], true)) {
                continue;
            }

            $legacyPermission = Permission::findOrCreate($group.'.access', 'web');

            foreach ($actions as $action) {
                $granularPermission = Permission::query()
                    ->where('name', $group.'.'.$action)
                    ->where('guard_name', 'web')
                    ->first();

                if ($granularPermission) {
                    $this->transferPermission($granularPermission, collect([$legacyPermission]));
                }
            }
        }

        foreach (['users', 'roles'] as $group) {
            $editPermission = Permission::query()
                ->where('name', $group.'.edit')
                ->where('guard_name', 'web')
                ->first();

            if ($editPermission) {
                $updatePermission = Permission::findOrCreate($group.'.update', 'web');
                $this->transferPermission($editPermission, collect([$updatePermission]));
            }
        }

        $registrar->forgetCachedPermissions();
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function permissionGroups(): array
    {
        return [
            'attributes' => ['view', 'create', 'edit', 'delete'],
            'categories' => ['view', 'create', 'edit', 'delete'],
            'coupons' => ['view', 'create', 'edit', 'delete'],
            'customers' => ['view', 'create', 'edit', 'delete'],
            'dashboard' => ['view'],
            'inventory' => ['view', 'edit'],
            'media' => ['view', 'create', 'delete'],
            'notifications' => ['view', 'edit'],
            'orders' => ['view', 'edit'],
            'pos' => ['view', 'create'],
            'products' => ['view', 'create', 'edit', 'delete'],
            'purchases' => ['view', 'create', 'edit', 'delete'],
            'racks' => ['view', 'create', 'edit', 'delete'],
            'reviews' => ['view', 'edit', 'delete'],
            'roles' => ['view', 'create', 'edit', 'delete'],
            'settings' => ['view', 'edit'],
            'suppliers' => ['view', 'create', 'edit', 'delete'],
            'users' => ['view', 'create', 'edit', 'delete'],
            'warehouses' => ['view', 'create', 'edit', 'delete'],
        ];
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function legacyPermissionMap(): array
    {
        $map = [];

        foreach ($this->permissionGroups() as $group => $actions) {
            if (in_array($group, ['dashboard', 'users', 'roles'], true)) {
                continue;
            }

            $map[$group.'.access'] = array_map(
                fn (string $action): string => $group.'.'.$action,
                $actions,
            );
        }

        $map['users.update'] = ['users.edit'];
        $map['roles.update'] = ['roles.edit'];

        return $map;
    }

    /**
     * @param  Collection<int, Permission>  $targets
     */
    private function transferPermission(Permission $source, Collection $targets): void
    {
        foreach ($source->roles as $role) {
            $role->givePermissionTo($targets);
        }

        foreach ($source->users as $user) {
            $user->givePermissionTo($targets);
        }

        $source->delete();
    }
};
