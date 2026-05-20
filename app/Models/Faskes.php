<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faskes extends Model
{
    protected $table = 'faskes';

    protected $fillable = [
        'nama',
        'jenis',
        'alamat',
        'jam_buka',
        'jam_tutup',
        'rawat_inap',
        'latitude',
        'longitude',
    ];
}