<?php

namespace Tests\Feature\Marketplace;

use App\Mail\AuthorApplicationReviewed;
use App\Mail\AuthorApplicationSubmitted;
use App\Models\AuthorApplication;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesMarketplaceData;
use Tests\TestCase;

class AuthorTest extends TestCase
{
    use CreatesMarketplaceData, RefreshDatabase;

    private function productPayload(array $o = []): array
    {
        return $o + ['title' => 'My Theme', 'category_id' => $this->category()->id, 'description' => 'A description', 'price' => 25,
            'features_text' => "Fast\nClean", 'tags_text' => 'Html, Test', 'thumbnail' => UploadedFile::fake()->image('t.jpg', 800, 450)];
    }

    public function test_seller_area_is_author_only(): void
    {
        $u = $this->buyer();
        foreach (['/dashboard/products', '/dashboard/products/create', '/dashboard/sales'] as $url) {
            $this->actingAs($u)->get($url)->assertRedirect(route('author-application.show'));
        }
    }

    public function test_author_crud_and_review_cycle(): void
    {
        Storage::fake('public');
        $a = $this->author();
        $this->actingAs($a)->post('/dashboard/products', $this->productPayload())->assertRedirect(route('author.products.index'));
        $p = Product::where('title', 'My Theme')->firstOrFail();
        $this->assertSame('pending', $p->status);
        $this->assertSame(['Fast', 'Clean'], $p->features);
        $this->assertSame(['html', 'test'], $p->tags);
        Storage::disk('public')->assertExists(substr($p->thumbnail, strlen('storage/')));

        $p->update(['status' => 'approved']);
        $this->actingAs($a)->put('/dashboard/products/'.$p->slug, $this->productPayload(['title' => 'My Theme v2', 'thumbnail' => null]))->assertRedirect();
        $this->assertSame('pending', $p->fresh()->status);
        $this->assertSame('My Theme v2', $p->fresh()->title);

        $this->actingAs($this->author())->get('/dashboard/products/'.$p->slug.'/edit')->assertNotFound();

        $this->actingAs($a)->delete('/dashboard/products/'.$p->slug)->assertRedirect();
        $this->assertModelMissing($p);
    }

    public function test_sold_products_cannot_be_deleted(): void
    {
        $a = $this->author();
        $p = $this->product($a);
        $this->paidSale($this->buyer(), $p);
        $this->actingAs($a)->delete('/dashboard/products/'.$p->slug);
        $this->assertModelExists($p);
    }

    public function test_author_application_workflow(): void
    {
        Mail::fake();
        $u = $this->buyer();
        $data = ['specialty' => 'UI kits', 'portfolio_url' => 'https://example.com', 'about' => str_repeat('Experienced designer. ', 3), 'terms' => '1'];
        $this->actingAs($u)->post('/dashboard/become-author', $data)->assertRedirect(route('author-application.show'));
        $this->actingAs($u)->post('/dashboard/become-author', $data);
        $this->assertSame(1, AuthorApplication::count());
        Mail::assertSent(AuthorApplicationSubmitted::class);

        $app = AuthorApplication::first();
        $admin = $this->admin();
        $this->actingAs($admin, 'admin')->patch(route('admin.author-applications.review', $app), ['decision' => 'reject'])->assertSessionHasErrors('admin_note');
        $this->actingAs($admin, 'admin')->patch(route('admin.author-applications.review', $app), ['decision' => 'reject', 'admin_note' => 'More samples']);
        $this->assertSame('rejected', $app->fresh()->status);
        $this->assertFalse($u->fresh()->isAuthor());

        $this->actingAs($u)->post('/dashboard/become-author', $data);
        $second = AuthorApplication::latest('id')->first();
        $this->actingAs($admin, 'admin')->patch(route('admin.author-applications.review', $second), ['decision' => 'approve']);
        $this->assertTrue($u->fresh()->isAuthor());
        Mail::assertSent(AuthorApplicationReviewed::class, 2);
        $this->actingAs($u->fresh())->get('/dashboard/products/create')->assertOk();
    }
}
