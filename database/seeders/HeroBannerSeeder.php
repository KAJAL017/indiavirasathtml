<?php

namespace Database\Seeders;

use App\Models\HeroBanner;
use Illuminate\Database\Seeder;

class HeroBannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banners = [
            [
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png',
                'mobile_image_url' => 'https://indianvirasat.com/cdn/shop/files/mobile_banner2.webp',
                'link_url' => '/collections/all',
                'sort_order' => 1,
            ],
            [
                'image_url' => 'https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png',
                'mobile_image_url' => 'https://indianvirasat.com/cdn/shop/files/indian_virasat_2_98be69f1-3589-4301-9b6a-a59212c66633.webp',
                'link_url' => '/collections/all',
                'sort_order' => 2,
            ],
        ];

        foreach ($banners as $banner) {
            HeroBanner::create($banner);
        }
    }
}
