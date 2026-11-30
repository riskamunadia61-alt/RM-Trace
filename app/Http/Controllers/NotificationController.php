<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Menampilkan daftar notifikasi pengguna.
     */
    public function index()
    {
        $user = Auth::user();

        $notifications = $user->shipmentNotifications()
            ->with('shipment')
            ->latest()
            ->paginate(10);

        $unreadCount = $user->shipmentNotifications()
            ->whereNull('read_at')
            ->count();

        $totalNotifications = $user->shipmentNotifications()
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount',
            'totalNotifications'
        ));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(Notification $notification)
    {
        $this->authorizeNotification($notification);

        if (!$notification->read_at) {
            $notification->update([
                'read_at' => now(),
            ]);
        }

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sudah dibaca.'
        );
    }

    /**
     * Menandai seluruh notifikasi pengguna sebagai sudah dibaca.
     */
    public function markAllAsRead()
    {
        Auth::user()->shipmentNotifications()
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sudah dibaca.'
        );
    }

    /**
     * Memastikan notifikasi merupakan milik pengguna yang login.
     */
    private function authorizeNotification(Notification $notification): void
    {
        abort_unless(
            $notification->user_id === Auth::id(),
            403,
            'Kamu tidak memiliki akses ke notifikasi ini.'
        );
    }
}
