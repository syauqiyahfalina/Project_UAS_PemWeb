<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // ⬅️ Wajib di-import untuk membuat string acak

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    protected $fillable = [
        'id_pembayaran',
        'pemesanan_id', 
        'jumlah_bayar',
        'metode_pembayaran',
        'status_pembayaran',
    ];

    protected static function booted()
    {
        static::creating(function ($pembayaran) {
            $pembayaran->id_pembayaran = 'PAY-' . Str::lower(Str::random(8));
        });
    }
}