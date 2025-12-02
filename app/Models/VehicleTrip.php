<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class VehicleTrip extends Model
{
    protected $fillable = [
        'no_spj',
        'user_nik',
        'user_name',
        'nopol',
        'km',
        'scan_keluar_dc',
        'kode_toko',
        'nama_toko',
        'jam_sampai_toko',
        'km_toko',
        'jam_berangkat_toko',
        'masuk_dc',
    ];

    protected $casts = [
        'scan_keluar_dc' => 'datetime',
        'jam_sampai_toko' => 'datetime',
        'jam_berangkat_toko' => 'datetime',
        'masuk_dc' => 'datetime',
    ];

    /**
     * Mutator dihapus - masuk_dc sekarang dikelola manual oleh admin
     * Tidak lagi auto-calculate dari jam_berangkat_toko
     */
}
