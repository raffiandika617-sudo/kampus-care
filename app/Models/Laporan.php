<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = ['fasilitas_id', 'user_id', 'deskripsi', 'urgensi', 'status', 'foto'];

    public function fasilitas()
    {
        return $this->belongsTo(Fasilitas::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
