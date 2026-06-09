<?php

namespace Database\Seeders;

use App\Models\HeaderNavigation;
use Illuminate\Database\Seeder;

class HeaderNavigationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['type' => 'category', 'title' => 'NEW', 'linked_id' => null, 'badge_text' => 'NEW', 'sort_order' => 10, 'status' => true],
            ['type' => 'category', 'title' => 'SALE', 'linked_id' => null, 'badge_text' => null, 'sort_order' => 20, 'status' => true],
            ['type' => 'category', 'title' => 'WINTER WEAR', 'linked_id' => null, 'badge_text' => null, 'sort_order' => 30, 'status' => true],
            ['type' => 'category', 'title' => 'MEN', 'linked_id' => null, 'badge_text' => null, 'sort_order' => 40, 'status' => true],
            ['type' => 'category', 'title' => 'WOMEN', 'linked_id' => null, 'badge_text' => null, 'sort_order' => 50, 'status' => true],
            ['type' => 'category', 'title' => 'FITNESS & GYM', 'linked_id' => null, 'badge_text' => null, 'sort_order' => 60, 'status' => true],
            ['type' => 'category', 'title' => 'KIDS', 'linked_id' => null, 'badge_text' => null, 'sort_order' => 70, 'status' => true],
            ['type' => 'category', 'title' => 'OUTDOOR & NATURE', 'linked_id' => null, 'badge_text' => null, 'sort_order' => 80, 'status' => true],
            ['type' => 'category', 'title' => 'WATER SPORTS', 'linked_id' => null, 'badge_text' => null, 'sort_order' => 90, 'status' => true],
            ['type' => 'category', 'title' => 'CYCLING', 'linked_id' => null, 'badge_text' => null, 'sort_order' => 100, 'status' => true],
        ];

        foreach ($items as $item) {
            HeaderNavigation::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
