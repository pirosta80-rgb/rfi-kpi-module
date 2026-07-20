<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InspectionSequence;
use Illuminate\Http\Request;

class InspectionSequenceController extends Controller
{
    public function index()
    {
        $sequences = InspectionSequence::latest()->paginate(15);
        return view('admin.sequences.index', compact('sequences'));
    }

    public function create()
    {
        $categories = ['Piping', 'Frame'];
        return view('admin.sequences.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'main_category' => 'required|in:Piping,Frame',
            'sub_category' => 'required|string|max:255',
            'activity' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'preparation_minutes' => 'required|integer|min:0',
            'item_check_minutes' => 'required|integer|min:0',
        ]);

        InspectionSequence::create($request->all());

        return redirect()->route('admin.sequences.index')
                         ->with('success', 'Sequence berhasil ditambahkan!');
    }

    public function edit(InspectionSequence $sequence)
    {
        $categories = ['Piping', 'Frame'];
        return view('admin.sequences.edit', compact('sequence', 'categories'));
    }

    public function update(Request $request, InspectionSequence $sequence)
    {
        $request->validate([
            'main_category' => 'required|in:Piping,Frame',
            'sub_category' => 'required|string|max:255',
            'activity' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'preparation_minutes' => 'required|integer|min:0',
            'item_check_minutes' => 'required|integer|min:0',
        ]);

        $sequence->update($request->all());

        return redirect()->route('admin.sequences.index')
                         ->with('success', 'Sequence berhasil diupdate!');
    }

    public function destroy(InspectionSequence $sequence)
    {
        // Cek apakah sequence punya RFI
        if ($sequence->rfis()->count() > 0) {
            return redirect()->route('admin.sequences.index')
                             ->with('error', 'Sequence tidak bisa dihapus karena memiliki RFI terkait!');
        }

        $sequence->delete();

        return redirect()->route('admin.sequences.index')
                         ->with('success', 'Sequence berhasil dihapus!');
    }
}
