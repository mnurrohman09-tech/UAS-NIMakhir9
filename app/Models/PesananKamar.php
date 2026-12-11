<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesananKamar extends Model
{
    use HasFactory;

    protected $table = 'pesan_kamars';

    protected $fillable = [
        'kode_booking',
        'kamar_hotel_id',
        'nama_tamu',
        'no_hp',
        'email',
        'tanggal_checkin',
        'tanggal_checkout',
        'jumlah_tamu',
        'total_harga',
        'status_pesanan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_checkin' => 'date',
            'tanggal_checkout' => 'date',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(KamarHotel::class, 'kamar_hotel_id');
    }
}