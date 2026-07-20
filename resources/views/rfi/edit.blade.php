@extends('layouts.dashboard')

@section('title', 'Edit RFI')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('produksi.rfi.index') }}" class="text-gray-600 hover:text-gray-800">
        ← Kembali
    </a>
    <h1 class="text-2xl font-bold">✏️ Edit RFI: {{ $rfi->rfi_number }}</h1>
</div>

@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded mb-4">
    ⚠️ RFI dengan status <strong>Queued</strong> masih bisa diedit.
</div>

<form action="{{ route('produksi.rfi.update', $rfi) }}" method="POST" class="bg-white p-6 rounded-lg shadow">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="project_id" class="block text-sm font-medium text-gray-700 mb-2">
                Project *
            </label>
            <select name="project_id" id="project_id"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                <option value="">Pilih Project</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ old('project_id', $rfi->project_id) == $project->id ? 'selected' : '' }}>
                        {{ $project->project_code }} - {{ $project->project_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="sequence_id" class="block text-sm font-medium text-gray-700 mb-2">
                Jenis Inspeksi *
            </label>
            <select name="sequence_id" id="sequence_id"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                <option value="">Pilih Jenis Inspeksi</option>
                @foreach($sequences as $seq)
                    <option value="{{ $seq->id }}" {{ old('sequence_id', $rfi->sequence_id) == $seq->id ? 'selected' : '' }}>
                        {{ $seq->main_category }} - {{ $seq->sub_category }} - {{ $seq->activity }}
                        ({{ $seq->preparation_minutes + $seq->item_check_minutes }} menit)
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="total_unit" class="block text-sm font-medium text-gray-700 mb-2">
                Jumlah Unit *
            </label>
            <input type="number" name="total_unit" id="total_unit"
                   value="{{ old('total_unit', $rfi->total_unit) }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   min="1" required>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700 transition">
            Update RFI
        </button>
        <a href="{{ route('produksi.rfi.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition">
            Batal
        </a>
    </div>
</form>
@endsection
