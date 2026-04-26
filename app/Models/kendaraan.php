<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraans';
    
    protected $fillable = [
        'nopol', 'jenis_kendaraan', 'merk', 'warna', 'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_kendaraan');
    }
}