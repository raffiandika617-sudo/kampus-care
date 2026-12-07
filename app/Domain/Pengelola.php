<?php

namespace App\Domain;

class Pengelola extends Pengguna
{
    public function bisaUbahStatus(): bool
    {
        return true;
    }

    public function label(): string
    {
        return 'Pengelola Fasilitas';
    }
}
