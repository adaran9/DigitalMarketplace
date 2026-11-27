<?php

namespace App\Http\Controllers\Admin;

use App\Services\Dashboard\AdminDashboardService;
use Illuminate\View\View;

class DashboardController extends AdminController
{
    public function index(AdminDashboardService $dashboard): View
    {
        return view('admin.dashboard.index', $dashboard->overview());
    }
}
