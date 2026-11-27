<?php

namespace App\Providers;

use App\Contracts\Authors\AuthorApplicationServiceInterface;
use App\Contracts\Authors\AuthorProductServiceInterface;
use App\Contracts\Catalog\ProductCatalogInterface;
use App\Contracts\Commerce\CartInterface;
use App\Contracts\Commerce\CheckoutServiceInterface;
use App\Contracts\Engagement\ContactServiceInterface;
use App\Contracts\Engagement\NewsletterServiceInterface;
use App\Contracts\Engagement\ReviewServiceInterface;
use App\Contracts\Finance\PlatformRevenueInterface;
use App\Contracts\Finance\WalletServiceInterface;
use App\Contracts\Media\ImageStorageInterface;
use App\Contracts\Payments\DepositGatewayInterface;
use App\Contracts\Payments\PaymentGatewayInterface;
use App\Models\Order;
use App\Models\Product;
use App\Models\WalletTransaction;
use App\Policies\OrderPolicy;
use App\Policies\ProductPolicy;
use App\Policies\WalletTransactionPolicy;
use App\Services\Authors\AuthorApplicationService;
use App\Services\Authors\AuthorProductService;
use App\Services\Catalog\ProductCatalogService;
use App\Services\Commerce\CheckoutService;
use App\Services\Commerce\SessionCart;
use App\Services\Engagement\ContactService;
use App\Services\Engagement\NewsletterService;
use App\Services\Engagement\ReviewService;
use App\Services\Finance\PlatformRevenueService;
use App\Services\Finance\WalletService;
use App\Services\Media\PublicImageStorage;
use App\Services\Payments\AbstractPaymentGateway;
use App\Services\Payments\StripeGateway;
use App\Services\Payments\TestGateway;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

/** Wires contracts to implementations and registers authorization policies. */
class DomainServiceProvider extends ServiceProvider
{
    /** Stateless services: one instance per request/container. */
    public array $singletons = [
        ProductCatalogInterface::class => ProductCatalogService::class,
        WalletServiceInterface::class => WalletService::class,
        PlatformRevenueInterface::class => PlatformRevenueService::class,
        AuthorProductServiceInterface::class => AuthorProductService::class,
        AuthorApplicationServiceInterface::class => AuthorApplicationService::class,
        NewsletterServiceInterface::class => NewsletterService::class,
        ContactServiceInterface::class => ContactService::class,
        ReviewServiceInterface::class => ReviewService::class,
        ImageStorageInterface::class => PublicImageStorage::class,
        CheckoutServiceInterface::class => CheckoutService::class,
    ];

    public function register(): void
    {
        // The configured driver handles both card checkout and wallet top-ups/payouts.
        $this->app->singleton(AbstractPaymentGateway::class, fn () => match (config('payments.driver')) {
            'stripe' => new StripeGateway((string) config('payments.stripe.secret')),
            default => new TestGateway(),
        });
        $this->app->alias(AbstractPaymentGateway::class, PaymentGatewayInterface::class);
        $this->app->alias(AbstractPaymentGateway::class, DepositGatewayInterface::class);

        // The cart lives in the session, so it is scoped to the current request.
        $this->app->scoped(CartInterface::class, fn ($app) => new SessionCart($app['session.store']));
    }

    public function boot(): void
    {
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(WalletTransaction::class, WalletTransactionPolicy::class);
    }
}
