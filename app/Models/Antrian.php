<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    protected $table = 'antrian';

    protected $fillable = ['tanggal', 'nomor', 'nama', 'status', 'dipanggil_at', 'selesai_at', 'user_id'];

    protected $casts = [
        'tanggal'      => 'date',
        'dipanggil_at' => 'datetime',
        'selesai_at'   => 'datetime',
    ];

    public function getKodeAttribute(): string
    {
        return 'A-' . str_pad($this->nomor, 3, '0', STR_PAD_LEFT);
    }

    /** Keadaan antrian hari ini. $detail = true (khusus staf) menyertakan id dan nama. */
    public static function keadaan(bool $detail = false): array
    {
        $hari = static::whereDate('tanggal', today())->orderBy('nomor')->get();

        $dilayani = $hari->where('status', 'dilayani')->sortBy('dipanggil_at')->values();
        $menunggu = $hari->where('status', 'menunggu')->values();
        $sekarang = $dilayani->last();   // yang masih dilayani, paling baru dipanggil
        $panggilanTerakhir = $hari->whereNotNull('dipanggil_at')->max('dipanggil_at');

        $fmt = fn($a) => $detail
            ? ['id' => $a->id, 'kode' => $a->kode, 'nama' => $a->nama, 'status' => $a->status]
            : ['kode' => $a->kode];

        $data = [
            'sekarang'        => $sekarang?->kode,
            'dilayani'        => $dilayani->map($fmt)->all(),
            'menunggu'        => ($detail ? $menunggu : $menunggu->take(6))->map($fmt)->all(),
            'jumlah_menunggu' => $menunggu->count(),
            'selesai'         => $hari->where('status', 'selesai')->count(),
            'dilewati'        => $hari->where('status', 'dilewati')->count(),
            'total'           => $hari->count(),
            'panggilan'       => $panggilanTerakhir?->timestamp,   // berubah saat ada panggilan baru / panggil ulang
        ];

        $data['versi'] = md5(json_encode($data));

        return $data;
    }
}
