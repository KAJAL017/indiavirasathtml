<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Header Menu (Categories are handled automatically, but we might want custom links)
        $header = Menu::create(['name' => 'Header Menu', 'location' => 'header']);
        
        // Items for header could be manually added here if needed, 
        // but for now, we'll use categories as primary.
        // Let's add 'WHOLESALE' as a menu item.
        MenuItem::create([
            'menu_id' => $header->id,
            'title' => 'WHOLESALE',
            'url' => '/wholesale',
            'sort_order' => 100,
        ]);

        // 2. Footer: INFO & SUPPORT
        $footer1 = Menu::create(['name' => 'Info & Support', 'location' => 'footer_info']);
        $infoLinks = [
            ['title' => 'About Us', 'url' => '/about'],
            ['title' => 'Contact Us', 'url' => '/contact'],
            ['title' => 'Shipping Policy', 'url' => '/shipping-policy'],
            ['title' => 'Returns & Refunds', 'url' => '/refund-policy'],
            ['title' => 'Wholesale', 'url' => '/wholesale'],
        ];
        foreach ($infoLinks as $index => $link) {
            MenuItem::create(array_merge($link, ['menu_id' => $footer1->id, 'sort_order' => $index * 10]));
        }

        // 3. Footer: QUICK LINKS
        $footer2 = Menu::create(['name' => 'Quick Links', 'location' => 'footer_quick_links']);
        $quickLinks = [
            ['title' => 'New Arrivals', 'url' => '/collection/new-arrivals'],
            ['title' => 'Suit Sets', 'url' => '/collection/suit-sets'],
            ['title' => 'Western Wear', 'url' => '/collection/western-wear-1'],
            ['title' => 'Blog', 'url' => '/blog'],
            ['title' => 'Terms & Conditions', 'url' => '/terms'],
            ['title' => 'Privacy Policy', 'url' => '/privacy-policy'],
        ];
        foreach ($quickLinks as $index => $link) {
            MenuItem::create(array_merge($link, ['menu_id' => $footer2->id, 'sort_order' => $index * 10]));
        }
    }
}
