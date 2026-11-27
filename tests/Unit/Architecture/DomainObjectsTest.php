<?php

namespace Tests\Unit\Architecture;

use App\DTOs\PayoutDetails;
use App\DTOs\ProductFilters;
use App\Enums\PayoutMethod;
use App\Enums\WalletTransactionType;
use App\Models\Order;
use App\Models\Product;
use App\Services\Payments\TestGateway;
use PHPUnit\Framework\TestCase;

class DomainObjectsTest extends TestCase
{
    public function test_model_constants_come_from_enums(): void
    {
        $this->assertSame('approved', Product::STATUS_APPROVED);
        $this->assertSame('paid', Order::STATUS_PAID);
        $this->assertSame(['bank', 'paypal'], PayoutMethod::values());
    }

    public function test_wallet_type_credit_debit(): void
    {
        $this->assertTrue(WalletTransactionType::Earning->isCredit());
        $this->assertTrue(WalletTransactionType::Deposit->isCredit());
        $this->assertFalse(WalletTransactionType::Withdrawal->isCredit());
        $this->assertFalse(WalletTransactionType::Purchase->isCredit());
    }

    public function test_payout_details_normalises_account(): void
    {
        $p = PayoutDetails::fromArray(['payout_method' => 'bank', 'payout_account' => ' ro49 aaaa 1b31 0075 9384 0000 ']);
        $this->assertSame(PayoutMethod::Bank, $p->method);
        $this->assertSame('RO49AAAA1B31007593840000', $p->account);
        $this->assertSame(['method' => 'bank', 'account' => 'RO49AAAA1B31007593840000'], $p->toArray());
        $this->assertSame('email', PayoutMethod::PayPal->accountRule());
        $this->assertSame(1, preg_match(substr(PayoutMethod::Bank->accountRule(), 6), 'RO49AAAA1B31007593840000'));
    }

    public function test_product_filters_dto(): void
    {
        $f = ProductFilters::fromArray(['q' => 'html', 'rating' => '4', 'min_price' => '10']);
        $this->assertSame('latest', $f->sort);
        $this->assertSame(4, $f->minRating);
        $this->assertSame(10.0, $f->minPrice);
        $this->assertSame(['q' => 'html', 'rating' => 4, 'min_price' => 10.0], $f->toArray());
    }

    public function test_test_gateway_card_rules(): void
    {
        $this->assertTrue(TestGateway::approves('approve', '4242 4242 4242 4242'));
        $this->assertFalse(TestGateway::approves('approve', '4000 0000 0000 0002'));
        $this->assertFalse(TestGateway::approves('decline', '4242424242424242'));
        $this->assertStringStartsWith('test_', TestGateway::reference());
    }
}
