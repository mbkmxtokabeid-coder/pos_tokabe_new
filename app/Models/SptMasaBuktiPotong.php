<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SptMasaBuktiPotong extends Model
{
    use HasFactory;

    protected $table = 'spt_masa_bukti_potong';

    protected $fillable = [
        'spt_masa_id',
        'nomor_bpu',
        'nama_lawan_transaksi',
        'npwp_lawan',
        'dpp',
        'nominal_pph',
        'file_path',
        'original_name',
        'keterangan',
        'uploaded_by',
    ];

    protected $casts = [
        'dpp'         => 'integer',
        'nominal_pph' => 'integer',
    ];

    public function sptMasa()
    {
        return $this->belongsTo(SptMasa::class, 'spt_masa_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Ekstrak Nomor BPU secara otomatis dari nama file Coretax/Unifikasi,
     * contoh: "M_01-DOC001_SPT_Unifikasi_BPU_2609DHQWB.pdf" -> "2609DHQWB".
     */
    public static function extractNomorBpuFromFilename(string $filename): string
    {
        $base = pathinfo($filename, PATHINFO_FILENAME);
        $base = trim($base);

        if (preg_match('/(?:^|[_\-\s])BPU[_\-\s]+([A-Za-z0-9\-]{4,})$/i', $base, $m)) {
            return strtoupper(trim($m[1]));
        }

        if (preg_match('/_([A-Za-z0-9]{6,20})$/', $base, $m)) {
            return strtoupper(trim($m[1]));
        }

        return strtoupper(substr(preg_replace('/[^A-Za-z0-9\-_]/', '', $base), 0, 100));
    }
}
