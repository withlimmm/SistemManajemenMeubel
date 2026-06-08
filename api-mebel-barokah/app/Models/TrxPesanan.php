<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrxPesanan extends Model
{
    protected $table = 'trx_pesanan';
    protected $primaryKey = 'id_pesanan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pesanan',
        'id_pelanggan',
        'tgl_pesanan',
        'total_harga',
        'ongkos_kirim',
        'grand_total',
        'alamat_pengiriman',
        'catatan_pesanan',
        'status_pesanan',
        'status_pembayaran',
        'jumlah_dp',
        'bukti_pembayaran',
        'tgl_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'tgl_pesanan'    => 'datetime',
            'tgl_pembayaran' => 'datetime',
            'total_harga'    => 'decimal:2',
            'ongkos_kirim'   => 'decimal:2',
            'grand_total'    => 'decimal:2',
        ];
    }

    // ─── Status Badge Color ──────────────────────────────
    public function getStatusColorAttribute(): string
    {
        return match($this->status_pesanan) {
            'Menunggu Pembayaran' => 'warning',
            'Diproses'            => 'info',
            'Dikirim'             => 'primary',
            'Selesai'             => 'success',
            'Dibatalkan'          => 'danger',
            default               => 'secondary',
        };
    }

    public function getGrandTotalFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->grand_total, 0, ',', '.');
    }

    // ─── Relasi ─────────────────────────────────────────
    public function pelanggan()
    {
        return $this->belongsTo(MstPelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function detailPesanan()
    {
        return $this->hasMany(TrxDetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function requestModel(): HasOne
    {
        return $this->hasOne(TrxRequestModel::class, 'id_pesanan', 'id_pesanan');
    }

    public function riwayatPembayaran(): HasMany
    {
        return $this->hasMany(TrxPembayaran::class, 'id_pesanan', 'id_pesanan');
    }

    // ─── Generate ID Pesanan ──────────────────────────────
    public static function generateId(): string
    {
        $prefix = 'ORD-' . now()->format('Ym') . '-';
        $last   = self::where('id_pesanan', 'like', $prefix . '%')
                      ->orderBy('id_pesanan', 'desc')
                      ->value('id_pesanan');
        $number = $last ? (int) substr($last, -3) + 1 : 1;
        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
