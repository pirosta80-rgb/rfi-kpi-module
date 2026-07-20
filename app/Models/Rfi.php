<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rfi extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'sequence_id',
        'rfi_number',
        'total_unit',
        'status',
        'inspection_result',
        'is_reinspection',
        'parent_rfi_id',
        'snap_prep_minutes',
        'snap_check_minutes',
        'snap_total_target_minutes',
        'sla_status',
        'created_by',
        'inspected_by',
        'started_at',
        'closed_at',
    ];

    protected $casts = [
        'is_reinspection' => 'boolean',
        'started_at' => 'datetime',
        'closed_at' => 'datetime',
        'total_unit' => 'integer',
    ];

    // Relasi ke Project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // Relasi ke InspectionSequence
    public function sequence()
    {
        return $this->belongsTo(InspectionSequence::class, 'sequence_id');
    }

    // Relasi ke User (created_by)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi ke User (inspected_by)
    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }

    // Relasi ke parent RFI (untuk re-inspection)
    public function parent()
    {
        return $this->belongsTo(Rfi::class, 'parent_rfi_id');
    }

    // Relasi ke child RFI (re-inspection)
    public function children()
    {
        return $this->hasMany(Rfi::class, 'parent_rfi_id');
    }

    // Relasi ke status logs
    public function statusLogs()
    {
        return $this->hasMany(RfiStatusLog::class);
    }

    // Scope untuk status
    public function scopeQueued($query)
    {
        return $query->where('status', 'Queued');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'In-Progress');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'Closed');
    }

    // Hitung durasi aktual (menit)
    public function getActualDurationMinutesAttribute()
    {
        if ($this->started_at && $this->closed_at) {
            return $this->started_at->diffInMinutes($this->closed_at);
        }
        return null;
    }

    // Cek SLA Status
    public function calculateSlaStatus()
    {
        if (!$this->started_at || !$this->closed_at) {
            return null;
        }

        $actualDuration = $this->actual_duration_minutes;
        $targetDuration = $this->snap_total_target_minutes;

        if ($actualDuration <= $targetDuration) {
            return 'On Target';
        }

        return 'Off Target';
    }
}
