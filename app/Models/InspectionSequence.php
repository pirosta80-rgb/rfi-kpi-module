<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionSequence extends Model
{
    use HasFactory;

    protected $fillable = [
        'main_category',
        'sub_category',
        'activity',
        'unit',
        'preparation_minutes',
        'item_check_minutes',
    ];

    protected $casts = [
        'main_category' => 'string',
    ];

    // Relasi ke RFI
    public function rfis()
    {
        return $this->hasMany(Rfi::class);
    }

    // Hitung total target minutes
    public function getTotalTargetMinutesAttribute()
    {
        return $this->preparation_minutes + $this->item_check_minutes;
    }
}
