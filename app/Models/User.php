<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'nomor_telepon',
        'status',
        'role',
        'is_invoice_signer',
        'device_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'device_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_invoice_signer' => 'boolean',
    ];
    protected $guarded = [];

    public function isDeveloper(): bool
    {
        return strcasecmp((string) $this->role, 'Developer') === 0;
    }

    public function isOwner(): bool
    {
        return in_array(strtolower((string) $this->role), ['pemilik', 'developer'], true);
    }

    public function isAdmin(): bool
    {
        return in_array(strtolower((string) $this->role), ['admin', 'developer'], true);
    }

    public function scopeVisibleKaryawan($query)
    {
        return $query->where('role', '!=', 'Developer');
    }
}
