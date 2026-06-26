<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanans';

    protected $fillable = [
        'id_pemesanan',
        'user_id', 
        'paket_foto_id',
        'fotografer_id',
        'tanggal_booking',
        'jam_booking',
        'total_biaya',
        'status_pemesanan',
        'catatan',
    ];


    // 1. Relasi ke tabel Pelanggans (karena di form kamu pakai kolom 'user_id')
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'user_id', 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // 2. Relasi ke tabel PaketFotos
    public function paketFoto()
    {
        return $this->belongsTo(PaketFoto::class, 'paket_foto_id');
    }

    // 3. Relasi ke tabel Fotografers
    public function fotografer()
    {
        return $this->belongsTo(Fotografer::class, 'fotografer_id');
    }

    public function pembayaran()
{
    return $this->hasOne(Pembayaran::class,'pemesanan_id');
}
}