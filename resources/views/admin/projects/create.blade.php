@extends('layouts.dashboard')

@section('title', 'Tambah Project')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.projects.index') }}" class="text-gray-600 hover:text-gray-800">
        ← Kembali
    </a>
    <h1 class="text-2xl font-bold">➕ Tambah Project Baru</h1>
</div>

@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('admin.projects.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow max-w-2xl">
    @csrf

    <div class="space-y-4">
        <div>
            <label for="project_code" class="block text-sm font-medium text-gray-700 mb-2">
                Project Code *
            </label>
            <input type="text" name="project_code" id="project_code" value="{{ old('project_code') }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="PRJ-2026-001" required>
        </div>

        <div>
            <label for="project_name" class="block text-sm font-medium text-gray-700 mb-2">
                Project Name *
            </label>
            <input type="text" name="project_name" id="project_name" value="{{ old('project_name') }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <div>
            <label for="client_name" class="block text-sm font-medium text-gray-700 mb-2">
                Client Name *
            </label>
            <input type="text" name="client_name" id="client_name" value="{{ old('client_name') }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required>
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                Status *
            </label>
            <select name="status" id="status"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="on_hold" {{ old('status') == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            Simpan
        </button>
        <a href="{{ route('admin.projects.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition">
            Batal
        </a>
    </div>
</form>
@endsection
