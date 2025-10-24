@extends('layout.admin')

@section('content')
<h2 class="text-xl font-bold mb-4">Tambah User Baru</h2>

@if(session('success'))
<div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('admin.settings.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label class="block">Nama</label>
        <input type="text" name="name" class="border px-2 py-1 w-full" required>
    </div>
    <div>
        <label class="block">Email</label>
        <input type="email" name="email" class="border px-2 py-1 w-full" required>
    </div>
    <div>
        <label class="block">Password</label>
        <input type="password" name="password" class="border px-2 py-1 w-full" required>
    </div>
    <div>
        <label class="block">Role</label>
        <select name="role" class="border px-2 py-1 w-full">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
    </div>
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
</form>
@endsection
