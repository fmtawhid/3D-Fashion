<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ]);

        $query = $request->user()->notifications()->latest();
        $unreadQuery = $request->user()->unreadNotifications();

        if (filled($filters['start_date'] ?? null)) {
            $startDate = Carbon::parse($filters['start_date'])->startOfDay();
            $query->where('created_at', '>=', $startDate);
            $unreadQuery->where('created_at', '>=', $startDate);
        }

        if (filled($filters['end_date'] ?? null)) {
            $endDate = Carbon::parse($filters['end_date'])->endOfDay();
            $query->where('created_at', '<=', $endDate);
            $unreadQuery->where('created_at', '<=', $endDate);
        }

        $notifications = $query->paginate(25)->withQueryString();
        $unreadCount = $unreadQuery->count();
        $orderNumbers = $notifications->getCollection()
            ->map(fn ($notification) => $notification->data['order_number'] ?? null)
            ->filter()
            ->unique()
            ->values();
        $orderIds = $orderNumbers->isEmpty()
            ? collect()
            : Order::query()->whereIn('order_number', $orderNumbers)->pluck('id', 'order_number');

        $notifications->getCollection()->each(function ($notification) use ($orderIds): void {
            $url = $notification->data['url'] ?? null;
            $orderNumber = $notification->data['order_number'] ?? null;
            $orderId = filled($orderNumber) ? $orderIds->get($orderNumber) : null;

            if (blank($url) && $orderId !== null) {
                $url = route('admin.orders.show', $orderId);
            }

            $notification->setAttribute('action_url', $url);
        });

        return view('admin.notifications.index', compact('notifications', 'unreadCount', 'filters'));
    }

    public function markAsRead(Request $request, string $notification): RedirectResponse
    {
        $databaseNotification = $request->user()
            ->notifications()
            ->findOrFail($notification);

        if ($databaseNotification->read_at === null) {
            $databaseNotification->markAsRead();
        }

        if ($request->string('return_to')->toString() === 'notifications') {
            return to_route('admin.notifications.index');
        }

        $url = $databaseNotification->data['url'] ?? null;
        $orderNumber = $databaseNotification->data['order_number'] ?? null;

        if (blank($url) && filled($orderNumber)) {
            $order = Order::query()->where('order_number', $orderNumber)->first();
            $url = $order ? route('admin.orders.show', $order) : null;
        }

        return redirect()->to($url ?? route('admin.notifications.index'));
    }
}
