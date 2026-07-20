@extends('layouts.dashboard')

@section('title', 'Manage Projects')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">📁 Manage Projects</h1>
    <a href="{{ route('admin.projects.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Tambah Project
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left py-3 px-4 text-sm font-semibold">Project Code</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Project Name</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Client</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Status</th>
                <th class="text-center py-3 px-4 text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $project)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4 text-sm font-medium">{{ $project->project_code }}</td>
                <td class="py-3 px-4 text-sm">{{ $project->project_name }}</td>
                <td class="py-3 px-4 text-sm">{{ $project->client_name }}</td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 rounded text-xs font-semibold
                        {{ $project->status == 'active' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $project->status == 'on_hold' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $project->status == 'completed' ? 'bg-blue-100 text-blue-800' : '' }}">
                        {{ ucfirst($project->status) }}
                    </span>
                </td>
                <td class="py-3 px-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="{{ route('admin.projects.edit', $project) }}"
                           class="text-yellow-600 hover:text-yellow-800 text-sm">Edit</a>
                        <form action="{{ route('admin.projects.destroy', $project) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Yakin hapus project {{ $project->project_name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-8 text-gray-500">Belum ada project</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $projects->links() }}
</div>
@endsection
