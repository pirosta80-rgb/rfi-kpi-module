<?php

namespace App\Http\Controllers;

use App\Models\Rfi;
use App\Models\Project;
use App\Models\InspectionSequence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RfiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        // Produksi hanya melihat RFI yang dia buat
        $rfis = Rfi::where('created_by', $user->id)
                    ->with(['project', 'sequence', 'inspector'])
                    ->latest()
                    ->paginate(10);

        return view('rfi.index', compact('rfis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil data untuk dropdown
        $projects = Project::where('status', 'active')->get();
        $sequences = InspectionSequence::all();

        return view('rfi.create', compact('projects', 'sequences'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'sequence_id' => 'required|exists:inspection_sequences,id',
            'total_unit' => 'required|integer|min:1',
        ]);

        // Ambil data sequence untuk snapshot
        $sequence = InspectionSequence::findOrFail($request->sequence_id);

        // Hitung total target minutes
        $snapPrepMinutes = $sequence->preparation_minutes;
        $snapCheckMinutes = $sequence->item_check_minutes;
        $snapTotalTargetMinutes = $snapPrepMinutes + $snapCheckMinutes;

        // Generate nomor RFI otomatis
        $rfiNumber = $this->generateRfiNumber();

        // Buat RFI
        $rfi = Rfi::create([
            'project_id' => $request->project_id,
            'sequence_id' => $request->sequence_id,
            'rfi_number' => $rfiNumber,
            'total_unit' => $request->total_unit,
            'status' => 'Queued',
            'inspection_result' => 'Pending',
            'is_reinspection' => false,
            'parent_rfi_id' => null,
            'snap_prep_minutes' => $snapPrepMinutes,
            'snap_check_minutes' => $snapCheckMinutes,
            'snap_total_target_minutes' => $snapTotalTargetMinutes,
            'sla_status' => null,
            'created_by' => Auth::id(),
            'inspected_by' => null,
            'started_at' => null,
            'closed_at' => null,
        ]);

        // Catat status log
        $rfi->statusLogs()->create([
            'previous_status' => null,
            'current_status' => 'Queued',
            'changed_at' => now(),
        ]);

        return redirect()->route('rfi.index')
                         ->with('success', "RFI {$rfiNumber} berhasil dibuat!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Rfi $rfi)
    {
        // Cek apakah user memiliki akses ke RFI ini
        if (Auth::user()->role === 'produksi' && $rfi->created_by !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke RFI ini.');
        }

        $rfi->load(['project', 'sequence', 'creator', 'inspector', 'statusLogs', 'children']);

        return view('rfi.show', compact('rfi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rfi $rfi)
    {
        // Hanya bisa edit jika status Queued dan dibuat oleh user sendiri
        if ($rfi->status !== 'Queued') {
            return redirect()->route('rfi.index')
                             ->with('error', 'RFI yang sudah diproses tidak bisa diedit.');
        }

        if ($rfi->created_by !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke RFI ini.');
        }

        $projects = Project::where('status', 'active')->get();
        $sequences = InspectionSequence::all();

        return view('rfi.edit', compact('rfi', 'projects', 'sequences'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rfi $rfi)
    {
        // Validasi status
        if ($rfi->status !== 'Queued') {
            return redirect()->route('rfi.index')
                             ->with('error', 'RFI yang sudah diproses tidak bisa diedit.');
        }

        if ($rfi->created_by !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke RFI ini.');
        }

        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'sequence_id' => 'required|exists:inspection_sequences,id',
            'total_unit' => 'required|integer|min:1',
        ]);

        // Ambil data sequence untuk snapshot
        $sequence = InspectionSequence::findOrFail($request->sequence_id);

        $snapPrepMinutes = $sequence->preparation_minutes;
        $snapCheckMinutes = $sequence->item_check_minutes;
        $snapTotalTargetMinutes = $snapPrepMinutes + $snapCheckMinutes;

        // Update RFI
        $rfi->update([
            'project_id' => $request->project_id,
            'sequence_id' => $request->sequence_id,
            'total_unit' => $request->total_unit,
            'snap_prep_minutes' => $snapPrepMinutes,
            'snap_check_minutes' => $snapCheckMinutes,
            'snap_total_target_minutes' => $snapTotalTargetMinutes,
        ]);

        return redirect()->route('rfi.index')
                         ->with('success', "RFI {$rfi->rfi_number} berhasil diupdate!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rfi $rfi)
    {
        // Hanya bisa hapus jika status Queued
        if ($rfi->status !== 'Queued') {
            return redirect()->route('rfi.index')
                             ->with('error', 'RFI yang sudah diproses tidak bisa dihapus.');
        }

        if ($rfi->created_by !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke RFI ini.');
        }

        $rfiNumber = $rfi->rfi_number;

        // Hapus status logs terkait
        $rfi->statusLogs()->delete();

        // Hapus RFI
        $rfi->delete();

        return redirect()->route('rfi.index')
                         ->with('success', "RFI {$rfiNumber} berhasil dihapus!");
    }

    /**
     * Generate nomor RFI otomatis
     */
    private function generateRfiNumber()
    {
        $year = date('Y');
        $month = date('m');

        // Ambil RFI terakhir di bulan ini
        $lastRfi = Rfi::whereYear('created_at', $year)
                      ->whereMonth('created_at', $month)
                      ->orderBy('id', 'desc')
                      ->first();

        if ($lastRfi) {
            // Ambil nomor urut dari RFI terakhir
            $lastNumber = (int) substr($lastRfi->rfi_number, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "RFI-{$year}{$month}-{$newNumber}";
    }
}
