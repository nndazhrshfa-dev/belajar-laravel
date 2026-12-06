<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bukuu extends Model
{
    use HasFactory;

    protected $table = 'bukuus';

    protected $fillable = [
        'kode_buku',
        'judul_buku',
        'penulis',
        'stok',
    ];
}