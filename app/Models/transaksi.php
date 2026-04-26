<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    
    protected $fillable = [
        'id_kendaraan', 'id_pembayaran', 'user_id', 'waktu_masuk', 
        'waktu_keluar', 'durasi_jam', 'total_bayar', 'status'
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan');
    }

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'id_pembayaran');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}