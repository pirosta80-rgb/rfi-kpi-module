@extends('layouts.dashboard')

@section('title', 'Manage SLA / Inspection Sequences')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">⚙️ Manage SLA / Inspection Sequences</h1>
    <a href="{{ route('admin.sequences.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Tambah Sequence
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

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left py-3 px-4 text-sm font-semibold">Category</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Sub Category</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Activity</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Unit</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Prep</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Check</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Total</th>
                <th class="text-center py-3 px-4 text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sequences as $seq)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4 text-sm">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $seq->main_category == 'Piping' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                        {{ $seq->main_category }}
                    </span>
                </td>
                <td class="py-3 px-4 text-sm">{{ $seq->sub_category }}</td>
                <td class="py-3 px-4 text-sm">{{ $seq->activity }}</td>
                <td class="py-3 px-4 text-sm">{{ $seq->unit }}</td>
                <td class="py-3 px-4 text-sm">{{ $seq->preparation_minutes }}</td>
                <td class="py-3 px-4 text-sm">{{ $seq->item_check_minutes }}</td>
                <td class="py-3 px-4 text-sm font-bold">
                    {{ $seq->preparation_minutes + $seq->item_check_minutes }}
                </td>
                <td class="py-3 px-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="{{ route('admin.sequences.edit', $seq) }}"
                           class="text-yellow-600 hover:text-yellow-800 text-sm">Edit</a>
                        <form action="{{ route('admin.sequences.destroy', $seq) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Yakin hapus sequence ini?')">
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
                <td colspan="8" class="text-center py-8 text-gray-500">Belum ada sequence</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $sequences->links() }}
</div>
@endsection
