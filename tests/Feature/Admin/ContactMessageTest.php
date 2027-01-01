<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_saves_messages_and_rejects_invalid_topics(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee(route('contact.store'))
            ->assertSee('Your message will be sent directly to the OriLove support team.');

        $this->post(route('contact.store'), [
            'name' => 'Ayesha Rahman',
            'email' => 'ayesha@example.test',
            'topic' => 'order_help',
            'message' => 'I need help tracking my order.',
        ])->assertRedirect(route('contact'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Ayesha Rahman',
            'email' => 'ayesha@example.test',
            'topic' => 'order_help',
            'message' => 'I need help tracking my order.',
        ]);

        $this->from(route('contact'))->post(route('contact.store'), [
            'name' => 'Ayesha Rahman',
            'email' => 'not-an-email',
            'topic' => 'unsupported',
            'message' => '',
        ])->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['email', 'topic', 'message']);

        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_contact_message_index_requires_view_permission(): void
    {
        $permission = Permission::findByName('contact_messages.view', 'web');
        $role = Role::query()->create(['name' => 'Contact Reader', 'guard_name' => 'web']);
        $role->givePermissionTo($permission);

        $reader = User::factory()->create(['role' => 'admin']);
        $reader->assignRole($role);

        ContactMessage::query()->create([
            'name' => 'Ayesha Rahman',
            'email' => 'ayesha@example.test',
            'topic' => 'order_help',
            'message' => 'Please check my delivery.',
        ]);

        $this->actingAs($reader)->get(route('admin.contact-messages.index'))
            ->assertOk()
            ->assertSee('Contact messages')
            ->assertSee('Ayesha Rahman')
            ->assertSee('ayesha@example.test')
            ->assertSee('Order Help')
            ->assertSee('Please check my delivery.');

        $unprivileged = User::factory()->create(['role' => 'admin']);
        $this->actingAs($unprivileged)->get(route('admin.contact-messages.index'))->assertForbidden();
    }

    public function test_contact_message_view_permission_is_available_in_role_management(): void
    {
        $superAdminRole = Role::findByName('Super Admin', 'web');
        $this->assertTrue($superAdminRole->hasPermissionTo('contact_messages.view'));

        $superAdmin = User::factory()->create(['role' => 'admin']);
        $superAdmin->assignRole($superAdminRole);

        $this->actingAs($superAdmin)->get(route('admin.roles.create'))
            ->assertOk()
            ->assertSee('contact_messages')
            ->assertSee('View');
    }
}
