<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    private const TAGS = ['Design', 'Development', 'Marketing', 'WordPress', 'Business', 'Tutorials'];
    private const TITLES = [
        'How to Choose the Perfect WordPress Theme for Your Business',
        '10 UI Design Trends to Watch This Year',
        'A Beginner’s Guide to Selling Digital Products Online',
        'Why Page Speed Matters More Than Ever for Conversions',
        'Building a Landing Page That Actually Converts',
        'Dark Mode Done Right: Tips for Designers',
        'From Figma to Code: A Practical Handoff Workflow',
        'The Complete Checklist Before Launching Your Theme',
        'How Top Authors Price Their Templates',
        'Tailwind vs Bootstrap: Which One Should You Pick?',
        'Writing Documentation Your Buyers Will Love',
        'Accessibility Basics Every Web Designer Should Know',
        'Growing Your Audience as a Marketplace Author',
        'Laravel Tips for Faster Admin Dashboards',
        'Picking Fonts and Colors That Work Together',
        'What Makes a Great SaaS Dashboard Template',
        'How to Write Product Descriptions That Sell',
        'Responsive Design Mistakes to Avoid',
        'Licensing Explained: Regular vs Extended',
        'Five Plugins That Will Speed Up Your WordPress Site',
    ];

    public function definition(): array
    {
        $title = fake()->unique()->randomElement(self::TITLES);

        $body = collect(range(1, fake()->numberBetween(4, 7)))->map(function ($i) {
            $section = $i > 1 && $i % 2 === 0 ? '<h4>'.rtrim(fake()->sentence(4), '.').'</h4>' : '';

            return $section.'<p>'.implode(' ', fake()->sentences(fake()->numberBetween(5, 9))).'</p>';
        })->implode("\n");

        $tag = fake()->randomElement(self::TAGS);

        return [
            'admin_id' => null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'tag' => $tag,
            'excerpt' => fake()->sentence(22),
            'body' => $body,
            // Branded per-tag covers (the theme's blog images are blank placeholders).
            'thumbnail' => 'assets/frontend/images/blog/'.strtolower($tag).'.svg',
            'published_at' => fake()->dateTimeBetween('-6 months'),
        ];
    }

    public function draft(): static
    {
        return $this->state(['published_at' => null]);
    }
}
