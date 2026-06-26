<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    protected $fillable = [
    'id_pembayaran',
    'pemesanan_id',
    'jumlah_bayar',
    'metode_pembayaran',
    'bukti_transfer',
    'status_pembayaran',
];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function pemesanan()
{
    return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
}
}