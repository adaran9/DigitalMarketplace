<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'user@user.com'], [
            'name' => 'Test User',
            'password' => Hash::make('user123'),
            'user_type' => 'user',
            'balance' => 0, // buyers pay by card; balance is only used for author earnings
            'country' => 'Romania',
            'city' => 'Bucuresti',
            'kyc_status' => true,
            'email_verified_at' => now(),
        ]);

        User::updateOrCreate(['email' => 'author@author.com'], [
            'name' => 'Test Author',
            'password' => Hash::make('author123'),
            'user_type' => 'author',
            'balance' => 0, // credited automatically from paid sales
            'country' => 'Romania',
            'city' => 'Cluj-Napoca',
            'kyc_status' => true,
            'total_sales' => 5,
            'email_verified_at' => now(),
        ]);
    }
}