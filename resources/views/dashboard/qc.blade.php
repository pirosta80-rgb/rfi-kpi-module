@extends('layouts.dashboard')

@section('title', 'QC Dashboard')

@section('content')
<!-- Tambahkan Tombol Aksi Cepat -->
<div class="flex flex-wrap gap-3 mb-6">
    <a href="#" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
        <span>📥</span> Ambil RFI dari Antrian
    </a>
    <a href="#" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition flex items-center gap-2">
        <span>📋</span> Lihat Semua RFI
    </a>
</div>

<!-- Statistik Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-yellow-100 p-6 rounded-lg shadow">
        <h3 class="text-yellow-700 text-sm">Antrian (Queued)</h3>
        <p class="text-3xl font-bold">{{ $queued ?? 0 }}</p>
    </div>
    <div class="bg-blue-100 p-6 rounded-lg shadow">
        <h3 class="text-blue-700 text-sm">Sedang Dikerjakan</h3>
        <p class="text-3xl font-bold">{{ $in_progress ?? 0 }}</p>
    </div>
    <div class="bg-green-100 p-6 rounded-lg shadow">
        <h3 class="text-green-700 text-sm">Selesai (Closed)</h3>
        <p class="text-3xl font-bold">{{ $total_closed ?? 0 }}</p>
    </div>
    <div class="bg-purple-100 p-6 rounded-lg shadow">
        <h3 class="text-purple-700 text-sm">Inspeksi Saya</h3>
        <p class="text-3xl font-bold">{{ $my_inspections ?? 0 }}</p>
    </div>
</div>

<!-- SLA Performance & FTR -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="font-bold mb-4">📊 SLA Performance QC</h3>
        <div class="flex justify-around">
            <div class="text-center">
                <p class="text-green-600 font-semibold">On Target</p>
                <p class="text-3xl font-bold text-green-600">{{ $on_target ?? 0 }}</p>
            </div>
            <div class="text-center">
                <p class="text-red-600 font-semibold">Off Target</p>
                <p class="text-3xl font-bold text-red-600">{{ $off_target ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="font-bold mb-4">📈 Statistik</h3>
        <div class="grid grid-cols-2 gap-2">
            <div class="bg-gray-50 p-3 rounded">
                <p class="text-sm text-gray-600">FTR (First Time Right)</p>
                <p class="text-xl font-bold">{{ $ftr_percentage ?? 0 }}%</p>
            </div>
            <div class="bg-gray-50 p-3 rounded">
                <p class="text-sm text-gray-600">Re-inspection</p>
                <p class="text-xl font-bold">{{ $reinspection_count ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Tabel RFI Terbaru -->
<div class="bg-white p-6 rounded-lg shadow">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold">📋 RFI Terbaru</h3>
        <a href="#" class="text-blue-600 hover:underline text-sm">Lihat Semua →</a>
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
                        @if($rfi->status == 'Queued')
                            <button class="bg-blue-600 text-white px-3 py-1 rounded text-xs hover:bg-blue-700">
                                Ambil
                            </button>
                        @elseif($rfi->status == 'In-Progress')
                            <button class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">
                                Selesaikan
                            </button>
                        @else
                            <span class="text-gray-400 text-sm">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">Belum ada RFI</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
