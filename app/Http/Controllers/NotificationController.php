<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * متحكم مركز الإشعارات في لوحة التحكم (NotificationController)
 * يتيح استعراض الإشعارات، تحديدها كمقروءة/غير مقروءة، تحديد الكل كمقروء، أو حذفها.
 */
class NotificationController extends Controller
{
    public function index(): View
    {
        $filter = request()->query('filter', 'all');

        $query = AdminNotification::query()->latest();
        if ($filter === 'unread') {
            $query->where('is_read', false);
        } elseif ($filter === 'read') {
            $query->where('is_read', true);
        }

        $notifications = $query->paginate(20)->withQueryString();
        $unreadCount = AdminNotification::query()->where('is_read', false)->count();

        return view('notifications.index', compact('notifications', 'unreadCount', 'filter'));
    }

    public function toggleRead(AdminNotification $notification): RedirectResponse
    {
        $isRead = ! $notification->is_read;
        $notification->update([
            'is_read' => $isRead,
            'read_at' => $isRead ? now() : null,
        ]);

        return back()->with('success', __('ui.updated_success'));
    }

    public function open(AdminNotification $notification): RedirectResponse
    {
        if (! $notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        if ($notification->link_url && str_starts_with($notification->link_url, '/')) {
            return redirect($notification->link_url);
        }

        return redirect()->route('notifications.index');
    }

    public function markAllRead(): RedirectResponse
    {
        AdminNotification::query()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', __('ui.updated_success'));
    }

    public function destroy(AdminNotification $notification): RedirectResponse
    {
        $notification->delete();

        return back()->with('success', __('ui.deleted_success'));
    }
}
