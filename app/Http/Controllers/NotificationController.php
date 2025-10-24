<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    // Ambil semua notifikasi terbaru
    public function index()
    {
        $notifications = Notification::latest()->take(10)->get(); // ambil 10 terbaru
        return view('admin.notifications.index', compact('notifications'));
    }

    // Tandai satu notifikasi sebagai sudah dibaca
    public function markAsRead($id)
    {
        $notif = Notification::findOrFail($id);
        $notif->update(['is_read' => true]);
        return redirect()->back();
    }

    // Tandai semua notifikasi sebagai sudah dibaca
    public function markAllRead()
    {
        Notification::where('is_read', false)->update(['is_read' => true]);
        return redirect()->back();
    }
}
