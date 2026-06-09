<?php

namespace Database\Seeders;

use App\Models\HomeSectionNav;
use App\Models\Category;
use Illuminate\Database\Seeder;

class HomeSectionNavSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newArrivals = Category::where('slug', 'new-arrivals')->first();
        $ethnicDress = Category::where('slug', 'ethnic-dress-1')->first();
        $suitSets = Category::where('slug', 'suit-sets')->first();
        $shararaSet = Category::where('slug', 'sharara-set')->first();
        $western = Category::where('slug', 'western-wear-1')->first();

        $items = [
            [
                'title' => 'NEW ARRIVALS',
                'type' => 'category',
                'linked_id' => $newArrivals?->id,
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png',
                'sort_order' => 1,
            ],
            [
                'title' => 'ETHNIC DRESS',
                'type' => 'category',
                'linked_id' => $ethnicDress?->id,
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png',
                'sort_order' => 2,
            ],
            [
                'title' => 'SUIT & SETS',
                'type' => 'category',
                'linked_id' => $suitSets?->id,
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/4_677f5f7e-c75c-4206-8c4a-67a99607f7f8.png',
                'sort_order' => 3,
            ],
            [
                'title' => 'SHARARA SET',
                'type' => 'category',
                'linked_id' => $shararaSet?->id,
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/5_f63e6e16-7d63-4903-b09e-76f827e69d95.png',
                'sort_order' => 4,
            ],
            [
                'title' => 'WESTERN',
                'type' => 'category',
                'linked_id' => $western?->id,
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/6_b59f7b15-9988-466d-979d-3e6f85108a94.png',
                'sort_order' => 5,
            ],
            [
                'title' => 'WHOLESALE',
                'type' => 'custom_url',
                'custom_url' => '/wholesale',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/7_f59c8646-608b-4b2a-8742-c6c7476834b6.png',
                'sort_order' => 6,
            ],
            [
                'title' => 'BESTSELLER',
                'type' => 'bestseller',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/8_c33b7454-780c-43f5-b286-9a28c5a2c161.png',
                'sort_order' => 7,
            ],
            [
                'title' => 'ALL',
                'type' => 'custom_url',
                'custom_url' => '/collections/all',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/9_c8b60384-9694-4638-9271-e9753e1a8b6a.png',
                'sort_order' => 8,
            ],
        ];

        foreach ($items as $item) {
            HomeSectionNav::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}
