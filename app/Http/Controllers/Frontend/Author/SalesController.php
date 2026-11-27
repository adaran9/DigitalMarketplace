<?php

namespace App\Http\Controllers\Frontend\Author;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\UserDashboardService;
use App\Services\Finance\Analytics\SalesMetricsFactory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesController extends Controller
{
    public function index(Request $request, UserDashboardService $dashboard, SalesMetricsFactory $metrics): View
    {
        $author = $request->user();

        return view('frontend.dashboard.author.sales',
            $dashboard->authorSales($author) + $metrics->report($metrics->forAuthor($author), $request->query('period')));
    }
}
