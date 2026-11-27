<?php

namespace App\Services\Dashboard;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Models\OrderItem;
use App\Models\User;

/** Read model for the buyer/author dashboard home. */
class UserDashboardService
{
    public function overview(User $user): array
    {
        $paidOrders = $user->orders()->where('status', OrderStatus::Paid->value);

        $data = [
            'user' => $user,
            'buyer' => [
                'orders' => (clone $paidOrders)->count(),
                'spent' => (float) (clone $paidOrders)->sum('total'),
                'items' => OrderItem::whereIn('order_id', (clone $paidOrders)->select('id'))->count(),
            ],
            'recentOrders' => $user->orders()->withCount('items')->latest()->limit(5)->get(),
        ];

        if ($user->isAuthor()) {
            $sales = OrderItem::where('author_id', $user->id)
                ->whereHas('order', fn ($q) => $q->where('status', OrderStatus::Paid->value));

            $data['author'] = [
                'products' => $user->products()->count(),
                'approved' => $user->products()->where('status', ProductStatus::Approved->value)->count(),
                'pending' => $user->products()->where('status', ProductStatus::Pending->value)->count(),
                'sales' => (clone $sales)->count(),
                'gross' => (float) (clone $sales)->sum('price'),
                'earnings' => (float) (clone $sales)->sum('author_earning'),
            ];
            $data['recentSales'] = (clone $sales)->with('order:id,number,name,paid_at')->latest()->limit(5)->get();
        }

        return $data;
    }

    /** Author sales history + all-time totals for the Sales page. */
    public function authorSales(User $author): array
    {
        $base = OrderItem::where('author_id', $author->id)
            ->whereHas('order', fn ($q) => $q->where('status', OrderStatus::Paid->value));

        return [
            'sales' => (clone $base)->with(['order:id,number,name,email,paid_at', 'product:id,slug'])->latest()->paginate(15),
            'totalEarnings' => (float) (clone $base)->sum('author_earning'),
            'grossSales' => (float) (clone $base)->sum('price'),
            'totalSales' => (clone $base)->count(),
        ];
    }
}
