<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js untuk dropdown -->
    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        .neon-hover:hover {
            box-shadow: 0 0 10px rgba(147, 51, 234, 0.5),
                        0 0 20px rgba(147, 51, 234, 0.3);
            transform: translateY(-2px);
            transition: all 0.2s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-100 flex">

<!-- Sidebar -->
<aside class="w-64 h-screen bg-white/20 backdrop-blur-md shadow-lg p-4 flex flex-col justify-between">
    <div>
        <h1 class="text-xl font-bold mb-8 text-purple-700 neon-hover transition duration-300">
            Admin Panel
        </h1>

        <nav class="flex flex-col gap-3 p-4 bg-white/20 backdrop-blur-md rounded-xl shadow-lg">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-purple-500 neon-hover transition duration-300">Dashboard</a>
            <a href="{{ route('users.index') }}" class="hover:text-purple-500 neon-hover transition duration-300">Users</a>
        </nav>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="flex justify-center mt-6">
        @csrf
        <button type="submit"
            class="px-6 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 neon-hover transition duration-300">
            Logout
        </button>
    </form>
</aside>

<!-- Main content -->
<main class="flex-1 p-8">
    <header class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-700">Dashboard Admin</h2>

        <!-- Notifikasi -->
        @php
            $unreadCount = \App\Models\Notification::where('is_read', false)->count();
            $latestNotifications = \App\Models\Notification::latest()->take(5)->get();
        @endphp

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="relative text-gray-800 hover:text-gray-600">
                <!-- ikon lonceng -->
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>

                @if($unreadCount > 0)
                    <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 bg-red-600 rounded-full">
                        {{ $unreadCount }}
                    </span>
                @endif
            </button>

            <!-- Dropdown notifikasi -->
            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-96 bg-white border rounded shadow-lg z-50">
                <div class="p-2 max-h-80 overflow-y-auto">
                    @forelse($latestNotifications as $notif)
                        <div class="border-b py-2 px-2 text-sm">
                            <strong>{{ $notif->title }}</strong>
                            <p>{{ $notif->message }}</p>
                            <small class="text-gray-400">{{ $notif->created_at->diffForHumans() }}</small>
                            <form method="POST" action="{{ route('admin.notifications.read', $notif->id) }}">
                                @csrf
                                <button type="submit" class="text-xs text-blue-500 hover:underline mt-1">Tandai Baca</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm text-center py-2">Tidak ada notifikasi</p>
                    @endforelse

                    <form method="POST" action="{{ route('admin.notifications.markAllRead') }}" class="mt-2 px-2">
                        @csrf
                        <button type="submit" class="w-full bg-purple-500 text-white py-1 rounded hover:bg-purple-600">Tandai Semua Baca</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <section>
        @yield('content')
    </section>
</main>

<!-- Tambahkan section script agar halaman anak bisa sisipkan JS -->
@yield('scripts')

</body>
</html>
