<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Spl extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'spl';

    protected $fillable = [
        'nomor_spl',
        'tanggal',
        'hal',
        'kepada_yth',
        'isi_surat',
        'penandatangan_id',
        'nama_penandatangan',
        'jabatan_penandatangan',
        'created_by',
        'status',
        'approval',
        'request_type',
        'request_reason',
        'request_status',
        'requested_by',
        'requested_at',
        'approved_by',
        'approved_at',
    ];

    public function penandatangan()
    {
        return $this->belongsTo(User::class, 'penandatangan_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
