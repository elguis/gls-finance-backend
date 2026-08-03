<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminDashboardService;

class DashboardController extends Controller
{
    /**
     * Dashboard administrateur
     */
    public function index(
        AdminDashboardService $dashboardService
    )
    {
        return response()->json([
            'success' => true,
            'data' => $dashboardService->statistics()
        ]);
    }
}
