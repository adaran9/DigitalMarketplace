<?php

namespace App\Services\Dashboard;

use App\Contracts\Finance\PlatformRevenueInterface;
use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

/** Read model for the admin dashboard. */
class AdminDashboardService
{
    public function __construct(private readonly PlatformRevenueInterface $revenue) {}

    public function overview(): array
    {
        $paid = Order::where('status', OrderStatus::Paid->value);

        return [
            'stats' => [
                'revenue' => (float) (clone $paid)->sum('total'),
                'commission' => $this->revenue->summary()['available'],
                'orders' => (clone $paid)->count(),
                'customers' => User::count(),
                'authors' => User::where('user_type', 'author')->count(),
                'products' => Product::where('status', ProductStatus::Approved->value)->count(),
                'pending' => Product::where('status', ProductStatus::Pending->value)->count(),
                'unread' => ContactMessage::whereNull('read_at')->count(),
            ],
            'latestOrders' => Order::with('user:id,name')->latest()->limit(8)->get(),
            'pendingProducts' => Product::with('author:id,name')->where('status', ProductStatus::Pending->value)->latest()->limit(5)->get(),
        ];
    }
}
