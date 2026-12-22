<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenjualDashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    public function index(Request $request): View
    {
        $namaPenjual = $request->query('penjual');
        $data = $this->dashboardService->dataDasborPenjual($namaPenjual ?: null);

        return view('dashboard.penjual', $data);
    }
}
