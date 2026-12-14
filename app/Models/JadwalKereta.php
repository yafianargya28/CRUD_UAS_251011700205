<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKereta extends Model
{
    protected $table = 'jadwal_kereta';

    protected $primaryKey = 'id_jadwal';

    public const KELAS = ['Ekonomi', 'Bisnis', 'Eksekutif', 'Priority'];

    protected $fillable = [
        'gambar',
        'nama_kereta',
        'stasiun_awal',
        'stasiun_tujuan',
        'waktu_keberangkatan',
        'waktu_kedatangan',
        'kelas',
        'harga_tiket',
    ];

    protected function casts(): array
    {
        return [
            'waktu_keberangkatan' => 'datetime',
            'waktu_kedatangan' => 'datetime',
            'harga_tiket' => 'integer',
        ];
    }

    public const FOLDER_GAMBAR = 'uploads/kereta';

    public function getGambarUrlAttribute(): string
    {
        return asset(self::FOLDER_GAMBAR.'/'.$this->gambar);
    }

    public function getDurasiAttribute(): string
    {
        $menit = $this->waktu_keberangkatan->diffInMinutes($this->waktu_kedatangan);
        $menit = (int) abs($menit);
        $jam = intdiv($menit, 60);
        $sisa = $menit % 60;

        return trim(($jam ? $jam.' jam ' : '').($sisa ? $sisa.' menit' : ''));
    }

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp '.number_format($this->harga_tiket, 0, ',', '.');
    }

    public function scopeCari($query, ?string $kata)
    {
        if (! $kata) {
            return $query;
        }

        return $query->where(function ($q) use ($kata) {
            $q->where('nama_kereta', 'like', "%{$kata}%")
                ->orWhere('stasiun_awal', 'like', "%{$kata}%")
                ->orWhere('stasiun_tujuan', 'like', "%{$kata}%");
        });
    }
}
