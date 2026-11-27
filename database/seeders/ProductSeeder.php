<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Product screenshots bundled with the theme are web templates, so seed only the
        // Themes & Code subcategories; the other root categories stay empty until real uploads.
        $categories = Category::whereNotNull('parent_id')->get();

        $authors = User::factory()->count(8)->author()->create()
            ->push(User::where('email', 'author@author.com')->first())
            ->filter();

        foreach ($categories as $category) {
            Product::factory()
                ->count(fake()->numberBetween(5, 9))
                ->state(fn () => [
                    'category_id' => $category->id,
                    'user_id' => $authors->random()->id,
                ])
                ->create();
        }

        // Guarantee a few featured items for the home page.
        Product::inRandomOrder()->limit(6)->update(['is_featured' => true, 'featured_at' => now()]);

            }
}
