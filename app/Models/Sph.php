<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sph extends Model
{
    use HasFactory;

    protected $table = 'sph';

    protected $fillable = [
        'nomor_sph',
        'tanggal_sph',
        'kota',
        'lampiran',
        'perihal',
        'tujuan_instansi',
        'tujuan_nama',
        'tujuan_lokasi',
        'pembuka',
        'catatan',
        'penutup',
        'nama_penandatangan',
        'jabatan_penandatangan',
        'status',
        'approval',
        'request_type',
        'request_status',
        'request_reason',
        'requested_by',
        'requested_at',
        'approved_by',
        'approved_at',
        'alasan_batal',
        'created_by',
    ];

    protected $casts = [
        'tanggal_sph' => 'date',
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(SphItem::class, 'sph_id')->orderBy('urutan')->orderBy('id');
    }

    public function images()
    {
        return $this->hasMany(SphImage::class, 'sph_id')->orderBy('urutan')->orderBy('id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
