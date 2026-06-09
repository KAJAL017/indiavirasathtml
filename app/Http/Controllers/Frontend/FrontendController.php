<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    /**
     * Display the homepage.
     */
    public function home()
    {
        return view('frontend.pages.home');
    }

    /**
     * Display the about us page.
     */
    public function about()
    {
        return view('frontend.pages.about');
    }

    /**
     * Display the contact us page.
     */
    public function contact()
    {
        return view('frontend.pages.contact');
    }

    /**
     * Display the wholesale page.
     */
    public function wholesale()
    {
        return view('frontend.pages.wholesale');
    }

    /**
     * Display the blog page.
     */
    public function blog()
    {
        return view('frontend.pages.blog');
    }

    /**
     * Display the shipping policy page.
     */
    public function shippingPolicy()
    {
        return view('frontend.pages.shipping-policy');
    }

    /**
     * Display the refund policy page.
     */
    public function refundPolicy()
    {
        return view('frontend.pages.refund-policy');
    }

    /**
     * Display the privacy policy page.
     */
    public function privacyPolicy()
    {
        return view('frontend.pages.privacy-policy');
    }

    /**
     * Display the terms of service page.
     */
    public function terms()
    {
        return view('frontend.pages.terms');
    }

    /**
     * Display the user profile page.
     */
    public function profile()
    {
        return view('frontend.pages.profile');
    }
}
