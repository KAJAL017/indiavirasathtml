<?php

namespace Database\Seeders;

use App\Models\HomeSection;
use App\Models\Collection;
use Illuminate\Database\Seeder;

class HomeSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Bestseller Banner & Grid
        HomeSection::create([
            'title' => 'Bestsellers',
            'type' => 'product_grid',
            'collection_id' => 44, // BESTSELLER
            'banner_url' => 'https://indianvirasat.com/cdn/shop/files/1_fcece050-c38d-4d9f-bc36-910c2e28d4af.png?v=1778482260&width=1920',
            'sort_order' => 10,
        ]);

        // 2. Collection Arch
        HomeSection::create([
            'title' => 'Collection Arch',
            'type' => 'arch_links',
            'content' => [
                ['image' => 'https://cdn.shopify.com/s/files/1/0347/5275/7891/files/Group_39533.png?v=1778482397', 'link' => '/collection/all'],
                ['image' => 'https://cdn.shopify.com/s/files/1/0347/5275/7891/files/Group_39535.png?v=1778482397', 'link' => '/collection/all'],
                ['image' => 'https://cdn.shopify.com/s/files/1/0347/5275/7891/files/Group_39532.png?v=1778482397', 'link' => '/collection/new-arrivals'],
                ['image' => 'https://cdn.shopify.com/s/files/1/0347/5275/7891/files/Group_39534.png?v=1778482396', 'link' => '/collection/all'],
            ],
            'sort_order' => 20,
        ]);

        // 3. Vivah Edit
        HomeSection::create([
            'title' => 'The Vivah Edit',
            'type' => 'vivah_edit',
            'content' => [
                ['image' => 'https://indianvirasat.com/cdn/shop/collections/Frame_1261154950.png?v=1778482333&width=1200', 'label' => 'Ritual Ready', 'link' => '#'],
                ['image' => 'https://indianvirasat.com/cdn/shop/collections/Frame_1261154951.png?v=1778482323&width=1200', 'label' => 'Shoot 26', 'link' => '#'],
            ],
            'sort_order' => 30,
        ]);

        // 4. Center Offer Banner
        HomeSection::create([
            'title' => 'Offer Banner',
            'type' => 'banner',
            'banner_url' => 'https://cdn.shopify.com/s/files/1/0347/5275/7891/files/indian_virast-phone_size_d03fee91-f6a7-4c2c-941e-52a117a71210.webp?v=1770016394',
            'link_url' => '#',
            'sort_order' => 40,
        ]);

        // 5. Section 2 Banner & Grid
        HomeSection::create([
            'title' => 'Summer Collection',
            'type' => 'product_grid',
            'collection_id' => 46, // ALL
            'banner_url' => 'https://indianvirasat.com/cdn/shop/files/2_a159c72d-5ded-4824-b238-b5fa2e1c0a19.png?v=1778482359&width=1920',
            'sort_order' => 50,
        ]);

        // 6. Section 3 Banner & Grid
        HomeSection::create([
            'title' => 'Ethnic Wear',
            'type' => 'product_grid',
            'collection_id' => 40, // ETHNIC DRESS
            'banner_url' => 'https://indianvirasat.com/cdn/shop/files/3_b4c60db2-1ea0-4fcc-a827-64880f856980.png?v=1778482365&width=1920',
            'sort_order' => 60,
        ]);

        // 7. Instagram Section
        HomeSection::create([
            'title' => 'INDIAN VIRASAT ON INSTA',
            'type' => 'instagram',
            'content' => [
                ['image' => 'https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png', 'caption' => 'Rani Noor — Poise & Graceful ✨ #IndianVirasat'],
                ['image' => 'https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png', 'caption' => 'WOMAN 🌿 #IndianVirasat'],
                ['image' => 'https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png', 'caption' => 'Marshall 💙 #IndianVirasat'],
                ['image' => 'https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png', 'caption' => 'Desi Gorki 🌸 #IndianVirasat'],
                ['image' => 'https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png', 'caption' => 'The prettiest look 💛 #IndianVirasat'],
                ['image' => 'https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png', 'caption' => 'The Prettiest Haldi Fit 💛 #IndianVirasat'],
                ['image' => 'https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png', 'caption' => 'Summer Fit 🌸 #IndianVirasat'],
                ['image' => 'https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png', 'caption' => 'GULNAAR 🌹 #IndianVirasat'],
                ['image' => 'https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png', 'caption' => 'Petaline Pink Cosmos 🌸 #IndianVirasat'],
                ['image' => 'https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png', 'caption' => 'New collection! 🎉 #IndianVirasat'],
            ],
            'sort_order' => 70,
        ]);

        // 8. Trust Badges
        HomeSection::create([
            'title' => 'Trust Badges',
            'type' => 'trust_badges',
            'content' => [
                ['icon' => 'https://indianvirasat.com/cdn/shop/files/38.png?v=1776861124&width=1200', 'label' => 'COD Available'],
                ['icon' => 'https://indianvirasat.com/cdn/shop/files/39.png?v=1776861124&width=1200', 'label' => 'Premium Quality'],
                ['icon' => 'https://indianvirasat.com/cdn/shop/files/40.png?v=1776861124&width=1200', 'label' => 'Express Shipping'],
                ['icon' => 'https://indianvirasat.com/cdn/shop/files/41.png?v=1776861124&width=1200', 'label' => 'Family of 50K+'],
            ],
            'sort_order' => 80,
        ]);
    }
}
