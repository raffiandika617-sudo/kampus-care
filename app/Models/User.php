<?php

namespace App\Models;

use App\Domain\Mahasiswa;
use App\Domain\Pengelola;
use App\Domain\Pengguna;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    public function isPengelola(): bool
    {
        return $this->role === 'pengelola';
    }

    public function toDomain(): Pengguna
    {
        return $this->isPengelola() ? new Pengelola($this) : new Mahasiswa($this);
    }
}
