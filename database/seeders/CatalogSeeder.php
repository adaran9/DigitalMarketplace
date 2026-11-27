<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Demo content: categories, products and blog posts. Safe to run on top of existing users. */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            PostSeeder::class,
            SalesSeeder::class,
        ]);
    }
}
