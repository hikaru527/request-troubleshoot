@extends('layout.user')

@section('content')
<div class="space-y-8">

    <!-- Logout -->
    <div class="flex justify-end mb-4">
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit"
                class="px-4 py-2 bg-purple-500 text-white rounded-lg shadow hover:bg-purple-600 hover:shadow-md transition duration-300">
                Logout
            </button>
        </form>
    </div>

    <!-- Mini Dashboard Requests Super Modern -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="userDashboard">
        @foreach ($requests as $req)
            <div class="bg-white/50 backdrop-blur-md p-5 rounded-xl shadow-lg transition transform hover:scale-105 hover:shadow-2xl duration-300 relative group">
                
                <!-- Avatar + User -->
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-12 h-12 rounded-full bg-purple-200 flex items-center justify-center font-bold text-purple-700 text-lg">
                        {{ strtoupper(substr($req->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">{{ $req->title }}</h3>
                        <p class="text-sm text-gray-500">{{ $req->user->name }}</p>
                    </div>
                </div>

                <!-- Badges -->
                <div class="flex flex-wrap gap-2 mb-2">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold 
                        {{ $req->status == 'Pending' ? 'bg-yellow-100 text-yellow-800' : ($req->status == 'In Progress' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}"
                        title="Status: {{ $req->status }}">
                        {{ $req->status }}
                    </span>
                    <span class="px-2 py-1 rounded-full text-xs font-semibold 
                        {{ $req->priority == 'High' ? 'bg-red-100 text-red-800' : ($req->priority == 'Medium' ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800') }}"
                        title="Prioritas: {{ $req->priority }}">
                        {{ $req->priority }}
                    </span>
                </div>

                <!-- Tooltip info tambahan -->
                <div class="text-sm text-gray-600">
                    <p title="Kategori: {{ $req->category }}">Kategori: <span class="font-semibold">{{ $req->category }}</span></p>
                    <p title="Tanggal Request: {{ $req->created_at->format('d-m-Y H:i') }}">Tanggal: <span class="font-semibold">{{ $req->created_at->format('d-m-Y') }}</span></p>
                    <p title="Deskripsi: {{ $req->description }}">Deskripsi: <span class="font-semibold">{{ Str::limit($req->description, 50) }}</span></p>
                </div>

                <!-- Hover overlay untuk full info -->
                <div class="absolute inset-0 bg-white/80 p-4 rounded-xl opacity-0 group-hover:opacity-100 transition duration-300 overflow-auto">
                    <h4 class="font-bold text-purple-700 mb-2">Detail Request</h4>
                    <p><strong>User:</strong> {{ $req->user->name }} ({{ $req->user->email }})</p>
                    <p><strong>Judul:</strong> {{ $req->title }}</p>
                    <p><strong>Kategori:</strong> {{ $req->category }}</p>
                    <p><strong>Status:</strong> {{ $req->status }}</p>
                    <p><strong>Prioritas:</strong> {{ $req->priority }}</p>
                    <p><strong>Tanggal:</strong> {{ $req->created_at->format('d-m-Y H:i') }}</p>
                    <p><strong>Deskripsi:</strong> {{ $req->description }}</p>
                </div>

            </div>
        @endforeach
    </div>

    <!-- Form Request -->
    <div class="bg-white/50 backdrop-blur-md p-8 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-6 text-purple-700 text-center">Request Troubleshoot</h2>
        <form action="{{ route('user.request.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <input type="text" name="title" placeholder="Judul Request" 
                class="p-3 rounded-lg border w-full focus:outline-none focus:ring-2 focus:ring-purple-400 transition duration-300" required>

            <select name="category" 
                class="p-3 rounded-lg border w-full focus:outline-none focus:ring-2 focus:ring-purple-400 transition duration-300" required>
                <option value="">Pilih Kategori Troubleshoot</option>
                <option value="Software">Software</option>
                <option value="Hardware">Hardware</option>
                <option value="Network">Network</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            <textarea name="description" placeholder="Deskripsi masalah" 
                class="p-3 rounded-lg border w-full focus:outline-none focus:ring-2 focus:ring-purple-400 transition duration-300" required></textarea>

            <select name="priority" 
                class="p-3 rounded-lg border w-full focus:outline-none focus:ring-2 focus:ring-purple-400 transition duration-300" required>
                <option value="Low">Low Priority</option>
                <option value="Medium">Medium Priority</option>
                <option value="High">High Priority</option>
            </select>

            <button type="submit"
                class="bg-purple-500 text-white p-3 rounded-lg hover:bg-purple-600 shadow hover:shadow-md transition duration-300">
                Submit
            </button>
        </form>
    </div>

</div>
@endsection
