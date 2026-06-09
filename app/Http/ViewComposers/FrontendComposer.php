<?php

namespace App\Http\ViewComposers;

use App\Models\HomeSectionNav;
use App\Models\HeroBanner;
use App\Models\HomeReel;
use App\Models\HomeSection;
use App\Models\HeaderNavigation;
use App\Models\Menu;
use App\Models\Category;
use App\Services\SettingService;
use Illuminate\View\View;

class FrontendComposer
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    /**
     * Bind data to the view.
     */
    public function compose(View $view)
    {
        $settings = $this->settingService->getAllSettings();
        
        // Fetch categories for menu (cached for performance)
        $categories = \Cache::remember('header_categories', 3600, function () {
            return Category::where('is_active', true)
                ->where('show_in_menu', true)
                ->whereNull('parent_id')
                ->with(['children' => function ($query) {
                    $query->where('is_active', true)->where('show_in_menu', true)->orderBy('sort_order');
                }])
                ->orderBy('sort_order')
                ->get();
        });

        // Fetch Homepage Circular Navigation items (cached)
        $home_nav_items = \Cache::remember('home_nav_items', 3600, function () {
            return HomeSectionNav::active()
                ->ordered()
                ->take(12) // Limit for UI integrity
                ->get();
        });

        // Fetch Hero Banners (cached)
        $hero_banners = \Cache::remember('hero_banners', 3600, function () {
            return HeroBanner::active()->ordered()->get();
        });

        // Fetch Home Reels (cached)
        $home_reels = \Cache::remember('home_reels', 3600, function () {
            return HomeReel::with('product')->active()->ordered()->get();
        });

        // Fetch Dynamic Home Sections (cached)
        $home_sections = \Cache::remember('home_sections', 3600, function () {
            return HomeSection::with(['collection.products' => function($q) {
                $q->active()->take(8);
            }])->active()->ordered()->get();
        });

        // Fetch Dynamic Menus (cached)
        $menus = \Cache::remember('menus', 3600, function () {
            return [
                'header' => Menu::with('items.children')->where('location', 'header')->where('status', true)->first(),
                'footer_info' => Menu::with('items.children')->where('location', 'footer_info')->where('status', true)->first(),
                'footer_quick_links' => Menu::with('items.children')->where('location', 'footer_quick_links')->where('status', true)->first(),
            ];
        });

        // Fetch Header Navigation items (cached)
        $header_nav_items = \Cache::remember('header_nav_items', 3600, function () {
            return HeaderNavigation::with(['category', 'collection', 'brand'])->active()->ordered()->get();
        });

        $view->with('settings', $settings);
        $view->with('categories', $categories);
        $view->with('home_nav_items', $home_nav_items);
        $view->with('hero_banners', $hero_banners);
        $view->with('home_reels', $home_reels);
        $view->with('home_sections', $home_sections);
        $view->with('menus', $menus);
        $view->with('header_nav_items', $header_nav_items);
        
        // Cart count (Placeholder for now)
        $view->with('cart_count', 0);
    }
}
