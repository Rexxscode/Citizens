<?php

namespace App\Http\Controllers\Manager;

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
        /** @var User $manager */
        $manager = $request->user();

        $notifications = $manager->notifications()
            ->latest()
            ->paginate(20)
            ->through(fn ($notification): array => [
                'id' => $notification->id,
                'type' => $notification->type,
                'data' => $notification->data,
                'read_at' => $notification->read_at,
                'created_at' => $notification->created_at,
            ]);

        return Inertia::render('Manager/Notifications/Index', [
            'notifications' => $notifications,
            'unreadCount' => $manager->unreadNotifications()->count(),
        ]);
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        /** @var User $manager */
        $manager = $request->user();

        $manager->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi manager telah ditandai sudah dibaca.');
    }
}
