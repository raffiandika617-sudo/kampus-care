<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPengelola() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:dilaporkan,diproses,selesai',
        ];
    }
}
