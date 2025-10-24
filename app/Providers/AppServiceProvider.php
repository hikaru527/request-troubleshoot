<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Notification;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // View composer untuk layout.admin
        View::composer('layout.admin', function ($view) {
            $notifications = Notification::latest()->take(10)->get();
            $unreadCount = Notification::where('is_read', false)->count();

            $view->with(compact('notifications', 'unreadCount'));
        });
    }
}
