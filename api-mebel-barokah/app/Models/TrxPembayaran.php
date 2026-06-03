<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrxPembayaran extends Model
{
    protected $table = 'trx_pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_pesanan',
        'tipe_pembayaran',
        'nominal',
        'bukti_transfer',
        'tgl_pembayaran',
        'status_verifikasi',
        'catatan_admin',
    ];

    protected $casts = [
        'tgl_pembayaran' => 'datetime',
        'nominal'        => 'decimal:2',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(TrxPesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
