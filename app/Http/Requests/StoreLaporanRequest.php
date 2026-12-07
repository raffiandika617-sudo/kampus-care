<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fasilitas_id' => 'required|exists:fasilitas,id',
            'deskripsi'    => 'required|string|min:10|max:1000',
            'urgensi'      => 'nullable|in:rendah,sedang,tinggi',
            'foto'         => 'nullable|image|max:2048',
        ];
    }
}
