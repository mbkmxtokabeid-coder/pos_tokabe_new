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

    public function isPemilikOrDev(): bool
    {
        return in_array(strtolower((string) $this->role), ['pemilik', 'developer'], true);
    }

    public function isOwner(): bool
    {
        return $this->isPemilikOrDev();
    }

    public function isAdmin(): bool
    {
        return in_array(strtolower((string) $this->role), ['admin', 'developer'], true);
    }

    /**
     * Cek apakah user memiliki salah satu role yang diberikan (case-insensitive).
     *
     * @param  string|array<int, string>  ...$roles
     */
    public function hasRole(...$roles): bool
    {
        $flat = [];
        foreach ($roles as $r) {
            if (is_array($r)) {
                foreach ($r as $item) {
                    $flat[] = strtolower(trim((string) $item));
                }
            } else {
                $flat[] = strtolower(trim((string) $r));
            }
        }

        return in_array(strtolower(trim((string) $this->role)), $flat, true);
    }

    /**
     * Daftar role yang boleh ditetapkan oleh aktor saat membuat/mengubah user.
     * Hanya Developer yang dapat menetapkan role Developer.
     *
     * @return array<int, string>
     */
    public static function assignableRoles(?self $actor = null): array
    {
        if ($actor && $actor->isDeveloper()) {
            return ['Developer', 'Pemilik', 'Admin'];
        }

        return ['Pemilik', 'Admin'];
    }

    public function scopeVisibleKaryawan($query)
    {
        return $query->where('role', '!=', 'Developer');
    }
}
