<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Display the search results page.
     */
    public function search(Request $request)
    {
        return view('frontend.pages.search');
    }

    /**
     * Display products by category slug.
     */
    public function category($slug)
    {
        return view('frontend.pages.search', ['category' => $slug]);
    }

    /**
     * Display products by brand slug.
     */
    public function brand($slug)
    {
        return view('frontend.pages.search', ['brand' => $slug]);
    }

    /**
     * Display products by collection slug.
     */
    public function collection($slug)
    {
        return view('frontend.pages.search', ['collection' => $slug]);
    }

    /**
     * Display product details page.
     */
    public function productDetails($slug)
    {
        return view('frontend.pages.product', ['slug' => $slug]);
    }
}
