<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SphItem extends Model
{
    use HasFactory;

    protected $table = 'sph_items';

    protected $fillable = [
        'sph_id',
        'uraian_pekerjaan',
        'spesifikasi',
        'qty_order',
        'harga_satuan',
        'urutan',
    ];

    public function sph()
    {
        return $this->belongsTo(Sph::class, 'sph_id');
    }
}
