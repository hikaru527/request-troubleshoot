<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Request as UserRequest;
use App\Models\RequestLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    // Download PDF Laporan Bulanan terbaru + gabungan data lama
    public function downloadMonthly(Request $request)
    {
        $month = $request->query('month', date('m'));
        $year  = $request->query('year', date('Y'));

        // Ambil semua request sesuai filter
        $requests = UserRequest::with(['user', 'logs'])->whereYear('created_at', $year)->whereMonth('created_at', $month)->get();

        // Transform data untuk PDF
        $data = $requests->map(function($req){
            // ambil log terakhir yang status Completed atau case_closed
            $caseLog = $req->logs
                ->whereIn('status', ['Completed','case_closed'])
                ->sortByDesc('changed_at')
                ->first();

            $caseClosedDate = $caseLog ? Carbon::parse($caseLog->changed_at)->format('d-m-Y H:i:s') : '-';

            return [
                'user' => $req->user->name,
                'category' => $req->category,
                'description' => $req->description,
                'status' => $req->status, // status terbaru
                'priority' => $req->priority,
                'date' => Carbon::parse($req->created_at)->format('d-m-Y'),
                'case_closed' => $caseClosedDate,
            ];
        });

        // Kirim ke view PDF
        return Pdf::loadView('reports.monthly', [
            'requests' => $data,
            'month' => $month,
            'year' => $year
        ])->download("Laporan_Request_{$month}_{$year}.pdf");
    }
}
