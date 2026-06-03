<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrxStok extends Model
{
    protected $table = 'trx_stok';
    protected $primaryKey = 'id_stok';

    protected $fillable = [
        'id_produk',
        'tipe_transaksi',
        'jumlah',
        'stok_akhir',
        'keterangan',
        'id_user',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(MstProduk::class, 'id_produk', 'id_produk');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(SysUser::class, 'id_user', 'id_user');
    }
}
