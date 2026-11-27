<?php

namespace Tests\Feature\Marketplace;

use App\Mail\ContactMessageConfirmation;
use App\Mail\ContactMessageReceived;
use App\Mail\NewsletterWelcome;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\CreatesMarketplaceData;
use Tests\TestCase;

class EngagementTest extends TestCase
{
    use CreatesMarketplaceData, RefreshDatabase;

    public function test_only_buyers_can_review_and_stats_update(): void
    {
        $p = $this->product();
        $buyer = $this->buyer();
        $this->paidSale($buyer, $p);

        $this->actingAs($this->buyer())->post('/products/'.$p->slug.'/reviews', ['rating' => 1])->assertForbidden();
        $this->actingAs($buyer)->post('/products/'.$p->slug.'/reviews', ['rating' => 4, 'comment' => 'Nice'])->assertRedirect();
        $this->actingAs($buyer)->post('/products/'.$p->slug.'/reviews', ['rating' => 2]);   // edit, not duplicate
        $p->refresh();
        $this->assertSame(1, $p->rating_count);
        $this->assertEquals(2.0, $p->rating);
        $this->get('/products/'.$p->slug)->assertSee('Verified purchase');
    }

    public function test_newsletter_subscribe_duplicate_invalid_and_unsubscribe(): void
    {
        Mail::fake();
        $this->postJson('/newsletter', ['email' => 'Reader@Example.com'])->assertOk()->assertJsonPath('already', false);
        $this->postJson('/newsletter', ['email' => 'reader@example.com'])->assertOk()->assertJsonPath('already', true);
        $this->postJson('/newsletter', ['email' => 'bad'])->assertStatus(422);
        Mail::assertSent(NewsletterWelcome::class, 1);

        $s = NewsletterSubscriber::firstOrFail();
        $this->get(route('newsletter.unsubscribe', $s->token))->assertOk()->assertSee('unsubscribed');
        $this->assertNotNull($s->fresh()->unsubscribed_at);
    }

    public function test_contact_form_stores_and_emails(): void
    {
        Mail::fake();
        $this->post('/contact', ['name' => 'A', 'email' => 'a@example.com', 'subject' => 'Hi', 'message' => 'Hello'])->assertRedirect(route('contact'));
        $this->assertDatabaseHas('contact_messages', ['email' => 'a@example.com']);
        Mail::assertSent(ContactMessageReceived::class);
        Mail::assertSent(ContactMessageConfirmation::class);
        $this->post('/contact', ['email' => 'x'])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_locale_switch(): void
    {
        $this->get('/locale/ro')->assertRedirect();
        $this->get('/')->assertSee('Acasă');
        $this->get('/locale/xx')->assertNotFound();
    }
}
