<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Request as UserRequest;
use App\Models\RequestLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Notification;

class RequestController extends Controller
{
    public function userDashboard()
    {
        $user = Auth::user();

        $requests = UserRequest::with(['logs' => function ($q) {
            $q->orderBy('changed_at', 'desc');
        }])
        ->where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get();

        return view('user.dashboard', compact('requests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string',
            'description' => 'required|string',
            'priority'    => 'required|string',
        ]);

        try {
            $userRequest = UserRequest::create([
                'user_id'     => Auth::id(),
                'title'       => $validated['title'],
                'category'    => $validated['category'],
                'description' => $validated['description'],
                'status'      => 'Pending',
                'priority'    => $validated['priority'],
            ]);

            Notification::create([
                'user_id' => 1,
                'title'   => 'Request Baru',
                'message' => "Request baru dari " . Auth::user()->name . ": " . $userRequest->title,
                'type'    => 'info',
                'is_read' => false,
            ]);

            return redirect()->back()->with('success', 'Request berhasil dikirim!');
        } catch (\Exception $e) {
            return redirect()->back()->with('failed', 'Terjadi kesalahan saat submit request!');
        }
    }

    public function adminDashboard(Request $request)
    {
        $month = $request->query('month', date('m'));
        $year  = $request->query('year', date('Y'));

        $requests = UserRequest::with(['user', 'logs' => function ($q) {
            $q->orderBy('changed_at', 'desc');
        }])
        ->whereYear('created_at', $year)
        ->whereMonth('created_at', $month)
        ->orderBy('created_at', 'desc')
        ->get();

        return view('admin.dashboard', compact('requests', 'month', 'year'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:50',
            'note'   => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $req = UserRequest::findOrFail($id);
            $rawStatus = strtolower(trim($request->status));

            $normalizedStatus = match ($rawStatus) {
                'pending' => 'Pending',
                'in progress', 'in_progress' => 'In Progress',
                'completed', 'complete', 'done' => 'Completed',
                'rejected' => 'Rejected',
                default => ucfirst($rawStatus),
            };

            $req->status = $normalizedStatus;
            $req->save();

            RequestLog::create([
                'request_id' => $req->id,
                'changed_by' => Auth::id(),
                'status'     => $normalizedStatus,
                'note'       => $request->note ?? "Status changed to {$normalizedStatus}",
                'changed_at' => now(),
            ]);

            $caseClosed = null;

            if ($normalizedStatus === 'Completed') {
                $closeLog = RequestLog::create([
                    'request_id' => $req->id,
                    'changed_by' => Auth::id(),
                    'status'     => 'case_closed',
                    'note'       => 'Case closed automatically after completion.',
                    'changed_at' => now(),
                ]);

                $caseClosed = [
                    'user' => Auth::user()->name,
                    'changed_at' => $closeLog->changed_at->format('d-m-Y H:i'),
                ];
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'status' => $normalizedStatus,
                'message' => "Status updated to {$normalizedStatus}",
                'case_closed' => $caseClosed,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
