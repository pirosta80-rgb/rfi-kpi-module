@extends('layouts.dashboard')

@section('title', 'Daftar RFI Saya')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">📋 Daftar RFI Saya</h1>
    <a href="{{ route('produksi.rfi.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Buat RFI Baru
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
                <th class="text-left py-3 px-4 text-sm font-semibold">No RFI</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Project</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Kategori</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Unit</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Status</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">Hasil</th>
                <th class="text-left py-3 px-4 text-sm font-semibold">SLA</th>
                <th class="text-center py-3 px-4 text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rfis as $rfi)
            <tr class="border-b hover:bg-gray-50">
                <td class="py-3 px-4 text-sm font-medium">{{ $rfi->rfi_number }}</td>
                <td class="py-3 px-4 text-sm">{{ $rfi->project->project_name ?? '-' }}</td>
                <td class="py-3 px-4 text-sm">{{ $rfi->sequence->main_category ?? '-' }}</td>
                <td class="py-3 px-4 text-sm">{{ $rfi->total_unit }}</td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 rounded text-xs font-semibold
                        {{ $rfi->status == 'Queued' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $rfi->status == 'In-Progress' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $rfi->status == 'Closed' ? 'bg-green-100 text-green-800' : '' }}">
                        {{ $rfi->status }}
                    </span>
                </td>
                <td class="py-3 px-4">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $rfi->inspection_result == 'Good' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $rfi->inspection_result == 'Not Good' ? 'bg-red-100 text-red-800' : '' }}
                        {{ $rfi->inspection_result == 'Pending' ? 'bg-gray-100 text-gray-800' : '' }}">
                        {{ $rfi->inspection_result }}
                    </span>
                </td>
                <td class="py-3 px-4">
                    @if($rfi->sla_status)
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            {{ $rfi->sla_status == 'On Target' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $rfi->sla_status }}
                        </span>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
                <td class="py-3 px-4 text-center">
                    <div class="flex justify-center gap-2">
                        <a href="{{ route('produksi.rfi.show', $rfi) }}"
                           class="text-blue-600 hover:text-blue-800 text-sm">Detail</a>

                        @if($rfi->status == 'Queued')
                            <a href="{{ route('produksi.rfi.edit', $rfi) }}"
                               class="text-yellow-600 hover:text-yellow-800 text-sm">Edit</a>

                            <form action="{{ route('produksi.rfi.destroy', $rfi) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Yakin hapus RFI {{ $rfi->rfi_number }}?')">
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
                <td colspan="8" class="text-center py-8 text-gray-500">
                    Belum ada RFI. <a href="{{ route('produksi.rfi.create') }}" class="text-blue-600 hover:underline">Buat RFI pertama</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $rfis->links() }}
</div>
@endsection
