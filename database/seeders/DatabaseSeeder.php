<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\category;
use App\Models\product;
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

        // Create admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret'),
            'is_admin' => true,
        ]);

        // Create a regular user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        // Sample categories
        $cats = ['Bouquets','Roses','Orchids','Gift Boxes'];
        foreach ($cats as $c) {
            category::create(['name' => $c]);
        }

        // Sample products
        $categories = category::all();
        foreach (range(1,6) as $i) {
            product::create([
                'name' => "Sample Flower {$i}",
                'slug' => 'sample-flower-' . $i,
                'description' => 'Beautiful fresh flowers for all occasions.',
                'price' => 19.99 + $i,
                'stock' => 20,
                'category_id' => $categories->random()->id,
            ]);
        }
    }
}
