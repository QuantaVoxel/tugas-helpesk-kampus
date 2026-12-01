<?php

namespace App\Http\Controllers;

use App\Services\DashboardMetricsService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Display the helpdesk dashboard with KPI metrics, recent tickets, and status distribution.
     */
    public function index(DashboardMetricsService $dashboardMetrics): View
    {
        return view('dashboard', $dashboardMetrics->getDashboardData());
    }
}
