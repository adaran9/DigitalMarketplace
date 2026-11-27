<?php

namespace Tests\Feature\Marketplace;

use App\Models\ContactMessage;
use App\Models\PlatformPayout;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CreatesMarketplaceData;
use Tests\TestCase;

class DashboardAndAdminTest extends TestCase
{
    use CreatesMarketplaceData, RefreshDatabase;

    public function test_user_dashboard_pages_and_profile_updates(): void
    {
        $a = $this->author();
        $this->paidSale($this->buyer(), $this->product($a));
        foreach (['/dashboard', '/dashboard/purchases', '/dashboard/wallet', '/profile', '/profile/edit', '/dashboard/products', '/dashboard/sales', '/dashboard/sales?period=30d', '/dashboard/sales?period=90d'] as $url) {
            $this->actingAs($a)->get($url)->assertOk();
        }
        $this->actingAs($a)->patch('/profile', ['name' => 'New Name', 'email' => $a->email, 'city' => 'Iasi'])->assertRedirect(route('profile.edit'));
        $this->assertSame('Iasi', $a->fresh()->city);

        $a->update(['password' => Hash::make('old-password-1')]);
        $this->actingAs($a)->put('/password', ['current_password' => 'old-password-1', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('new-password-1', $a->fresh()->password));
    }

    public function test_admin_pages_render(): void
    {
        $admin = $this->admin();
        $this->paidSale($this->buyer(), $this->product());
        ContactMessage::create(['name' => 'A', 'email' => 'a@a.com', 'subject' => 'S', 'message' => 'M']);
        foreach (['/admin/dashboard', '/admin/products', '/admin/orders', '/admin/users', '/admin/messages', '/admin/newsletter', '/admin/author-applications',
            '/admin/withdrawals', '/admin/withdrawals?status=', '/admin/revenue', '/admin/revenue?period=30d', '/admin/revenue?period=90d', '/admin/profile/edit'] as $url) {
            $this->actingAs($admin, 'admin')->get($url)->assertOk();
        }
        $this->get('/admin/dashboard')->assertOk(); // still logged in as admin guard
        auth('admin')->logout();
        $this->get('/admin/dashboard')->assertRedirect();
    }

    public function test_admin_moderation_actions(): void
    {
        $admin = $this->admin();
        $p = $this->product();
        $this->actingAs($admin, 'admin')->patch(route('admin.products.status', $p), ['status' => 'rejected']);
        $this->assertSame('rejected', $p->fresh()->status);
        $older = $this->product(null, ['is_featured' => true, 'featured_at' => now()->subDay(), 'created_at' => now()]);
        $p->refresh()->forceFill(['status' => 'approved', 'created_at' => now()->subYear()])->save();
        $this->actingAs($admin, 'admin')->patch(route('admin.products.featured', $p));
        $this->assertTrue($p->fresh()->is_featured);
        $this->assertNotNull($p->fresh()->featured_at);
        // Just featured (even though created long ago) → first in "Highlighted Products".
        $featured = app(\App\Contracts\Catalog\ProductCatalogInterface::class)->homeSections()['featured'];
        $this->assertSame([$p->id, $older->id], $featured->pluck('id')->all());
        $this->actingAs($admin, 'admin')->patch(route('admin.products.featured', $p));
        $this->assertNull($p->fresh()->featured_at);

        $u = $this->buyer();
        $this->actingAs($admin, 'admin')->patch(route('admin.users.type', $u), ['user_type' => 'author']);
        $this->assertTrue($u->fresh()->isAuthor());

        $m = ContactMessage::create(['name' => 'A', 'email' => 'a@a.com', 'subject' => 'S', 'message' => 'M']);
        $this->actingAs($admin, 'admin')->get(route('admin.messages.show', $m))->assertOk();
        $this->assertNotNull($m->fresh()->read_at);
    }

    public function test_admin_credentials_on_user_login_point_to_admin_login(): void
    {
        $admin = $this->admin();
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => __('This is an admin account. Please sign in from the admin login page.')]);
        $this->assertGuest();
    }

    public function test_admin_settles_pending_withdrawals(): void
    {
        $admin = $this->admin();
        $a = $this->author();
        WalletTransaction::create(['user_id' => $a->id, 'type' => 'earning', 'amount' => 100, 'status' => 'completed', 'method' => 'system']);
        $w = WalletTransaction::create(['user_id' => $a->id, 'type' => 'withdrawal', 'amount' => -40, 'status' => 'pending', 'method' => 'stripe', 'meta' => ['method' => 'bank', 'account' => 'X']]);
        $a->update(['balance' => 60]);

        $this->actingAs($admin, 'admin')->patch(route('admin.withdrawals.settle', $w), ['decision' => 'reject']);
        $this->assertSame('cancelled', $w->fresh()->status);
        $this->assertEquals(100, (float) $a->fresh()->balance);
    }

    public function test_platform_revenue_and_owner_withdrawal(): void
    {
        $admin = $this->admin();
        $this->paidSale($this->buyer(), $this->product(null, ['price' => 100]));   // commission 25
        $this->actingAs($admin, 'admin')->post(route('admin.revenue.withdraw'), ['amount' => 26, 'method' => 'bank', 'account' => 'RO49AAAA1B31007593840000'])->assertSessionHasErrors('amount');
        $this->actingAs($admin, 'admin')->post(route('admin.revenue.withdraw'), ['amount' => 25, 'method' => 'bank', 'account' => 'RO49AAAA1B31007593840000'])->assertSessionHasNoErrors();
        $this->assertEquals(25, (float) PlatformPayout::sum('amount'));
        $this->actingAs($admin, 'admin')->get('/admin/revenue')->assertSee('$0.00');
    }
}
