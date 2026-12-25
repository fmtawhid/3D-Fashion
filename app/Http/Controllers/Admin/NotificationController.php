<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAsRead(Request $request, string $notification): RedirectResponse
    {
        $databaseNotification = $request->user()
            ->notifications()
            ->findOrFail($notification);

        if ($databaseNotification->read_at === null) {
            $databaseNotification->markAsRead();
        }

        return redirect()->to($databaseNotification->data['url'] ?? route('admin.orders.index'));
    }
}
