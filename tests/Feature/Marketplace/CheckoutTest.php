<?php

namespace Tests\Feature\Marketplace;

use App\Mail\NewOrderNotification;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\CreatesMarketplaceData;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use CreatesMarketplaceData, RefreshDatabase;

    public function test_cart_add_and_remove(): void
    {
        $p = $this->product();
        $this->post('/cart/'.$p->slug)->assertRedirect();
        $this->get('/cart')->assertSee($p->title);
        $this->delete('/cart/'.$p->slug)->assertRedirect();
        $this->get('/cart')->assertSee('Your cart is empty');
    }

    public function test_checkout_requires_login(): void
    {
        $this->get('/checkout')->assertRedirect('/login');
    }

    public function test_card_checkout_via_test_gateway_pays_order_and_credits_author(): void
    {
        Mail::fake();
        $author = $this->author();
        $p = $this->product($author, ['price' => 40]);
        $buyer = $this->buyer();

        $this->actingAs($buyer)->post('/cart/'.$p->slug);
        $res = $this->actingAs($buyer)->post('/checkout', ['pay_with' => 'card']);
        $order = Order::latest('id')->first();
        $res->assertRedirect(route('checkout.test-gateway', $order));

        $this->actingAs($buyer)->post(route('checkout.test-gateway.process', $order), ['outcome' => 'approve', 'card_number' => '4242424242424242'])
            ->assertRedirect(route('checkout.success', $order));

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertSame(1, $p->fresh()->sales_count);
        $this->assertEquals(30.00, (float) $author->fresh()->balance);          // 75% of 40
        $this->assertDatabaseHas('wallet_transactions', ['user_id' => $author->id, 'type' => 'earning', 'amount' => 30.00]);
        Mail::assertSent(OrderConfirmation::class);
        Mail::assertSent(NewOrderNotification::class);
        $this->actingAs($buyer)->get(route('checkout.success', $order))->assertSee('Payment successful');
        $this->actingAs($buyer)->get('/cart')->assertSee('Your cart is empty');
    }

    public function test_declined_card_marks_order_failed(): void
    {
        $p = $this->product();
        $buyer = $this->buyer();
        $this->actingAs($buyer)->post('/cart/'.$p->slug);
        $this->actingAs($buyer)->post('/checkout', ['pay_with' => 'card']);
        $order = Order::latest('id')->first();
        $this->actingAs($buyer)->post(route('checkout.test-gateway.process', $order), ['outcome' => 'approve', 'card_number' => '4000 0000 0000 0002']);
        $this->assertSame('failed', $order->fresh()->status);
    }

    public function test_wallet_payment_and_insufficient_balance(): void
    {
        $p = $this->product(null, ['price' => 40]);
        $poor = $this->buyer();
        $this->actingAs($poor)->post('/cart/'.$p->slug);
        $this->actingAs($poor)->post('/checkout', ['pay_with' => 'wallet'])->assertRedirect(route('checkout.show'));
        $this->assertSame('cancelled', Order::latest('id')->first()->status);

        $rich = $this->buyer();
        WalletTransaction::create(['user_id' => $rich->id, 'type' => 'deposit', 'amount' => 100, 'status' => 'completed', 'method' => 'test']);
        $rich->update(['balance' => 100]);
        $this->actingAs($rich)->post('/cart/'.$p->slug);
        $this->actingAs($rich)->post('/checkout', ['pay_with' => 'wallet']);
        $order = Order::latest('id')->first();
        $this->assertSame('paid', $order->status);
        $this->assertSame('wallet', $order->payment_driver);
        $this->assertEquals(60.00, (float) $rich->fresh()->balance);
    }

    public function test_other_users_cannot_see_an_order(): void
    {
        $order = $this->paidSale($this->buyer(), $this->product());
        $this->actingAs($this->buyer())->get(route('checkout.success', $order))->assertNotFound();
    }
}
