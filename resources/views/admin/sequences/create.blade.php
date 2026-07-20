@extends('layouts.dashboard')

@section('title', 'Tambah Inspection Sequence')

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.sequences.index') }}" class="text-gray-600 hover:text-gray-800">
        ← Kembali
    </a>
    <h1 class="text-2xl font-bold">➕ Tambah Inspection Sequence (SLA)</h1>
</div>

@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('admin.sequences.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow max-w-3xl">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="main_category" class="block text-sm font-medium text-gray-700 mb-2">
                Main Category *
            </label>
            <select name="main_category" id="main_category"
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                <option value="">Pilih Category</option>
                <option value="Piping" {{ old('main_category') == 'Piping' ? 'selected' : '' }}>Piping</option>
                <option value="Frame" {{ old('main_category') == 'Frame' ? 'selected' : '' }}>Frame</option>
            </select>
        </div>

        <div>
            <label for="sub_category" class="block text-sm font-medium text-gray-700 mb-2">
                Sub Category *
            </label>
            <input type="text" name="sub_category" id="sub_category" value="{{ old('sub_category') }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Pre-Welding, After Welding, Pasca-Assembly, Frame"
                   required>
        </div>

        <div>
            <label for="activity" class="block text-sm font-medium text-gray-700 mb-2">
                Activity *
            </label>
            <input type="text" name="activity" id="activity" value="{{ old('activity') }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="Check Fitup, Dimensi, Borescope, dll"
                   required>
        </div>

        <div>
            <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">
                Unit *
            </label>
            <input type="text" name="unit" id="unit" value="{{ old('unit') }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   placeholder="each Spool dwg, Batch, Skid Unit, Frame Unit"
                   required>
        </div>

        <div>
            <label for="preparation_minutes" class="block text-sm font-medium text-gray-700 mb-2">
                Preparation Minutes *
            </label>
            <input type="number" name="preparation_minutes" id="preparation_minutes"
                   value="{{ old('preparation_minutes', 0) }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   min="0" required>
            <p class="text-xs text-gray-500 mt-1">Waktu persiapan sebelum inspeksi</p>
        </div>

        <div>
            <label for="item_check_minutes" class="block text-sm font-medium text-gray-700 mb-2">
                Item Check Minutes *
            </label>
            <input type="number" name="item_check_minutes" id="item_check_minutes"
                   value="{{ old('item_check_minutes', 0) }}"
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   min="0" required>
            <p class="text-xs text-gray-500 mt-1">Waktu pengecekan per unit</p>
        </div>
    </div>

    <div class="mt-6 p-4 bg-gray-50 rounded-lg">
        <h4 class="font-semibold text-gray-700">📊 Total Target SLA:</h4>
        <p class="text-lg font-bold text-blue-600" id="totalMinutes">0 menit</p>
        <p class="text-sm text-gray-500" id="totalHours">0 jam</p>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            Simpan
        </button>
        <a href="{{ route('admin.sequences.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 transition">
            Batal
        </a>
    </div>
</form>

<script>
    // Auto-calculate total minutes
    document.addEventListener('DOMContentLoaded', function() {
        const prepInput = document.getElementById('preparation_minutes');
        const checkInput = document.getElementById('item_check_minutes');
        const totalMinutes = document.getElementById('totalMinutes');
        const totalHours = document.getElementById('totalHours');

        function calculateTotal() {
            const prep = parseInt(prepInput.value) || 0;
            const check = parseInt(checkInput.value) || 0;
            const total = prep + check;
            totalMinutes.textContent = total + ' menit';
            const hours = (total / 60).toFixed(2);
            totalHours.textContent = '≈ ' + hours + ' jam';
        }

        prepInput.addEventListener('input', calculateTotal);
        checkInput.addEventListener('input', calculateTotal);
        calculateTotal();
    });
</script>
@endsection
