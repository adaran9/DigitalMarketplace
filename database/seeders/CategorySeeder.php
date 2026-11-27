<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /** Two-level catalog tree: root => [icon, children[name => icon]]. */
    public const TREE = [
        'Web Themes & Templates' => ['ti ti-layout', [
            'WordPress' => 'ti ti-brand-wordpress',
            'HTML' => 'ti ti-brand-html5',
            'Site Template' => 'ti ti-template',
            'UI Template' => 'ti ti-brand-figma',
            'Shopify' => 'ti ti-shopping-bag',
            'Elementor' => 'ti ti-components',
            'Blogging' => 'ti ti-article',
            'Marketing' => 'ti ti-speakerphone',
        ]],
        'Code' => ['ti ti-code', [
            'PHP Scripts' => 'ti ti-brand-php',
            'JavaScript' => 'ti ti-file-type-js',
            'Plugins' => 'ti ti-settings-plus',
            'Mobile Apps' => 'ti ti-device-mobile-heart',
        ]],
        'Video' => ['ti ti-video', []],
        'Audio' => ['ti ti-music', []],
        'Graphics' => ['ti ti-palette', []],
        'Photos' => ['ti ti-photo', []],
        '3D Files' => ['ti ti-box', []],
    ];

    public function run(): void
    {
        $rootOrder = 0;
        foreach (self::TREE as $rootName => [$rootIcon, $children]) {
            $root = Category::updateOrCreate(
                ['slug' => Str::slug($rootName)],
                ['name' => $rootName, 'icon' => $rootIcon, 'sort_order' => $rootOrder++, 'parent_id' => null],
            );

            $childOrder = 0;
            foreach ($children as $name => $icon) {
                Category::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name, 'icon' => $icon, 'sort_order' => $childOrder++, 'parent_id' => $root->id],
                );
            }
        }
    }
}
