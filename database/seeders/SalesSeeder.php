<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Demo sales history: buyers place PAID orders for authors' products and some of them leave
 * reviews. Product sales/ratings and author total_sales/balance are then computed from this
 * real data, so every number on the site matches the database.
 */
class SalesSeeder extends Seeder
{
    private const COMMENTS = [
        5 => ['Excellent quality, saved me days of work.', 'Clean code and great documentation. Highly recommended!', 'Exactly what I needed — the author was very helpful.', 'Beautiful design, easy to customise.'],
        4 => ['Very good product, a few small things to tweak.', 'Solid template, support answered quickly.', 'Great value for the price.'],
        3 => ['Does the job, documentation could be better.', 'Decent, but needed some fixes for my use case.'],
        2 => ['Not as flexible as I expected.', 'Had some bugs out of the box.'],
        1 => ['Did not work for me, requested support.'],
    ];

    public function run(): void
    {
        \Illuminate\Database\Eloquent\Model::unguard(); // seed historical created_at/paid_at

        $buyers = User::factory()->count(30)->create(['user_type' => 'user'])
            ->push(User::where('email', 'user@user.com')->first())
            ->filter()->values();
        $share = (float) config('payments.author_share');

        DB::transaction(function () use ($buyers, $share) {
            foreach (Product::published()->get() as $product) {
                // Popular products sell more; between 0 and 14 sales each.
                $salesCount = fake()->biasedNumberBetween(0, 14, fn ($x) => 1 - $x);
                $productBuyers = $buyers->where('id', '!=', $product->user_id)->shuffle()->take($salesCount);

                foreach ($productBuyers as $buyer) {
                    $paidAt = fake()->dateTimeBetween(max($product->created_at, now()->subMonths(6)), 'now');
                    $price = $product->currentPrice();

                    $order = Order::create([
                        'user_id' => $buyer->id,
                        'email' => $buyer->email,
                        'name' => $buyer->name,
                        'status' => Order::STATUS_PAID,
                        'subtotal' => $price,
                        'total' => $price,
                        'currency' => config('payments.currency'),
                        'payment_driver' => 'test',
                        'payment_reference' => 'seed_'.fake()->unique()->bothify('????????????'),
                        'paid_at' => $paidAt,
                        'created_at' => $paidAt,
                        'updated_at' => $paidAt,
                    ]);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'author_id' => $product->user_id,
                        'title' => $product->title,
                        'price' => $price,
                        'author_earning' => round($price * $share, 2),
                        'created_at' => $paidAt,
                        'updated_at' => $paidAt,
                    ]);

                    // ~65% of buyers leave a review, mostly positive.
                    if (fake()->boolean(65)) {
                        $rating = fake()->randomElement([5, 5, 5, 4, 4, 4, 3, 2, 1]);
                        Review::withoutEvents(fn () => Review::create([
                            'product_id' => $product->id,
                            'user_id' => $buyer->id,
                            'rating' => $rating,
                            'comment' => fake()->randomElement(self::COMMENTS[$rating]),
                            'created_at' => fake()->dateTimeBetween($paidAt, 'now'),
                        ]));
                    }
                }
            }
        });

        \Illuminate\Database\Eloquent\Model::reguard();

        self::recalculate();
    }

    /** Recompute every denormalised counter from orders/reviews. Safe to run any time. */
    public static function recalculate(): void
    {
        Product::query()->each(fn (Product $p) => $p->refreshStats());

        // Wallet history: one "earning" transaction per paid sale that does not have one yet.
        OrderItem::with('order')->whereHas('order', fn ($q) => $q->where('status', Order::STATUS_PAID))
            ->whereNotNull('author_id')
            ->each(function (OrderItem $item) {
                \App\Models\WalletTransaction::firstOrCreate(
                    ['type' => 'earning', 'order_id' => $item->order_id, 'user_id' => $item->author_id, 'reference' => $item->order->number.'#'.$item->id],
                    ['amount' => $item->author_earning, 'status' => 'completed', 'method' => 'system', 'meta' => ['product' => $item->title],
                     'processed_at' => $item->order->paid_at, 'created_at' => $item->order->paid_at, 'updated_at' => $item->order->paid_at],
                );
            });

        $sales = OrderItem::whereHas('order', fn ($q) => $q->where('status', Order::STATUS_PAID))
            ->selectRaw('author_id, COUNT(*) as sales')->groupBy('author_id')->pluck('sales', 'author_id');

        $wallet = app(\App\Contracts\Finance\WalletServiceInterface::class);
        User::query()->each(function (User $u) use ($sales, $wallet) {
            $u->forceFill(['total_sales' => (int) ($sales[$u->id] ?? 0)])->saveQuietly();
            $wallet->recalculate($u);
        });
    }
}
