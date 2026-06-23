<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketFoto extends Model
{
    use HasFactory;

    protected $table = 'paket_fotos';

    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'harga',
        'durasi_menit',
        'foto',
    ];
}