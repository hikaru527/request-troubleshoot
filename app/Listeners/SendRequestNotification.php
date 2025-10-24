<?php

namespace App\Listeners;

use App\Events\RequestCreated;
use App\Models\Notification;
use App\Models\User;

class SendRequestNotification
{
    public function handle(RequestCreated $event)
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'Permintaan Troubleshoot Baru',
                'message' => 'Ada request baru dari user ' . $event->request->user->name,
                'type' => 'request',
                'is_read' => false,
            ]);
        }
    }
}
