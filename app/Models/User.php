<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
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

    /**
     * Mengatur hak akses masuk ke setiap Panel Filament
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // 1. Gerbang Masuk Panel Admin (/admin)
        if ($panel->getId() === 'admin') {
            return $this->role === 'admin';
        }

        // 2. Gerbang Masuk Panel Kasir (/kasir)
        if ($panel->getId() === 'kasir') {
            return $this->role === 'admin' || $this->role === 'kasir';
        }

        // 3. Gerbang Masuk Panel User/Pelanggan (/user)
        if ($panel->getId() === 'user') {
            return $this->role === 'user' || $this->role === 'admin';
        }

        return false;
    }

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class, 'user_id');
    }

    public function pelanggan()
    {
        return $this->hasOne(Pelanggan::class, 'user_id');
    }
}