<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_code',
        'project_name',
        'client_name',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    // Relasi ke RFI
    public function rfis()
    {
        return $this->hasMany(Rfi::class);
    }
}
