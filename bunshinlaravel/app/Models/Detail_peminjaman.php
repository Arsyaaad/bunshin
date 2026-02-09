<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detail_peminjaman extends Model
{
    protected $fillable = [
        'peminjaman_id',
        'barang_id',
    ];
}
