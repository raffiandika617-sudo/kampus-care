<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Gedung;
use Illuminate\Http\Request;

class GedungController extends Controller
{
    public function index()
    {
        return Gedung::orderBy('nama')->get(['id', 'nama', 'jumlah_lantai']);
    }

    public function fasilitas(Request $request)
    {
        return Fasilitas::where('gedung_id', $request->gedung_id)
            ->orderBy('lantai')
            ->get(['id', 'nama', 'kategori', 'lantai']);
    }
}
