<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $orders = $request->user()->orders()
            ->with('items.product:id,slug,thumbnail,preview_url')
            ->latest()
            ->paginate(10);

        return view('frontend.dashboard.purchases', compact('orders'));
    }
}
