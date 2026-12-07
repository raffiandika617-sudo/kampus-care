<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gedung extends Model
{
    protected $fillable = ['nama', 'jumlah_lantai'];

    public function fasilitas()
    {
        return $this->hasMany(Fasilitas::class);
    }
}
