<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser, \Filament\Models\Contracts\HasAvatar
{
    use Notifiable;

    protected $fillable = [
    'name',
    'email',
    'password',
    'nickname', // 👈 TAMBAHKAN INI
    'phone',    // 👈 TAMBAHKAN INI
    'role',     // 👈 TAMBAHKAN INI
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Mengambil URL Avatar untuk Filament bertema Ungu
     */
    public function getFilamentAvatarUrl(): ?string
    {
        // Background ungu violet dengan tulisan putih (fff)
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=7c3aed&color=fff&bold=true';
    }
}