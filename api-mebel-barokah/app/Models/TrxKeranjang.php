<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrxKeranjang extends Model
{
    protected $table = 'trx_keranjang';
    protected $primaryKey = 'id_keranjang';

    protected $fillable = [
        'id_pelanggan',
        'id_produk',
        'kuantitas',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(MstPelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(MstProduk::class, 'id_produk', 'id_produk');
    }
}
