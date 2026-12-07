<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLaporanRequest;
use App\Http\Requests\UpdateStatusRequest;
use App\Http\Resources\LaporanResource;
use App\Models\Laporan;
use App\Services\LaporanService;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function __construct(private LaporanService $service) {}

    public function index(Request $request)
    {
        return LaporanResource::collection($this->service->filter($request->all()));
    }

    public function show(Laporan $laporan)
    {
        return new LaporanResource($laporan->load(['fasilitas.gedung', 'user']));
    }

    public function store(StoreLaporanRequest $request)
    {
        $laporan = $this->service->buat(
            $request->validated(),
            $request->user()->id,
            $request->file('foto')
        );

        return (new LaporanResource($laporan->load(['fasilitas.gedung', 'user'])))
            ->response()
            ->setStatusCode(201);
    }

    public function updateStatus(UpdateStatusRequest $request, Laporan $laporan)
    {
        $laporan = $this->service->ubahStatus($laporan, $request->status);

        return new LaporanResource($laporan->load(['fasilitas.gedung', 'user']));
    }
}
