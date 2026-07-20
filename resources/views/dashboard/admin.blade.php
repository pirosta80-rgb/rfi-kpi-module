@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm">Total RFI</h3>
        <p class="text-3xl font-bold">{{ $total_rfi ?? 0 }}</p>
    </div>
    <div class="bg-yellow-100 p-6 rounded-lg shadow">
        <h3 class="text-yellow-700 text-sm">Queued</h3>
        <p class="text-3xl font-bold">{{ $queued_rfi ?? 0 }}</p>
    </div>
    <div class="bg-blue-100 p-6 rounded-lg shadow">
        <h3 class="text-blue-700 text-sm">In Progress</h3>
        <p class="text-3xl font-bold">{{ $in_progress_rfi ?? 0 }}</p>
    </div>
    <div class="bg-green-100 p-6 rounded-lg shadow">
        <h3 class="text-green-700 text-sm">Closed</h3>
        <p class="text-3xl font-bold">{{ $closed_rfi ?? 0 }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="font-bold mb-4">SLA Performance</h3>
        <div class="flex justify-between">
            <div>
                <p class="text-green-600">On Target</p>
                <p class="text-2xl font-bold">{{ $on_target ?? 0 }}</p>
            </div>
            <div>
                <p class="text-red-600">Off Target</p>
                <p class="text-2xl font-bold">{{ $off_target ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="font-bold mb-4">Projects</h3>
        <p class="text-3xl font-bold">{{ $projects ?? 0 }} Active Projects</p>
    </div>
</div>
@endsection
