<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NotificationController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var User $worker */
        $worker = $request->user();

        $notifications = $worker->notifications()
            ->latest()
            ->paginate(20)
            ->through(fn ($notification): array => [
                'id' => $notification->id,
                'type' => $notification->type,
                'data' => $notification->data,
                'read_at' => $notification->read_at,
                'created_at' => $notification->created_at,
            ]);

        return Inertia::render('Worker/Notifications/Index', [
            'notifications' => $notifications,
            'unreadCount' => $worker->unreadNotifications()->count(),
        ]);
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        /** @var User $worker */
        $worker = $request->user();

        $worker->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi worker telah ditandai sudah dibaca.');
    }
}
