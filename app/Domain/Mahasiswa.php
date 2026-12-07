<?php

namespace App\Domain;

class Mahasiswa extends Pengguna
{
    public function bisaUbahStatus(): bool
    {
        return false;
    }

    public function label(): string
    {
        return 'Mahasiswa';
    }
}
