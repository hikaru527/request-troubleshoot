<div class="relative">
    <button id="notifToggle" class="relative text-gray-800 hover:text-gray-600">
        <svg class="w-6 h-6 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        @php
            $unreadCount = $notifications->where('is_read', false)->count();
        @endphp
        @if($unreadCount > 0)
            <span id="notifCount" 
                  class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full">
                  {{ $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown notifikasi -->
    <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-96 bg-white border rounded shadow-lg z-50 max-h-96 overflow-y-auto">
        <div class="p-2">
            @forelse($notifications as $notif)
                <div class="border-b py-2 px-2 text-sm">
                    <div class="flex justify-between items-start">
                        <div>
                            <strong>{{ $notif->title }}</strong>
                            <span class="text-gray-400 text-xs block">{{ $notif->created_at->diffForHumans() }}</span>
                        </div>
                        <button type="button" class="ml-2 text-xs text-blue-500 hover:underline toggle-detail-btn">Detail</button>
                    </div>
                    <div class="notif-detail mt-1 text-gray-700 text-xs hidden">
                        {{ $notif->message }}
                        <form method="POST" action="{{ route('admin.notifications.read', $notif->id) }}">
                            @csrf
                            <button type="submit" class="mt-1 text-green-500 text-xs hover:underline">Tandai Baca</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-sm text-center py-2">Tidak ada notifikasi</p>
            @endforelse
        </div>
        <form method="POST" action="{{ route('admin.notifications.markAllRead') }}" class="p-2">
            @csrf
            <button type="submit" class="w-full text-center text-blue-600 hover:underline text-sm">Tandai Semua Dibaca</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const toggleBtn = document.getElementById('notifToggle');
    const dropdown = document.getElementById('notifDropdown');

    // Toggle dropdown
    toggleBtn.addEventListener('click', function(){
        dropdown.classList.toggle('hidden');
    });

    // Toggle detail tiap notifikasi
    document.querySelectorAll('.toggle-detail-btn').forEach(btn=>{
        btn.addEventListener('click', function(){
            const detail = this.closest('div.border-b').querySelector('.notif-detail');
            detail.classList.toggle('hidden');
        });
    });
});
</script>
