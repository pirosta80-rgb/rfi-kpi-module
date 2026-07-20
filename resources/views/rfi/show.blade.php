@extends('layouts.dashboard')

@section('title', 'Detail RFI')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('produksi.rfi.index') }}" class="text-gray-600 hover:text-gray-800">
        ← Kembali
    </a>
    <h1 class="text-2xl font-bold">📄 Detail RFI: {{ $rfi->rfi_number }}</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Informasi RFI -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="font-bold text-lg mb-4">Informasi RFI</h3>
        <table class="w-full">
            <tr class="border-b">
                <td class="py-2 text-gray-600">No RFI</td>
                <td class="py-2 font-medium">{{ $rfi->rfi_number }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-2 text-gray-600">Project</td>
                <td class="py-2">{{ $rfi->project->project_name ?? '-' }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-2 text-gray-600">Kategori</td>
                <td class="py-2">{{ $rfi->sequence->main_category ?? '-' }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-2 text-gray-600">Sub Kategori</td>
                <td class="py-2">{{ $rfi->sequence->sub_category ?? '-' }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-2 text-gray-600">Aktivitas</td>
                <td class="py-2">{{ $rfi->sequence->activity ?? '-' }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-2 text-gray-600">Jumlah Unit</td>
                <td class="py-2">{{ $rfi->total_unit }}</td>
            </tr>
            <tr class="border-b">
                <td class="py-2 text-gray-600">Status</td>
                <td class="py-2">
                    <span class="px-2 py-1 rounded text-sm font-semibold
                        {{ $rfi->status == 'Queued' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $rfi->status == 'In-Progress' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $rfi->status == 'Closed' ? 'bg-green-100 text-green-800' : '' }}">
                        {{ $rfi->status }}
                    </span>
                </td>
            </tr>
            <tr class="border-b">
                <td class="py-2 text-gray-600">Hasil Inspeksi</td>
                <td class="py-2">
                    <span class="px-2 py-1 rounded text-sm
                        {{ $rfi->inspection_result == 'Good' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $rfi->inspection_result == 'Not Good' ? 'bg-red-100 text-red-800' : '' }}
                        {{ $rfi->inspection_result == 'Pending' ? 'bg-gray-100 text-gray-800' : '' }}">
                        {{ $rfi->inspection_result }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="py-2 text-gray-600">Re-inspeksi</td>
                <td class="py-2">{{ $rfi->is_reinspection ? 'Ya' : 'Tidak' }}</td>
            </tr>
        </table>
    </div>

    <!-- Informasi Waktu & SLA -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="font-bold text-lg mb-4">⏱️ Waktu & SLA</h3>
        <table class="w-full">
            <tr class="border-b">
                <td class="py-2 text-gray-600">Target Persiapan</td>
                <td class="py-2">{{ $rfi->snap_prep_minutes }} menit</td>
            </tr>
            <tr class="border-b">
                <td class="py-2 text-gray-600">Target Pengecekan</td>
                <td class="py-2">{{ $rfi->snap_check_minutes }} menit</td>
            </tr>
            <tr class="border-b">
                <td class="py-2 text-gray-600 font-semibold">Total Target</td>
                <td class="py-2 font-bold">{{ $rfi->snap_total_target_minutes }} menit</td>
            </tr>
            <tr class="border-b">
                <td class="py-2 text-gray-600">Dibuat</td>
                <td class="py-2">{{ $rfi->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @if($rfi->started_at)
            <tr class="border-b">
                <td class="py-2 text-gray-600">Mulai Dikerjakan</td>
                <td class="py-2">{{ $rfi->started_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endif
            @if($rfi->closed_at)
            <tr class="border-b">
                <td class="py-2 text-gray-600">Selesai</td>
                <td class="py-2">{{ $rfi->closed_at->format('d/m/Y H:i') }}</td>
            </tr>
            @endif
            <tr>
                <td class="py-2 text-gray-600 font-semibold">SLA Status</td>
                <td class="py-2">
                    @if($rfi->sla_status)
                        <span class="px-2 py-1 rounded text-sm font-semibold
                            {{ $rfi->sla_status == 'On Target' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $rfi->sla_status }}
                        </span>
                    @else
                        <span class="text-gray-400">Belum dinilai</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>

<!-- Status Log -->
<div class="mt-6 bg-white p-6 rounded-lg shadow">
    <h3 class="font-bold text-lg mb-4">📜 Riwayat Status</h3>
    <div class="space-y-2">
        @foreach($rfi->statusLogs as $log)
        <div class="flex items-center gap-4 text-sm border-b pb-2">
            <span class="text-gray-500">{{ $log->changed_at->format('d/m/Y H:i:s') }}</span>
            <span class="text-gray-600">→</span>
            <span class="px-2 py-1 rounded text-xs font-semibold
                {{ $log->current_status == 'Queued' ? 'bg-yellow-100 text-yellow-800' : '' }}
                {{ $log->current_status == 'In-Progress' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $log->current_status == 'Closed' ? 'bg-green-100 text-green-800' : '' }}">
                {{ $log->current_status }}
            </span>
            @if($log->previous_status)
                <span class="text-gray-400 text-xs">(dari {{ $log->previous_status }})</span>
            @endif
        </div>
        @endforeach
    </div>
</div>

<!-- Tombol Aksi -->
<div class="mt-6 flex gap-3">
    @if($rfi->status == 'Queued')
        <a href="{{ route('produksi.rfi.edit', $rfi) }}"
           class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
            ✏️ Edit
        </a>
        <form action="{{ route('produksi.rfi.destroy', $rfi) }}"
              method="POST"
              class="inline"
              onsubmit="return confirm('Yakin hapus RFI {{ $rfi->rfi_number }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                🗑️ Hapus
            </button>
        </form>
    @endif
    <a href="{{ route('produksi.rfi.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
        Kembali
    </a>
</div>
@endsection
