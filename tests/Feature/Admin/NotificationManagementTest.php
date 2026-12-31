<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NotificationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_notifications_can_be_filtered_by_inclusive_date_range_and_rows_open_their_action(): void
    {
        $admin = $this->notificationManager();
        $this->travelTo(Carbon::parse('2026-12-31 12:00:00'));
        $order = Order::factory()->create();
        $this->addNotification($admin, 'Inside range', Carbon::parse('2026-12-30 23:59:59'), route('admin.orders.show', $order));
        $this->addNotification($admin, 'Before range', Carbon::parse('2026-12-28 23:59:59'), route('admin.orders.show', $order));

        $this->actingAs($admin)
            ->get(route('admin.notifications.index', [
                'start_date' => '2026-12-29',
                'end_date' => '2026-12-30',
            ]))
            ->assertOk()
            ->assertSee('Inside range')
            ->assertViewHas('notifications', fn ($notifications): bool => $notifications->total() === 1
                && $notifications->first()->data['title'] === 'Inside range')
            ->assertSee('role="link"', false)
            ->assertSee('data-href="'.route('admin.orders.show', $order).'"', false)
            ->assertSee('name="start_date" value="2026-12-29"', false)
            ->assertSee('name="end_date" value="2026-12-30"', false);
    }

    public function test_notification_end_date_must_not_precede_start_date(): void
    {
        $admin = $this->notificationManager();

        $this->actingAs($admin)
            ->get(route('admin.notifications.index', [
                'start_date' => '2026-12-31',
                'end_date' => '2026-12-30',
            ]))
            ->assertSessionHasErrors('end_date');
    }

    private function notificationManager(): User
    {
        $role = Role::create(['name' => 'Notification Manager', 'guard_name' => 'web']);
        $role->givePermissionTo(['notifications.view', 'notifications.edit']);
        $admin = User::factory()->create(['role' => 'admin']);
        $admin->assignRole($role);

        return $admin;
    }

    private function addNotification(User $user, string $title, Carbon $createdAt, string $url): void
    {
        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'test',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => json_encode(['title' => $title, 'message' => 'A notification message', 'url' => $url], JSON_THROW_ON_ERROR),
            'read_at' => null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
