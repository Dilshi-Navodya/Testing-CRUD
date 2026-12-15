<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Product::factory()->createMany([
            [
                'name' => 'Wireless Mouse',
                'description' => 'Ergonomic 2.4GHz wireless mouse with silent clicks.',
                'price' => 2850.00,
                'stock' => 24,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'Tenkeyless mechanical keyboard with blue switches.',
                'price' => 12900.00,
                'stock' => 8,
            ],
            [
                'name' => 'USB-C Hub',
                'description' => '7-in-1 hub with HDMI, USB 3.0 and card reader.',
                'price' => 6750.00,
                'stock' => 15,
            ],
        ]);

        Product::factory()->count(12)->create();
    }
}
