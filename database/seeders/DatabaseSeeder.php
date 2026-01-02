<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Sample products for the simple product page
        \App\Models\Product::create([
            'name' => 'Classic T-Shirt',
            'description' => 'Comfortable cotton t-shirt with a relaxed fit.',
            'price' => 19.99,
            'size' => 'M',
            'color' => 'Blue',
            'material' => 'Cotton',
            'category' => 'Apparel',
            'brand' => 'Acme',
            'status' => true,
        ]);

        \App\Models\Product::create([
            'name' => 'Stainless Water Bottle',
            'description' => 'Insulated water bottle keeps drinks cold for 24 hours.',
            'price' => 24.5,
            'size' => '750ml',
            'color' => 'Silver',
            'material' => 'Stainless Steel',
            'category' => 'Accessories',
            'brand' => 'Hydro',
            'status' => true,
        ]);
    }
}
