<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    private const ADJECTIVES = ['Modern', 'Minimal', 'Creative', 'Premium', 'Responsive', 'Clean', 'Elegant', 'Ultimate', 'Smart', 'Bold'];
    private const SUBJECTS = ['SaaS Dashboard', 'Agency', 'eCommerce Store', 'Portfolio', 'Landing Page', 'Admin Panel', 'Blog', 'Restaurant', 'Real Estate', 'Fitness', 'Startup', 'Crypto', 'Education', 'Travel', 'Medical'];
    private const KINDS = ['Theme', 'Template', 'UI Kit', 'Starter Kit', 'Script', 'Plugin'];
    private const TAGS = ['responsive', 'bootstrap', 'tailwind', 'business', 'agency', 'creative', 'dashboard', 'ecommerce', 'portfolio', 'landing', 'saas', 'admin', 'dark-mode', 'elementor', 'laravel'];
    private const FEATURES = [
        'Fully responsive layout', 'Clean, modern & beautiful design', 'One click demo import', 'Dark & light mode',
        'Well documented code', 'Cross-browser compatible', 'SEO optimized', 'Free lifetime updates',
        '6 months support', 'Google Fonts', 'Retina ready', 'W3C valid code',
    ];
    // product-img9..14 in the theme are blank placeholders, so only 1..8 are used.
    private const FILE_TYPES = ['HTML', 'WordPress', 'Figma', 'PHP', 'React', 'Vue', 'Laravel'];

    public function definition(): array
    {
        $title = sprintf('%s %s %s', fake()->randomElement(self::ADJECTIVES), fake()->randomElement(self::SUBJECTS), fake()->randomElement(self::KINDS));
        $price = fake()->randomElement([12, 19, 24, 29, 39, 49, 59, 69, 79, 99, 129]);

        return [
            'user_id' => User::factory()->author(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'short_description' => fake()->sentence(18),
            'description' => implode("\n\n", fake()->paragraphs(3)),
            'features' => fake()->randomElements(self::FEATURES, fake()->numberBetween(4, 8)),
            'tags' => fake()->randomElements(self::TAGS, fake()->numberBetween(3, 6)),
            'price' => $price,
            'sale_price' => fake()->boolean(35) ? round($price * fake()->randomFloat(2, 0.5, 0.85)) : null,
            'thumbnail' => 'assets/frontend/images/thumbs/product-img'.fake()->numberBetween(1, 14).'.png',
            'preview_url' => 'https://example.com/preview/'.Str::slug($title),
            'file_type' => fake()->randomElement(self::FILE_TYPES),
            'file_size' => fake()->randomFloat(1, 1, 120).' MB',
            // Real values are computed from orders/reviews (see SalesSeeder / Product::refreshStats()).
            'sales_count' => 0,
            'rating' => 0,
            'rating_count' => 0,
            'is_featured' => false,
            'featured_at' => null,
            'status' => Product::STATUS_APPROVED,
            'created_at' => fake()->dateTimeBetween('-1 year'),
        ];
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true, 'featured_at' => now()]);
    }

    public function pending(): static
    {
        return $this->state(['status' => Product::STATUS_PENDING]);
    }
}
