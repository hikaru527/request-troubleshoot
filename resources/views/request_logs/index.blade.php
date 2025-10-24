@extends('layout.admin')

@section('content')
<div class="container mt-4">
    <h3>🕓 Riwayat Perubahan Status Request</h3>
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>ID Request</th>
                <th>Status</th>
                <th>Diubah Oleh</th>
                <th>Catatan</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $i => $log)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $log->request->id ?? '-' }}</td>
                    <td>{{ ucfirst($log->status) }}</td>
                    <td>{{ $log->user->name ?? 'System' }}</td>
                    <td>{{ $log->note ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->changed_at)->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada riwayat</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
