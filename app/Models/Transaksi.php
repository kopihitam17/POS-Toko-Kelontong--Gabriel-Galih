<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'kode_transaksi',
        'id_user',
        'nama_kasir',
        'metode_bayar',
        'total',
        'bayar',
        'kembalian'
    ];

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
