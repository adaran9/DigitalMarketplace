<?php

namespace Tests\Concerns;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/** Model-level fixtures (independent of the service layer under test). */
trait CreatesMarketplaceData
{
    protected function buyer(array $attrs = []): User
    {
        return User::factory()->create($attrs + ['user_type' => 'user', 'balance' => 0]);
    }

    protected function author(array $attrs = []): User
    {
        return User::factory()->author()->create($attrs + ['balance' => 0]);
    }

    protected function admin(): Admin
    {
        return Admin::create(['name' => 'Admin', 'email' => 'admin'.uniqid().'@test.com', 'password' => Hash::make('password')]);
    }

    protected function category(): Category
    {
        return Category::factory()->create();
    }

    protected function product(?User $author = null, array $attrs = []): Product
    {
        return Product::factory()->create($attrs + [   // explicit attributes win over defaults
            'user_id' => ($author ?? $this->author())->id,
            'category_id' => $this->category()->id,
            'price' => 40,
            'sale_price' => null,
            'status' => Product::STATUS_APPROVED,
        ]);
    }

    /** Insert a paid sale directly (no services involved). */
    protected function paidSale(User $buyer, Product $product, ?\DateTimeInterface $paidAt = null): Order
    {
        $paidAt ??= now();
        $order = Order::create([
            'user_id' => $buyer->id, 'email' => $buyer->email, 'name' => $buyer->name, 'status' => Order::STATUS_PAID,
            'subtotal' => $product->price, 'total' => $product->price, 'currency' => 'usd', 'payment_driver' => 'test',
            'payment_reference' => 'fixture', 'paid_at' => $paidAt,
        ]);
        OrderItem::create([
            'order_id' => $order->id, 'product_id' => $product->id, 'author_id' => $product->user_id,
            'title' => $product->title, 'price' => $product->price, 'author_earning' => round($product->price * 0.75, 2),
        ]);

        return $order;
    }
}
