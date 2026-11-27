<?php

namespace Tests\Feature\Marketplace;

use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesMarketplaceData;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use CreatesMarketplaceData, RefreshDatabase;

    private function fund($user, float $amount): void
    {
        WalletTransaction::create(['user_id' => $user->id, 'type' => 'deposit', 'amount' => $amount, 'status' => 'completed', 'method' => 'test']);
        $user->update(['balance' => $amount]);
    }

    public function test_deposit_via_test_gateway(): void
    {
        $u = $this->buyer();
        $this->actingAs($u)->get('/dashboard/wallet')->assertOk();
        $this->actingAs($u)->post('/dashboard/wallet/deposit', ['amount' => 50]);
        $tx = WalletTransaction::latest('id')->first();
        $this->assertSame('pending', $tx->status);
        $this->actingAs($u)->post(route('wallet.test-gateway.process', $tx), ['outcome' => 'approve', 'card_number' => '4242'])
            ->assertRedirect(route('wallet.deposit.success', $tx));
        $this->assertEquals(50, (float) $u->fresh()->balance);
        $this->assertSame('completed', $tx->fresh()->status);
    }

    public function test_declined_and_invalid_deposits(): void
    {
        $u = $this->buyer();
        $this->actingAs($u)->post('/dashboard/wallet/deposit', ['amount' => 1])->assertSessionHasErrors('amount');
        $this->actingAs($u)->post('/dashboard/wallet/deposit', ['amount' => 30]);
        $tx = WalletTransaction::latest('id')->first();
        $this->actingAs($u)->post(route('wallet.test-gateway.process', $tx), ['outcome' => 'decline']);
        $this->assertSame('failed', $tx->fresh()->status);
        $this->assertEquals(0, (float) $u->fresh()->balance);
    }

    public function test_cannot_use_someone_elses_deposit(): void
    {
        $owner = $this->buyer();
        $this->actingAs($owner)->post('/dashboard/wallet/deposit', ['amount' => 30]);
        $tx = WalletTransaction::latest('id')->first();
        $this->actingAs($this->buyer())->post(route('wallet.test-gateway.process', $tx), ['outcome' => 'approve'])->assertNotFound();
    }

    public function test_author_withdrawal_rules(): void
    {
        $a = $this->author();
        $this->fund($a, 100);
        $this->actingAs($a)->post('/dashboard/wallet/withdraw', ['amount' => 500, 'payout_method' => 'bank', 'payout_account' => 'RO49AAAA1B31007593840000'])->assertSessionHasErrors('amount');
        $this->actingAs($a)->post('/dashboard/wallet/withdraw', ['amount' => 5, 'payout_method' => 'bank', 'payout_account' => 'RO49AAAA1B31007593840000'])->assertSessionHasErrors('amount');
        $this->actingAs($a)->post('/dashboard/wallet/withdraw', ['amount' => 20, 'payout_method' => 'bank', 'payout_account' => 'nope'])->assertSessionHasErrors('payout_account');
        $this->actingAs($a)->post('/dashboard/wallet/withdraw', ['amount' => 20, 'payout_method' => 'paypal', 'payout_account' => 'me@example.com'])->assertRedirect(route('wallet.index'));
        $this->assertEquals(80, (float) $a->fresh()->balance);
        $this->assertDatabaseHas('wallet_transactions', ['user_id' => $a->id, 'type' => 'withdrawal', 'amount' => -20, 'status' => 'completed']);
    }

    public function test_buyer_cannot_withdraw(): void
    {
        $u = $this->buyer();
        $this->fund($u, 100);
        $this->actingAs($u)->post('/dashboard/wallet/withdraw', ['amount' => 20, 'payout_method' => 'paypal', 'payout_account' => 'me@example.com'])->assertRedirect(route('author-application.show'));
        $this->assertEquals(100, (float) $u->fresh()->balance);
    }
}
