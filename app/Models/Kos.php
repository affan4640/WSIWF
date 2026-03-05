<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kos',
        'alamat',
        'harga_per_bulan',
        'pemilik'
    ];
}
