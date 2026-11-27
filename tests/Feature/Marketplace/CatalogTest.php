<?php

namespace Tests\Feature\Marketplace;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesMarketplaceData;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use CreatesMarketplaceData, RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $p = $this->product();
        foreach (['/', '/products', '/products/'.$p->slug, '/blog', '/contact', '/cart', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_listing_filters_by_category_search_and_sorts(): void
    {
        $a = $this->product(null, ['title' => 'Alpha Theme', 'price' => 10]);
        $b = $this->product(null, ['title' => 'Beta Plugin', 'price' => 90]);

        $this->get('/products?category='.$a->category->slug)->assertSee('Alpha Theme')->assertDontSee('Beta Plugin');
        $this->get('/products?q=plugin')->assertSee('Beta Plugin')->assertDontSee('Alpha Theme');
        $res = $this->get('/products?sort=price-high')->getContent();
        $this->assertLessThan(strpos($res, 'Alpha Theme'), strpos($res, 'Beta Plugin'));
    }

    public function test_listing_returns_json_fragments_for_ajax(): void
    {
        $this->product(null, ['title' => 'Ajax Item']);
        $this->getJson('/products', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertJsonStructure(['title', 'results', 'categories'])
            ->assertJsonPath('title', 'All Products');
    }

    public function test_invalid_sort_is_rejected_and_pending_products_are_hidden(): void
    {
        $this->get('/products?sort=hack')->assertSessionHasErrors('sort');
        $pending = $this->product(null, ['status' => Product::STATUS_PENDING]);
        $this->get('/products/'.$pending->slug)->assertNotFound();
    }
}
