<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderCreatedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_reading_a_notification_sets_read_at_and_removes_it_from_the_unread_count(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::factory()->create();
        $admin->notify(new OrderCreatedNotification($order));
        $notification = $admin->notifications()->firstOrFail();

        $response = $this->actingAs($admin)
            ->post(route('admin.notifications.read', $notification->id));

        $response->assertRedirect(route('admin.orders.show', $order));
        $this->assertNotNull($notification->fresh()->read_at);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('0 unread');
    }

    public function test_admin_cannot_read_another_users_notification(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);
        $order = Order::factory()->create();
        $otherAdmin->notify(new OrderCreatedNotification($order));
        $notification = $otherAdmin->notifications()->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.notifications.read', $notification->id))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }
}
