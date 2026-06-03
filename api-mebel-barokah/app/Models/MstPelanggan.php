<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstPelanggan extends Model
{
    protected $table = 'mst_pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $fillable = [
        'id_user',
        'nama_lengkap',
        'no_whatsapp',
        'alamat_lengkap',
        'kota',
        'provinsi',
        'kode_pos',
        'foto_profil',
    ];

    // ─── Relasi ─────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(SysUser::class, 'id_user', 'id_user');
    }

    public function pesanan()
    {
        return $this->hasMany(TrxPesanan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function requestModel()
    {
        return $this->hasMany(TrxRequestModel::class, 'id_pelanggan', 'id_pelanggan');
    }

    // ─── Accessor ────────────────────────────────────────
    public function getFotoUrlAttribute(): string
    {
        return $this->foto_profil
            ? asset('storage/' . $this->foto_profil)
            : asset('images/default-avatar.png');
    }
}
