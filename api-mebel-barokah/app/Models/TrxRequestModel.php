<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrxRequestModel extends Model
{
    protected $table = 'trx_request_model';
    protected $primaryKey = 'id_request';

    protected $fillable = [
        'id_pesanan',
        'id_pelanggan',
        'judul_request',
        'catatan_desain',
        'file_referensi',
        'estimasi_harga',
        'status_revisi',
        'catatan_admin',
        'tgl_request',
    ];

    protected function casts(): array
    {
        return [
            'tgl_request'    => 'datetime',
            'estimasi_harga' => 'decimal:2',
        ];
    }

    // ─── Status Color ────────────────────────────────────
    public function getStatusColorAttribute(): string
    {
        return match($this->status_revisi) {
            'Menunggu Persetujuan' => 'warning',
            'Revisi'               => 'info',
            'Disetujui'            => 'success',
            'Ditolak'              => 'danger',
            default                => 'secondary',
        };
    }

    // ─── Relasi ─────────────────────────────────────────
    public function pesanan()
    {
        return $this->belongsTo(TrxPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pelanggan()
    {
        return $this->belongsTo(MstPelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }
}
