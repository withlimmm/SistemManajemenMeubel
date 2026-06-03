<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrxDetailPesanan extends Model
{
    protected $table = 'trx_detail_pesanan';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'id_produk',
        'nama_produk_snapshot',
        'harga_satuan',
        'kuantitas',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'harga_satuan' => 'decimal:2',
            'subtotal'     => 'decimal:2',
            'kuantitas'    => 'integer',
        ];
    }

    // ─── Relasi ─────────────────────────────────────────
    public function pesanan()
    {
        return $this->belongsTo(TrxPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function produk()
    {
        return $this->belongsTo(MstProduk::class, 'id_produk', 'id_produk');
    }
}
