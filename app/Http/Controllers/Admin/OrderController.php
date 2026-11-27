<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends AdminController
{
    public function index(Request $request): View
    {
        return view('admin.orders.index', [
            'orders' => Order::with('user:id,name')->withCount('items')
                ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
                ->when($request->query('q'), fn ($q, $term) => $q->where(fn ($w) => $w->where('number', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")))
                ->latest()->paginate(20)->withQueryString(),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items.product', 'user')]);
    }
}
