<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstProduk extends Model
{
    protected $table = 'mst_produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori',
        'kode_produk',
        'nama_produk',
        'deskripsi_produk',
        'kualitas_kayu',
        'dimensi',
        'berat_kg',
        'harga',
        'stok',
        'gambar_produk',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga'     => 'decimal:2',
            'berat_kg'  => 'decimal:2',
            'stok'      => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // ─── Relasi ─────────────────────────────────────────
    public function kategori()
    {
        return $this->belongsTo(MstKategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailPesanan()
    {
        return $this->hasMany(TrxDetailPesanan::class, 'id_produk', 'id_produk');
    }

    // ─── Accessor ────────────────────────────────────────
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function getGambarUrlAttribute(): string
    {
        return $this->gambar_produk
            ? asset('storage/' . $this->gambar_produk)
            : asset('images/no-image.png');
    }

    // ─── Scope ──────────────────────────────────────────
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTersedia($query)
    {
        return $query->where('is_active', true)->where('stok', '>', 0);
    }
}
