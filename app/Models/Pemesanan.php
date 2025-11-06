<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanans';

    protected $fillable = [
        'nama_pemesan',
        'nomor_identitas',
        'nomor_telepon',
        'bus_class_id',
        'tanggal_keberangkatan',
        'jumlah_penumpang',
        'jumlah_lansia',
        'total_bayar',
    ];

    public function busClass()
    {
        return $this->belongsTo(BusClass::class);
    }
}
