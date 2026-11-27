<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = Admin::value('id');

        Post::factory()->count(15)->create(['admin_id' => $adminId]);
        Post::factory()->count(2)->draft()->create(['admin_id' => $adminId]);
    }
}
