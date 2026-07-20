@extends('layouts.dashboard')

@section('title', 'Manage Users')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">👥 Manage Users</h1>
    <a href="{{ route('admin.users.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Tambah User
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
                <th class="text-left py-3 px-4 text-sm font-semibold">Nama</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Email</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Role</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Dibuat</th>
                <th class="text-center py-3 px-4 text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4 text-sm">{{ $user->name }}</td>
                <td class="py-3 px-4 text-sm">{{ $user->email }}</td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 rounded text-xs font-semibold
                        {{ $user->role == 'admin' ? 'bg-red-100 text-red-800' : '' }}
                        {{ $user->role == 'produksi' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $user->role == 'qc' ? 'bg-green-100 text-green-800' : '' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td class="py-3 px-4 text-sm">{{ $user->created_at->format('d/m/Y') }}</td>
                <td class="py-3 px-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="text-yellow-600 hover:text-yellow-800 text-sm">Edit</a>
                        @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-8 text-gray-500">Belum ada user</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
