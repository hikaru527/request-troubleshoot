<?php

namespace App\Http\Controllers;

use App\Models\RequestLog;

class RequestLogController extends Controller
{
    public function index()
    {
        // Ambil semua logs dengan relasi request dan user yang mengubah status
        $logs = RequestLog::with('request.user', 'user')->latest()->get();
        
        return view('admin.requestlog.index', compact('logs'));
    }
}
