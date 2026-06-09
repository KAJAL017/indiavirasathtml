<?php

namespace Database\Seeders;

use App\Models\HomeReel;
use Illuminate\Database\Seeder;

class HomeReelSeeder extends Seeder
{
    public function run(): void
    {
        $reels = [
            [
                'video_url' => 'https://cdn.shopify.com/videos/c/o/v/24f0db962083432eaf242299251b83de.mp4',
                'title' => 'Sitara Glow Anarkali Suit Set',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png',
                'price' => '₹ 4,690',
                'link_url' => '/product/sitara-glow',
                'sort_order' => 1,
            ],
            [
                'video_url' => 'https://cdn.shopify.com/videos/c/o/v/88cfaed9cc2149559565ae655804c4f2.mp4',
                'title' => 'Dreamy Purple Anarkali Suit Set',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png',
                'price' => '₹ 3,243',
                'link_url' => '/product/dreamy-purple',
                'sort_order' => 2,
            ],
            [
                'video_url' => 'https://cdn.shopify.com/videos/c/o/v/5ab6d23183e2454d8e0a9ddddf100b5d.mp4',
                'title' => 'Fresh Pink Floral Anarkali Set',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/4_677f5f7e-c75c-4206-8c4a-67a99607f7f8.png',
                'price' => '₹ 3,243',
                'link_url' => '/product/fresh-pink',
                'sort_order' => 3,
            ],
            [
                'video_url' => 'https://cdn.shopify.com/videos/c/o/v/53c13f329aeb49738a5b08cb2ce1f37d.mp4',
                'title' => 'Sunshine Yellow Chanderi Set',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/5_f63e6e16-7d63-4903-b09e-76f827e69d95.png',
                'price' => '₹ 4,143',
                'link_url' => '/product/sunshine-yellow',
                'sort_order' => 4,
            ],
            [
                'video_url' => 'https://cdn.shopify.com/videos/c/o/v/bc75be5264e54bee90df83798b038e2c.mp4',
                'title' => 'Pistachio Green Anarkali Suit Set',
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/6_b59f7b15-9988-466d-979d-3e6f85108a94.png',
                'price' => '₹ 3,200',
                'link_url' => '/product/pistachio-green',
                'sort_order' => 5,
            ]
        ];

        foreach ($reels as $reel) {
            HomeReel::create($reel);
        }
    }
}
