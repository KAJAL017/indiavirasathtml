<?php

namespace Database\Seeders;

use App\Models\Collection;
use Illuminate\Database\Seeder;

class CircleCollectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $collections = [
            [
                'name' => 'NEW ARRIVALS',
                'slug' => 'new-arrivals',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'ETHNIC DRESS',
                'slug' => 'ethnic-dress-1',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'SUIT & SETS',
                'slug' => 'suit-sets',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/4_677f5f7e-c75c-4206-8c4a-67a99607f7f8.png',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'SHARARA SET',
                'slug' => 'sharara-set',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/5_f63e6e16-7d63-4903-b09e-76f827e69d95.png',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'WESTERN',
                'slug' => 'western-wear-1',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/6_b59f7b15-9988-466d-979d-3e6f85108a94.png',
                'is_featured' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'WHOLESALE',
                'slug' => 'wholesale-circle',
                'custom_url' => '/wholesale',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/7_f59c8646-608b-4b2a-8742-c6c7476834b6.png',
                'is_featured' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'BESTSELLER',
                'slug' => 'bestseller',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/8_c33b7454-780c-43f5-b286-9a28c5a2c161.png',
                'is_featured' => true,
                'sort_order' => 7,
            ],
            [
                'name' => 'ALL',
                'slug' => 'all',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/9_c8b60384-9694-4638-9271-e9753e1a8b6a.png',
                'is_featured' => true,
                'sort_order' => 8,
            ],
        ];

        foreach ($collections as $collection) {
            Collection::updateOrCreate(['slug' => $collection['slug']], $collection);
        }
    }
}
