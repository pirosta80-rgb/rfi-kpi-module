<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ✅ PASTIKAN METHOD INI ADA:
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isProduksi()
    {
        return $this->role === 'produksi';
    }

    public function isQc()
    {
        return $this->role === 'qc';
    }

    // Relasi ke RFI (created_by)
    public function createdRfis()
    {
        return $this->hasMany(Rfi::class, 'created_by');
    }

    // Relasi ke RFI (inspected_by)
    public function inspectedRfis()
    {
        return $this->hasMany(Rfi::class, 'inspected_by');
    }
}
