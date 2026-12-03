<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Katalog extends Model
{
    protected $table = 'katalog';

    protected $fillable = ['judul', 'deskripsi', 'foto', 'urutan', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    /** Foto bawaan project ada di public/images, foto unggahan di storage. */
    public function getFotoUrlAttribute(): string
    {
        return str_starts_with($this->foto, 'images/') ? asset($this->foto) : asset('storage/' . $this->foto);
    }
}