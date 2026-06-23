<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fotografer extends Model
{
    use HasFactory;

    protected $table = 'fotografers';

    protected $fillable = [
        'nama_fotografer',
        'spesialisasi',
        'status_ketersediaan',
        'foto',
    ];
}