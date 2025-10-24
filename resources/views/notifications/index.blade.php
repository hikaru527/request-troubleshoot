@extends('layout.admin')

@section('content')
<div class="container mt-4">
    <h3>📩 Notifikasi Baru</h3>
    <div class="list-group mt-3">
        @forelse($notifications as $notif)
            <div class="list-group-item d-flex justify-content-between align-items-center {{ $notif->is_read ? 'bg-light' : 'bg-warning-subtle' }}">
                <div>
                    <strong>{{ $notif->title }}</strong>
                    <p class="mb-1">{{ $notif->message }}</p>
                    <small>{{ $notif->created_at->diffForHumans() }}</small>
                </div>
                <form method="POST" action="{{ route('admin.notifications.read', $notif->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-success">Tandai Baca</button>
                </form>
            </div>
        @empty
            <p class="text-muted">Belum ada notifikasi.</p>
        @endforelse
    </div>
</div>
@endsection
