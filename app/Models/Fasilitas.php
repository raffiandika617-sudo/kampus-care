<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';
    protected $fillable = ['gedung_id', 'lantai', 'nama', 'kategori'];

    public function gedung()
    {
        return $this->belongsTo(Gedung::class);
    }

    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }
}
