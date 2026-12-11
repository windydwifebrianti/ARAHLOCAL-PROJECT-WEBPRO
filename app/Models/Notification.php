<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Mengambil notifikasi milik Traveler yang login.
     */
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $notifications = Notification::where('user_id', $userId)
            ->latest()
            ->limit(10)
            ->get();

        $unreadCount = Notification::where('user_id', $userId)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'notifications' => $notifications->map(function ($notification) {

                return [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'action_url' => $notification->action_url,
                    'is_read' => $notification->read_at !== null,
                    'created_at' => $notification->created_at?->diffForHumans(),
                ];

            }),

            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Menandai satu notifikasi sebagai dibaca.
     */
    public function markRead(Request $request, int $notification)
    {
        $item = Notification::where('user_id', $request->user()->id)
            ->findOrFail($notification);

        $item->update([
            'read_at' => now(),
        ]);

        return response()->json([
            'message' => 'Notifikasi berhasil ditandai sebagai dibaca.',
        ]);
    }

    /**
     * Menandai seluruh notifikasi sebagai dibaca.
     */
    public function markAllRead(Request $request)
    {
        Notification::where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return response()->json([
            'message' => 'Seluruh notifikasi berhasil dibaca.',
        ]);
    }
}
