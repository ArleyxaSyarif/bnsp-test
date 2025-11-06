<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusClass extends Model
{
    protected $table = 'bus_classes';

    protected $fillable = [
        'bus_class',
        'harga',
        'deskripsi',
        'foto',
        'video',
    ];

    public function pemesanans()
    {
        return $this->hasMany(Pemesanan::class);
    }
}
