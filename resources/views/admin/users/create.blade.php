@extends('layouts.dashboard')

@section('title', 'Tambah User')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-800">
        ← Kembali
    </a>
    <h1 class="text-2xl font-bold">➕ Tambah User Baru</h1>
</div>

@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('admin.users.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow max-w-2xl">
    @csrf

    <div class="space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                Nama Lengkap *
            </label>
            <input type="text" name="name" id="name" value="{{ old('name') }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Email *
            </label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                Password *
            </label>
            <input type="password" name="password" id="password"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <div>
            <label for="role" class="block text-sm font-medium text-gray-700 mb-2">
                Role *
            </label>
            <select name="role" id="role"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                <option value="">Pilih Role</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="produksi" {{ old('role') == 'produksi' ? 'selected' : '' }}>Produksi</option>
                <option value="qc" {{ old('role') == 'qc' ? 'selected' : '' }}>QC</option>
            </select>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            Simpan
        </button>
        <a href="{{ route('admin.users.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition">
            Batal
        </a>
    </div>
</form>
@endsection
