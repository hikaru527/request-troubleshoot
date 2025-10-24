@extends('layout.admin')

@section('content')
    <h2 class="text-xl font-bold mb-4">Daftar User</h2>

    <!-- Tombol Tambah User -->
    <a href="{{ route('users.index', ['action' => 'create']) }}"
        class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block hover:bg-blue-600">Tambah User</a>

    <!-- Tabel Users -->
    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-gray-200">
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Nama</th>
                <th class="px-4 py-2">Email</th>
                <th class="px-4 py-2">Role</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $user->id }}</td>
                    <td class="px-4 py-2">{{ $user->name }}</td>
                    <td class="px-4 py-2">{{ $user->email }}</td>
                    <td class="px-4 py-2">{{ $user->role }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <a href="{{ route('users.index', ['action' => 'edit', 'id' => $user->id]) }}"
                            class="bg-yellow-400 px-3 py-1 rounded hover:bg-yellow-500 text-white">Edit</a>
                        <form method="POST" action="{{ route('users.destroy', $user->id) }}"
                            onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-500 px-3 py-1 rounded hover:bg-red-600 text-white">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Modal CRUD -->
    @if (request('action') == 'create' || request('action') == 'edit')
        @php
            $isEdit = request('action') == 'edit';
            $editUser = $isEdit ? \App\Models\User::find(request('id')) : null;
        @endphp

        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 w-96 relative">
                <h2 class="text-lg font-bold mb-4">
                    {{ $isEdit ? 'Edit User' : 'Tambah User' }}
                </h2>

                <form action="{{ $isEdit ? route('users.update', $editUser->id) : route('users.store') }}" method="POST">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="mb-2">
                        <label class="block mb-1">Nama</label>
                        <input type="text" name="name" class="w-full border rounded px-2 py-1"
                            value="{{ $isEdit ? $editUser->name : old('name') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="block mb-1">Email</label>
                        <input type="email" name="email" class="w-full border rounded px-2 py-1"
                            value="{{ $isEdit ? $editUser->email : old('email') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="block mb-1">Password</label>
                        <input type="password" name="password" class="w-full border rounded px-2 py-1"
                            {{ $isEdit ? '' : 'required' }}>
                        @if ($isEdit)
                            <p class="text-sm text-gray-500">Kosongkan jika tidak ingin mengubah password</p>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1">Role</label>
                        <select name="role" class="w-full border rounded px-2 py-1" required>
                            <option value="user" {{ $isEdit && $editUser->role == 'user' ? 'selected' : '' }}>User
                            </option>
                            <option value="admin" {{ $isEdit && $editUser->role == 'admin' ? 'selected' : '' }}>Admin
                            </option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('users.index') }}"
                            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</a>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
