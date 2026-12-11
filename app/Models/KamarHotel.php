<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KamarHotel extends Model
{
    use HasFactory;

    protected $table = 'kamar_hotels';

    protected $fillable = [
        'id_kamar',
        'gambar',
        'tipe_kamar',
        'harga_per_malam',
        'fasilitas',
        'status',
        'kapasitas_orang',
    ];

    public function pesanKamars(): HasMany
    {
        return $this->hasMany(PesananKamar::class);
    }
}