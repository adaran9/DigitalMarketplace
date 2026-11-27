<?php

namespace Tests\Feature\Marketplace;

use App\Contracts\Authors\AuthorApplicationServiceInterface;
use App\Contracts\Authors\AuthorProductServiceInterface;
use App\Contracts\Catalog\ProductCatalogInterface;
use App\Contracts\Commerce\CartInterface;
use App\Contracts\Commerce\CheckoutServiceInterface;
use App\Contracts\Engagement\ContactServiceInterface;
use App\Contracts\Engagement\NewsletterServiceInterface;
use App\Contracts\Engagement\ReviewServiceInterface;
use App\Contracts\Finance\PlatformRevenueInterface;
use App\Contracts\Finance\SalesMetricsInterface;
use App\Contracts\Finance\WalletServiceInterface;
use App\Contracts\Media\ImageStorageInterface;
use App\Contracts\Payments\DepositGatewayInterface;
use App\Contracts\Payments\PaymentGatewayInterface;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\PayoutRequest;
use App\Mail\AbstractMarkdownMail;
use App\Mail\AbstractNewsletterMail;
use App\Services\BaseService;
use App\Services\Finance\Analytics\AbstractSalesMetrics;
use App\Services\Finance\Analytics\SalesMetricsFactory;
use App\Services\Payments\AbstractPaymentGateway;
use App\Services\Payments\TestGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesMarketplaceData;
use Tests\TestCase;

/** Guards the layering: every contract resolves, and the class hierarchy stays in place. */
class ArchitectureTest extends TestCase
{
    use CreatesMarketplaceData, RefreshDatabase;

    public function test_every_contract_resolves_to_an_implementation(): void
    {
        foreach ([ProductCatalogInterface::class, CartInterface::class, CheckoutServiceInterface::class, WalletServiceInterface::class,
            PlatformRevenueInterface::class, AuthorProductServiceInterface::class, AuthorApplicationServiceInterface::class,
            NewsletterServiceInterface::class, ContactServiceInterface::class, ReviewServiceInterface::class, ImageStorageInterface::class,
            PaymentGatewayInterface::class, DepositGatewayInterface::class] as $contract) {
            $this->assertInstanceOf($contract, app($contract), $contract);
        }
    }

    public function test_payment_and_deposit_gateway_are_the_same_configured_driver(): void
    {
        $this->assertInstanceOf(TestGateway::class, app(PaymentGatewayInterface::class));
        $this->assertSame(app(PaymentGatewayInterface::class), app(DepositGatewayInterface::class));
    }

    public function test_inheritance_hierarchy(): void
    {
        $this->assertTrue(is_subclass_of(TestGateway::class, AbstractPaymentGateway::class));
        $this->assertTrue(is_subclass_of(\App\Services\Payments\StripeGateway::class, AbstractPaymentGateway::class));
        $this->assertTrue(is_subclass_of(\App\Services\Finance\Analytics\PlatformSalesMetrics::class, AbstractSalesMetrics::class));
        $this->assertTrue(is_subclass_of(\App\Services\Finance\Analytics\AuthorSalesMetrics::class, AbstractSalesMetrics::class));
        $this->assertTrue(is_subclass_of(\App\Http\Requests\Finance\WithdrawRequest::class, PayoutRequest::class));
        $this->assertTrue(is_subclass_of(\App\Http\Requests\Admin\PlatformWithdrawRequest::class, PayoutRequest::class));
        $this->assertTrue(is_subclass_of(\App\Mail\NewsletterDigest::class, AbstractNewsletterMail::class));
        $this->assertTrue(is_subclass_of(\App\Mail\OrderConfirmation::class, AbstractMarkdownMail::class));
        $this->assertTrue(is_subclass_of(\App\Http\Controllers\Admin\RevenueController::class, AdminController::class));
        foreach ([\App\Services\Commerce\CheckoutService::class, \App\Services\Finance\WalletService::class, \App\Services\Authors\AuthorProductService::class] as $service) {
            $this->assertTrue(is_subclass_of($service, BaseService::class), $service);
        }
    }

    public function test_metrics_factory_scopes(): void
    {
        $author = $this->author();
        $this->paidSale($this->buyer(), $this->product($author, ['price' => 100]));
        $this->paidSale($this->buyer(), $this->product(null, ['price' => 60]));

        $factory = app(SalesMetricsFactory::class);
        $platform = $factory->forPlatform()->summary('30d');
        $mine = $factory->forAuthor($author)->summary('30d');

        $this->assertInstanceOf(SalesMetricsInterface::class, $factory->forPlatform());
        $this->assertEquals(40.0, $platform['net']['value']);   // 25% of 160
        $this->assertEquals(160.0, $platform['gross']['value']);
        $this->assertEquals(75.0, $mine['net']['value']);       // 75% of 100
        $this->assertSame(1, $mine['sales']['value']);
    }

    public function test_business_rule_exceptions_render_as_field_errors(): void
    {
        $a = $this->author();
        $this->actingAs($a)->postJson('/dashboard/wallet/withdraw', ['amount' => 50, 'payout_method' => 'paypal', 'payout_account' => 'a@b.com'])
            ->assertStatus(422)->assertJsonValidationErrors('amount');
    }
}
