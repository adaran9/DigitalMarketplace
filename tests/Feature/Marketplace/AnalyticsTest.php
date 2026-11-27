<?php

namespace Tests\Feature\Marketplace;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesMarketplaceData;
use Tests\TestCase;

/** Analytics shown on admin Revenue and author Sales pages must match the raw sales. */
class AnalyticsTest extends TestCase
{
    use CreatesMarketplaceData, RefreshDatabase;

    public function test_platform_and_author_metrics_match_sales(): void
    {
        $author = $this->author();
        $other = $this->author();
        $this->paidSale($this->buyer(), $this->product($author, ['price' => 100]), now()->subDays(2));
        $this->paidSale($this->buyer(), $this->product($author, ['price' => 20]), now()->subDays(40));
        $this->paidSale($this->buyer(), $this->product($other, ['price' => 60]), now()->subDays(5));

        // Admin: commission = 25% of gross in the last 30 days = 25% of 160 = 40
        $admin = $this->admin();
        $html = $this->actingAs($admin, 'admin')->get('/admin/revenue?period=30d')->getContent();
        $points = $this->points($html);
        $this->assertEquals(40.0, array_sum(array_column($points, 'net')));
        $this->assertEquals(160.0, array_sum(array_column($points, 'gross')));
        $this->assertCount(30, $points);

        // Author over 90 days: earnings 75% of (100 + 20) = 90, other author's sale excluded
        $html = $this->actingAs($author)->get('/dashboard/sales?period=90d')->getContent();
        $points = $this->points($html);
        $this->assertEquals(90.0, array_sum(array_column($points, 'net')));
        $this->assertSame(2, array_sum(array_column($points, 'sales')));
        $this->assertEquals(100.0, round(array_sum(array_column($points, 'net_share'))));
    }

    private function points(string $html): array
    {
        preg_match("/data-points='([^']*)'/", $html, $m);

        return json_decode(html_entity_decode($m[1]), true);
    }
}
