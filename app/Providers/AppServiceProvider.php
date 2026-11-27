<?php

namespace App\Providers;

use App\Contracts\Commerce\CartInterface;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/** Presentation-level wiring (view composers). Domain bindings live in DomainServiceProvider. */
class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('frontend.layouts.header', function ($view) {
            $view->with([
                'cartCount' => app(CartInterface::class)->count(),
                'menuCategories' => Category::active()->roots()
                    ->with(['children' => fn ($q) => $q->active()])
                    ->orderBy('sort_order')
                    ->get(),
            ]);
        });
    }
}
