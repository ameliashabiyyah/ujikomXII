<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'id_user',
        'nama_pelanggan',
        'tanggal',
        'total',
        'diskon',
        'bayar',
        'kembali',
        'proses',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function detail_penjualan()
    {
        return $this->hasMany(Detail_Penjualan::class, 'id_penjualan');
}
}
