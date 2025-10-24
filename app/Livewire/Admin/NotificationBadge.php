<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Notification;

class NotificationBadge extends Component
{
    public $unreadCount;
    public $latestNotifications = [];

    public function mount()
    {
        $this->updateNotifications();
    }

    public function updateNotifications()
    {
        $this->unreadCount = Notification::where('is_read', false)->count();
        $this->latestNotifications = Notification::latest()->take(10)->get();
    }

    public function markAllRead()
    {
        Notification::where('is_read', false)->update(['is_read' => true]);
        $this->updateNotifications();
    }

    public function render()
    {
        return view('livewire.admin.notification-badge');
    }
}
