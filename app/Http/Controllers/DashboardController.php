<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rfi;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $data = [
            'total_rfi' => Rfi::count(),
            'queued_rfi' => Rfi::where('status', 'Queued')->count(),
            'in_progress_rfi' => Rfi::where('status', 'In-Progress')->count(),
            'closed_rfi' => Rfi::where('status', 'Closed')->count(),
            'on_target' => Rfi::where('sla_status', 'On Target')->count(),
            'off_target' => Rfi::where('sla_status', 'Off Target')->count(),
            'projects' => Project::where('status', 'active')->count(),
        ];

        return view('dashboard.admin', $data);
    }

    public function produksiDashboard()
    {
        $user = Auth::user();

        $data = [
            'my_rfis' => Rfi::where('created_by', $user->id)->count(),
            'queued' => Rfi::where('created_by', $user->id)->where('status', 'Queued')->count(),
            'in_progress' => Rfi::where('created_by', $user->id)->where('status', 'In-Progress')->count(),
            'closed' => Rfi::where('created_by', $user->id)->where('status', 'Closed')->count(),
            'recent_rfis' => Rfi::where('created_by', $user->id)->latest()->take(5)->get(),
        ];

        return view('dashboard.produksi', $data);
    }

    public function qcDashboard()
    {
        $data = [
            'queued' => Rfi::where('status', 'Queued')->count(),
            'in_progress' => Rfi::where('status', 'In-Progress')->count(),
            'total_closed' => Rfi::where('status', 'Closed')->count(),
            'on_target' => Rfi::where('sla_status', 'On Target')->count(),
            'off_target' => Rfi::where('sla_status', 'Off Target')->count(),
            'my_inspections' => Rfi::where('inspected_by', Auth::id())->where('status', 'Closed')->count(),
            'recent_rfis' => Rfi::with(['project', 'sequence'])->latest()->take(10)->get(),
        ];

        return view('dashboard.qc', $data);
    }
}
