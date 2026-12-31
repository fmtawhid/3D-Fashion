<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminAccessManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_user_crud_requires_permissions_and_assigns_a_spatie_role(): void
    {
        $managerRole = Role::create(['name' => 'User Manager', 'guard_name' => 'web']);
        $managerRole->givePermissionTo(['users.view', 'users.create', 'users.edit', 'users.delete']);
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($managerRole);

        $operatorRole = Role::create(['name' => 'Operator', 'guard_name' => 'web']);
        $operatorRole->givePermissionTo('users.view');

        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->assertDontSee('Product list');
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.roles.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.products.index'))->assertForbidden();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New Operator',
            'email' => 'operator@example.test',
            'password' => 'password123',
            'access_role' => $operatorRole->name,
        ])->assertRedirect(route('admin.users.index'));

        $createdUser = User::query()->where('email', 'operator@example.test')->firstOrFail();
        $this->assertSame('admin', $createdUser->role);
        $this->assertTrue($createdUser->hasRole('Operator'));
        $originalPassword = $createdUser->password;
        $this->actingAs($admin)->get(route('admin.users.edit', $createdUser))->assertOk();

        $this->actingAs($admin)->put(route('admin.users.update', $createdUser), [
            'name' => 'Updated Operator',
            'email' => 'operator@example.test',
            'access_role' => $managerRole->name,
        ])->assertRedirect(route('admin.users.index'));

        $createdUser->refresh();
        $this->assertSame('Updated Operator', $createdUser->name);
        $this->assertSame($originalPassword, $createdUser->password);
        $this->assertTrue($createdUser->hasRole('User Manager'));

        $this->actingAs($admin)->delete(route('admin.users.destroy', $createdUser))
            ->assertRedirect(route('admin.users.index'));
        $this->assertModelMissing($createdUser);
    }

    public function test_admin_without_permission_cannot_open_admin_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_roles_can_be_created_with_permissions_and_super_admin_is_protected(): void
    {
        $managerRole = Role::create(['name' => 'Role Manager', 'guard_name' => 'web']);
        $managerRole->givePermissionTo(['roles.view', 'roles.create', 'roles.edit', 'roles.delete']);
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($managerRole);

        $viewUsersPermission = Permission::findByName('users.view', 'web');
        $editUsersPermission = Permission::findByName('users.edit', 'web');

        $this->actingAs($admin)->get(route('admin.roles.create'))
            ->assertOk()
            ->assertSee('customers')
            ->assertSee('View')
            ->assertSee('Create')
            ->assertSee('Edit')
            ->assertSee('Delete');
        $this->actingAs($admin)->get(route('admin.roles.edit', Role::findByName('Super Admin', 'web')))
            ->assertForbidden();
        $this->actingAs($admin)->post(route('admin.roles.store'), [
            'name' => 'Support',
            'permissions' => [$viewUsersPermission->id],
        ])->assertRedirect(route('admin.roles.index'));

        $supportRole = Role::findByName('Support', 'web');
        $this->actingAs($admin)->get(route('admin.roles.edit', $supportRole))->assertOk();
        $this->assertTrue($supportRole->hasPermissionTo('users.view'));

        $this->actingAs($admin)->put(route('admin.roles.update', $supportRole), [
            'name' => 'Support',
            'permissions' => [$editUsersPermission->id],
        ])->assertRedirect(route('admin.roles.index'));
        $this->assertFalse($supportRole->fresh()->hasPermissionTo('users.view'));
        $this->assertTrue($supportRole->fresh()->hasPermissionTo('users.edit'));

        $this->actingAs($admin)->delete(route('admin.roles.destroy', Role::findByName('Super Admin', 'web')))
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('roles', ['name' => 'Super Admin', 'guard_name' => 'web']);
    }

    public function test_super_admin_role_has_permission_bypass_and_protects_its_last_account(): void
    {
        $managerRole = Role::create(['name' => 'User Deleter', 'guard_name' => 'web']);
        $managerRole->givePermissionTo('users.delete');
        $manager = User::factory()->create(['role' => 'admin']);
        $manager->assignRole($managerRole);
        $superAdmin = User::factory()->create(['role' => 'admin']);
        $superAdmin->assignRole('Super Admin');

        $this->actingAs($superAdmin)->get(route('admin.users.index'))->assertOk();
        $this->assertTrue($superAdmin->hasPermissionTo('products.view'));
        $this->actingAs($superAdmin)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($manager)->delete(route('admin.users.destroy', $superAdmin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error', 'The last Super Admin account cannot be deleted.');
        $this->assertModelExists($superAdmin);
    }

    public function test_module_view_and_edit_permissions_are_enforced_separately(): void
    {
        $readerRole = Role::create(['name' => 'Product Reader', 'guard_name' => 'web']);
        $readerRole->givePermissionTo('products.view');
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($readerRole);

        $this->actingAs($admin)->get(route('admin.products.index'))
            ->assertOk()
            ->assertDontSee('Add product')
            ->assertDontSee('Edit');
        $this->actingAs($admin)->get(route('admin.products.create'))->assertForbidden();
        $this->actingAs($admin)->get(route('admin.products.edit', Product::factory()->create()))->assertForbidden();
    }

    public function test_pos_view_only_access_does_not_render_sale_form_or_script(): void
    {
        $readerRole = Role::create(['name' => 'POS Reader', 'guard_name' => 'web']);
        $readerRole->givePermissionTo('pos.view');
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($readerRole);

        $this->actingAs($admin)->get(route('admin.pos.index'))
            ->assertOk()
            ->assertSee('view-only access to the point of sale')
            ->assertDontSee('id="pos-form"')
            ->assertDontSee('renderPosCart');
    }

    public function test_customer_delete_permission_is_separate_from_view_access(): void
    {
        $readerRole = Role::create(['name' => 'Customer Reader', 'guard_name' => 'web']);
        $readerRole->givePermissionTo('customers.view');
        $reader = User::factory()->create(['role' => 'admin']);
        $reader->assignRole($readerRole);
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($reader)->get(route('admin.customers.index'))
            ->assertOk()
            ->assertDontSee('Delete this customer?');
        $this->actingAs($reader)->delete(route('admin.customers.destroy', $customer))->assertForbidden();

        $deleterRole = Role::create(['name' => 'Customer Deleter', 'guard_name' => 'web']);
        $deleterRole->givePermissionTo('customers.delete');
        $deleter = User::factory()->create(['role' => 'admin']);
        $deleter->assignRole($deleterRole);

        $this->actingAs($deleter)->delete(route('admin.customers.destroy', $customer))
            ->assertRedirect(route('admin.customers.index'));
        $this->assertModelMissing($customer);
    }
}
