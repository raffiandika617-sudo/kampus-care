<?php

namespace App\Domain;

use App\Models\User;

abstract class Pengguna
{
    public function __construct(protected User $user) {}

    public function nama(): string
    {
        return $this->user->name;
    }

    // Setiap turunan wajib mendefinisikan hak aksesnya sendiri
    abstract public function bisaUbahStatus(): bool;

    abstract public function label(): string;

    public function tampilkanInfo(): string
    {
        return "{$this->label()}: {$this->nama()}";
    }
}
