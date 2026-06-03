<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class MstKategori extends Model
{
    protected $table = 'mst_kategori';
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // ─── Boot: Auto-generate slug ────────────────────────
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->nama_kategori);
            }
        });
    }

    // ─── Relasi ─────────────────────────────────────────
    public function produk()
    {
        return $this->hasMany(MstProduk::class, 'id_kategori', 'id_kategori');
    }

    public function produkAktif()
    {
        return $this->hasMany(MstProduk::class, 'id_kategori', 'id_kategori')
                    ->where('is_active', true);
    }
}
