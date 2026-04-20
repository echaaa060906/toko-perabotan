<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perabotan extends Model
{
    protected $fillable = [
        'nama_perabotan',
        'jenis',
        'stok',
        'harga'
    ];
}

