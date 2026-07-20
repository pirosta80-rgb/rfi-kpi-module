<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RfiStatusLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'rfi_id',
        'previous_status',
        'current_status',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    // Relasi ke RFI
    public function rfi()
    {
        return $this->belongsTo(Rfi::class);
    }
}
