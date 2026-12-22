<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SphImage extends Model
{
    use HasFactory;

    protected $table = 'sph_images';

    protected $fillable = [
        'sph_id',
        'image_path',
        'caption',
        'urutan',
    ];

    public function sph()
    {
        return $this->belongsTo(Sph::class, 'sph_id');
    }
}
