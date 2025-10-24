<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\RequestLogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\AdminUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ---------------- DEFAULT ----------------
Route::get('/', fn() => redirect()->route('login'));

// ================= AUTH =================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= ADMIN =================
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // ---------------- Notifikasi ----------------
    Route::get('/admin/notifications', [NotificationController::class, 'index'])->name('admin.notifications');
    Route::post('/admin/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('admin.notifications.markAllRead');
    Route::post('/admin/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('admin.notifications.read');

    // ---------------- Request Log ----------------
    Route::get('/admin/request-log', [RequestLogController::class, 'index'])->name('admin.requestlog');

    // ---------------- Laporan Bulanan ----------------
    Route::get('/admin/reports/monthly', [ReportController::class, 'monthly'])->name('admin.reports.monthly');
    Route::get('/admin/reports/monthly/download', [ReportController::class, 'downloadMonthly'])->name('reports.monthly.download');

    // ---------------- Update Status Request (AJAX) ----------------
    Route::post('/admin/request/{id}/status', [RequestController::class, 'updateStatus'])->name('admin.request.updateStatus');

    // ---------------- Latest Requests via AJAX ----------------
    Route::get('/admin/requests/latest', [RequestController::class, 'latest'])->name('admin.requests.latest');

    // ---------------- User Management / CRUD ----------------
    Route::resource('users', AdminUserController::class);
});

// ================= USER =================
Route::middleware(['auth', 'user'])->group(function () {

    // Dashboard user
    Route::get('/user/dashboard', [RequestController::class, 'userDashboard'])->name('user.dashboard');

    // Submit request baru
    Route::post('/user/request/store', [RequestController::class, 'store'])->name('user.request.store');

    // Lihat detail request user
    Route::get('/user/request/{id}', [RequestController::class, 'show'])->name('user.request.show');
});
