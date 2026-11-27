<?php

namespace App\Http\Controllers\Frontend;

use App\Contracts\Commerce\CartInterface;
use App\Http\Controllers\Controller;
use App\Services\Dashboard\UserDashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, UserDashboardService $dashboard, CartInterface $cart): View
    {
        return view('frontend.dashboard.index', $dashboard->overview($request->user()) + ['cartCount' => $cart->count()]);
    }
}
