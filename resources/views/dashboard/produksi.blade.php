@extends('layouts.dashboard')

@section('title', 'Produksi Dashboard')

@section('content')
<!-- Tambahkan Tombol Aksi Cepat -->
<div class="flex flex-wrap gap-3 mb-6">
    <a href="{{ route('produksi.rfi.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
        <span>➕</span> Buat RFI Baru
    </a>
    <a href="{{ route('produksi.rfi.index') }}"
       class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition flex items-center gap-2">
        <span>📋</span> Lihat Semua RFI
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm">Total RFI Saya</h3>
        <p class="text-3xl font-bold">{{ $my_rfis ?? 0 }}</p>
    </div>
    <div class="bg-yellow-100 p-6 rounded-lg shadow">
        <h3 class="text-yellow-700 text-sm">⏳ Queued</h3>
        <p class="text-3xl font-bold">{{ $queued ?? 0 }}</p>
    </div>
    <div class="bg-blue-100 p-6 rounded-lg shadow">
        <h3 class="text-blue-700 text-sm">🔄 In Progress</h3>
        <p class="text-3xl font-bold">{{ $in_progress ?? 0 }}</p>
    </div>
    <div class="bg-green-100 p-6 rounded-lg shadow">
        <h3 class="text-green-700 text-sm">✅ Closed</h3>
        <p class="text-3xl font-bold">{{ $closed ?? 0 }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="font-bold mb-4">📊 Statistik RFI Saya</h3>
        <div class="space-y-2">
            <div class="flex justify-between">
                <span>Total RFI</span>
                <span class="font-bold">{{ $my_rfis ?? 0 }}</span>
            </div>
            <div class="flex justify-between">
                <span>Menunggu (Queued)</span>
                <span class="font-bold text-yellow-600">{{ $queued ?? 0 }}</span>
            </div>
            <div class="flex justify-between">
                <span>Dikerjakan QC</span>
                <span class="font-bold text-blue-600">{{ $in_progress ?? 0 }}</span>
            </div>
            <div class="flex justify-between">
                <span>Selesai</span>
                <span class="font-bold text-green-600">{{ $closed ?? 0 }}</span>
            </div>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="font-bold mb-4">📈 Hasil Inspeksi</h3>
        <div class="space-y-2">
            <div class="flex justify-between">
                <span>✅ Good</span>
                <span class="font-bold text-green-600">{{ $good_count ?? 0 }}</span>
            </div>
            <div class="flex justify-between">
                <span>❌ Not Good</span>
                <span class="font-bold text-red-600">{{ $not_good_count ?? 0 }}</span>
            </div>
            <div class="flex justify-between">
                <span>⏳ Pending</span>
                <span class="font-bold text-gray-600">{{ $pending_count ?? 0 }}</span>
            </div>
            <div class="flex justify-between border-t pt-2 mt-2">
                <span class="font-semibold">FTR Rate</span>
                <span class="font-bold text-blue-600">{{ $ftr_rate ?? 0 }}%</span>
            </div>
        </div>
    </div>
</div>

<div class="bg-white p-6 rounded-lg shadow">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold">📋 RFI Terbaru Saya</h3>
        <a href="{{ route('produksi.rfi.create') }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition">
            + Buat RFI
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="text-left py-2 px-3 text-sm">No RFI</th>
                    <th class="text-left py-2 px-3 text-sm">Project</th>
                    <th class="text-left py-2 px-3 text-sm">Status</th>
                    <th class="text-left py-2 px-3 text-sm">Result</th>
                    <th class="text-left py-2 px-3 text-sm">SLA</th>
                    <th class="text-left py-2 px-3 text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent_rfis ?? [] as $rfi)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-2 px-3 text-sm font-medium">{{ $rfi->rfi_number }}</td>
                    <td class="py-2 px-3 text-sm">{{ $rfi->project->project_name ?? '-' }}</td>
                    <td class="py-2 px-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            {{ $rfi->status == 'Queued' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $rfi->status == 'In-Progress' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $rfi->status == 'Closed' ? 'bg-green-100 text-green-800' : '' }}">
                            {{ $rfi->status }}
                        </span>
                    </td>
                    <td class="py-2 px-3 text-sm">
                        <span class="px-2 py-1 rounded text-xs
                            {{ $rfi->inspection_result == 'Good' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $rfi->inspection_result == 'Not Good' ? 'bg-red-100 text-red-800' : '' }}
                            {{ $rfi->inspection_result == 'Pending' ? 'bg-gray-100 text-gray-800' : '' }}">
                            {{ $rfi->inspection_result }}
                        </span>
                    </td>
                    <td class="py-2 px-3">
                        @if($rfi->sla_status)
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                {{ $rfi->sla_status == 'On Target' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $rfi->sla_status }}
                            </span>
                        @else
                            <span class="text-gray-400 text-sm">-</span>
                        @endif
                    </td>
                    <td class="py-2 px-3">
                        <a href="{{ route('produksi.rfi.show', $rfi) }}" class="text-blue-600 hover:underline text-sm">
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">
                        Belum ada RFI.
                        <a href="{{ route('produksi.rfi.create') }}" class="text-blue-600 hover:underline">
                            Buat RFI pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
