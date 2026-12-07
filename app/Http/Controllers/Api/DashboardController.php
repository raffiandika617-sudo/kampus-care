<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LaporanService;

class DashboardController extends Controller
{
    public function __invoke(LaporanService $service)
    {
        return $service->dashboard();
    }
}
