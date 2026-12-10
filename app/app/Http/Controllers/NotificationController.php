<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        $query = Notification::query()
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('role_target', $user->role)
                    ->orWhere(function ($q2) {
                        $q2->whereNull('user_id')->whereNull('role_target');
                    });
            });

        if ($request->input('filter') === 'unread') {
            $query->where('is_read', false);
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $notifications = $query->orderBy('is_read')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('notifications.index', compact('notifications'));
    }

    public function markRead(Notification $notification): RedirectResponse
    {
        if (! $notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        if ($notification->action_url) {
            return redirect($notification->action_url);
        }

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead(): RedirectResponse
    {
        $user = auth()->user();

        Notification::query()
            ->where('is_read', false)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('role_target', $user->role)
                    ->orWhere(function ($q2) {
                        $q2->whereNull('user_id')->whereNull('role_target');
                    });
            })
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
