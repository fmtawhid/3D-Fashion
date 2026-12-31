<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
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

        $permissionNames = [
            'dashboard.view',
            'media.access',
            'products.access',
            'reviews.access',
            'racks.access',
            'attributes.access',
            'suppliers.access',
            'purchases.access',
            'orders.access',
            'notifications.access',
            'inventory.access',
            'warehouses.access',
            'pos.access',
            'customers.access',
            'categories.access',
            'coupons.access',
            'settings.access',
            'users.view',
            'users.create',
            'users.update',
            'users.delete',
            'roles.view',
            'roles.create',
            'roles.update',
            'roles.delete',
        ];

        $permissions = collect($permissionNames)
            ->map(fn (string $name): Permission => Permission::findOrCreate($name, 'web'));

        $superAdmin = Role::findOrCreate('Super Admin', 'web');
        $superAdmin->syncPermissions($permissions);

        User::query()
            ->where('role', 'admin')
            ->get()
            ->each(fn (User $user) => $user->assignRole($superAdmin));

        $registrar->forgetCachedPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        $superAdmin = Role::query()->where('name', 'Super Admin')->where('guard_name', 'web')->first();
        $superAdmin?->delete();

        Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', [
                'dashboard.view',
                'media.access',
                'products.access',
                'reviews.access',
                'racks.access',
                'attributes.access',
                'suppliers.access',
                'purchases.access',
                'orders.access',
                'notifications.access',
                'inventory.access',
                'warehouses.access',
                'pos.access',
                'customers.access',
                'categories.access',
                'coupons.access',
                'settings.access',
                'users.view',
                'users.create',
                'users.update',
                'users.delete',
                'roles.view',
                'roles.create',
                'roles.update',
                'roles.delete',
            ])
            ->whereDoesntHave('roles')
            ->delete();

        $registrar->forgetCachedPermissions();
    }
};
