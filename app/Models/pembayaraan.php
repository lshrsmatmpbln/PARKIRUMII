<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';
    
    protected $fillable = [
        'jenis_kendaraan', 'tarif_per_jam', 'denda_per_jam'
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_pembayaran');
    }
}