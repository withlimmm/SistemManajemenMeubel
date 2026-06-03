<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class SysUser extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes;

    protected $table = 'sys_users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'last_login_at',
        'nama_lengkap',
        'no_whatsapp',
        'bio',
        'foto_profil',
        'pref_email_alerts',
        'pref_push_notif',
        'pref_language',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password'      => 'hashed',
            'is_active'     => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    // ─── Relasi ─────────────────────────────────────────
    public function pelanggan()
    {
        return $this->hasOne(MstPelanggan::class, 'id_user', 'id_user');
    }

    // ─── Scope ──────────────────────────────────────────
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopePelanggan($query)
    {
        return $query->where('role', 'pelanggan');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
