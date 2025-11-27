<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'nama_barang',
        'id_jenis',
        'harga',
        'stok',
        'photo'
    ];

    public function jenis() {
    return $this->belongsTo(Jenis::class, 'id_jenis');
}

}
