<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaskesRequest extends Model
{
    protected $table = 'faskes_requests';

    protected $fillable = [
        'request_type',
        'faskes_id',
        'nama',
        'jenis',
        'alamat',
        'jam_buka',
        'jam_tutup',
        'rawat_inap',
        'latitude',
        'longitude',
        'status',
        'catatan_admin',
    ];

    protected $casts = [
        'rawat_inap' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];
}