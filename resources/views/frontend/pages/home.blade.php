@extends('frontend.layouts.app')

@section('title', 'Indian Virasat - Ethnic Fashion Store')

@push('styles')
<style>
    /* Category Circles */
    .cat-circles-iv {
        width: 100%;
        background: #fff;
        border-top: 3px solid #f9d0dc;
        padding: 20px 16px 24px;
        box-sizing: border-box;
    }
    .cat-circles-track-iv {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        gap: 24px;
        flex-wrap: nowrap;
    }
    .cat-circle-item-iv {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        color: #222;
        flex: 0 0 auto;
    }
    .cat-circle-img-iv {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #f0f0f0;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .cat-circle-item-iv:hover .cat-circle-img-iv {
        transform: scale(1.05);
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    }
    .cat-circle-img-iv img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top;
    }
    .cat-circle-name-iv {
        margin-top: 10px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-align: center;
        color: #222;
        text-transform: uppercase;
    }
    @media (max-width: 767px) {
        .cat-circles-track-iv {
            justify-content: flex-start;
            overflow-x: auto;
            scrollbar-width: none;
            padding-bottom: 8px;
        }
        .cat-circles-track-iv::-webkit-scrollbar {
            display: none;
        }
        .cat-circle-img-iv {
            width: 80px;
            height: 80px;
        }
        .cat-circle-name-iv {
            font-size: 10px;
        }
    }

    /* Slideshow Carousel */
    .slideshow-container-bro {
        width: 100%;
        position: relative;
        overflow: hidden;
    }
    .slideshow-carousel-bro {
        display: flex;
        transition: transform 0.5s ease-in-out;
    }
    .slideshow-slide-bro {
        min-width: 100%;
    }
    .desktop-banner-bro,
    .mobile-banner-bro {
        width: 100%;
        display: none;
    }
    @media (min-width:768px) {
        .desktop-banner-bro { 
            display: block; 
        }
    }
    @media (max-width:767px) {
        .mobile-banner-bro { 
            display: block; 
        }
    }
    .slideshow-arrow-bro {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(0,0,0,0.35);
        color: white;
        border: 2px solid rgba(255,255,255,0.6);
        padding: 12px 14px;
        cursor: pointer;
        border-radius: 50%;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease, background 0.3s ease, border-color 0.3s ease;
    }
    .slideshow-container-bro:hover .slideshow-arrow-bro {
        opacity: 1;
    }
    .slideshow-arrow-bro:hover {
        background: rgba(0,0,0,0.65);
        border-color: white;
    }
    .prev-bro { 
        left: 10px; 
    }
    .next-bro { 
        right: 10px; 
    }

    /* Reels */
    .reel-section-iv {
        width: 100%;
        background: #fff;
        padding: 18px 0 24px;
    }
    .reel-wrapper-iv {
        width: 100%;
        padding: 0 16px;
        box-sizing: border-box;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .reel-wrapper-iv::-webkit-scrollbar {
        display: none;
    }
    .reel-track-iv {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        width: 100%;
    }
    .reel-card-iv {
        width: 100%;
        flex-shrink: 0;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 1px 6px rgba(0,0,0,0.10);
        cursor: pointer;
    }
    .reel-video-box-iv {
        position: relative;
        width: 100%;
        aspect-ratio: 9/14;
        background: #111;
        overflow: hidden;
    }
    .reel-video-iv {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .reel-play-btn-iv {
        display: none;
    }
    .reel-info-iv {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        background: #fff;
    }
    .reel-thumb-iv {
        width: 38px;
        height: 38px;
        border-radius: 6px;
        overflow: hidden;
        flex-shrink: 0;
        border: 1px solid #eee;
    }
    .reel-thumb-iv img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .reel-meta-iv {
        flex: 1;
        min-width: 0;
    }
    .reel-name-iv {
        font-size: 11px;
        color: #222;
        font-weight: 500;
        line-height: 1.3;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin: 0 0 2px;
    }
    .reel-price-row-iv {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .reel-price-iv {
        font-size: 12px;
        color: #222;
        font-weight: 600;
        margin: 0;
    }
    .reel-price-old-iv {
        font-size: 10px;
        color: #999;
        text-decoration: line-through;
        font-weight: 400;
    }
    @media (max-width: 767px) {
        .reel-track-iv {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    @media (max-width: 480px) {
        .reel-wrapper-iv {
            padding: 0 10px;
        }
        .reel-track-iv {
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        .reel-name-iv {
            font-size: 12px;
        }
    }

    /* Bestseller Banner */
    .bestseller-banner-iv {
        width: 100%;
        line-height: 0;
    }
    .bestseller-banner-img-iv {
        width: 100%;
        height: auto;
        display: block;
    }

    /* Bestseller Products Grid */
    .bs-grid-iv {
        width: 100%;
        background: #fff;
        padding: 32px 0 40px;
    }
    .bs-grid-wrap-iv {
        max-width: 1450px;
        margin: 0 auto;
        padding: 0 20px;
        box-sizing: border-box;
    }
    .bs-grid-row-iv {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    .bs-card-iv {
        background: #fff;
    }
    .bs-card-link-iv {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .bs-card-img-iv {
        position: relative;
        width: 100%;
        aspect-ratio: 3/4;
        overflow: hidden;
        background: #f5f5f5;
    }
    .bs-card-img-iv img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top;
        transition: transform 0.4s ease;
        display: block;
    }
    .bs-card-iv:hover .bs-card-img-iv img {
        transform: scale(1.04);
    }
    .bs-card-sizes-iv {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 8px;
        background: transparent;
        padding: 4px 8px;
        border-radius: 4px;
        white-space: nowrap;
    }
    .bs-card-sizes-iv span {
        font-size: 10px;
        font-weight: 600;
        color: #fff;
        letter-spacing: 0.03em;
    }
    .bs-card-info-iv {
        padding: 10px 4px 0;
    }
    .bs-card-name-iv {
        font-size: 13px;
        font-weight: 500;
        color: #222;
        margin: 0 0 6px;
        line-height: 1.4;
    }
    .bs-card-price-iv {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .bs-price-new-iv {
        font-size: 13px;
        font-weight: 700;
        color: #222;
    }
    .bs-price-old-iv {
        font-size: 12px;
        color: #999;
        text-decoration: line-through;
    }
    .bs-price-off-iv {
        font-size: 11px;
        font-weight: 700;
        color: #e96894;
    }
    @media (max-width: 900px) {
        .bs-grid-row-iv {
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }
    }
    @media (max-width: 480px) {
        .bs-grid-wrap-iv {
            padding: 0 12px;
        }
        .bs-grid-row-iv {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .bs-card-name-iv {
            font-size: 12px;
        }
    }

    /* Collection Arch */
    .arch-section-iv {
        width: 100%;
        background: #fce8ef;
        padding: 32px 40px;
        box-sizing: border-box;
    }
    .arch-wrap-iv {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }
    .arch-card-iv {
        text-decoration: none;
        display: block;
        transition: transform 0.3s ease;
    }
    .arch-card-iv:hover {
        transform: translateY(-5px);
    }
    .arch-card-iv img {
        width: 100%;
        height: auto;
        display: block;
    }
    @media (max-width: 767px) {
        .arch-wrap-iv {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Vivah Edit */
    .vivah-section-iv {
        width: 100%;
        background: #fff;
        padding: 32px 20px 40px;
        box-sizing: border-box;
    }
    .vivah-wrap-iv {
        max-width: 1450px;
        margin: 0 auto;
    }
    .vivah-heading-iv {
        font-size: 15px;
        font-weight: 600;
        color: #222;
        margin: 0 0 16px 4px;
        letter-spacing: 0.02em;
    }
    .vivah-grid-iv {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .vivah-card-iv {
        position: relative;
        overflow: hidden;
    }
    .vivah-card-iv img {
        width: 100%;
        height: auto;
        display: block;
    }
    .vivah-label-iv {
        position: absolute;
        bottom: 12px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(255,255,255,0.88);
        color: #222;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 14px;
        border-radius: 3px;
        white-space: nowrap;
        letter-spacing: 0.03em;
    }
    @media (max-width: 767px) {
        .vivah-grid-iv {
            grid-template-columns: 1fr;
            gap: 16px;
        }
    }

    /* Center Offer Banner */
    .center-img-section-iv {
        width: 100%;
        background: #fff;
        padding: 32px 20px;
        box-sizing: border-box;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .center-img-iv {
        max-width: 600px;
        width: 100%;
        height: auto;
        display: block;
    }
    @media (max-width: 767px) {
        .center-img-section-iv {
            padding: 24px 16px;
        }
    }

    /* Grid Section 2 & 3 */
    .bs2-banner-iv { width: 100%; line-height: 0; }
    .bs2-banner-img-iv { width: 100%; height: auto; display: block; }
    .bs2-grid-iv { width: 100%; background: #fff; padding: 32px 0 40px; }
    .bs2-grid-wrap-iv { max-width: 1450px; margin: 0 auto; padding: 0 20px; box-sizing: border-box; }
    .bs2-grid-row-iv { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .bs2-card-iv { background: #fff; }
    .bs2-card-link-iv { text-decoration: none; color: inherit; display: block; }
    .bs2-card-img-iv { position: relative; width: 100%; aspect-ratio: 3/4; overflow: hidden; background: #f5f5f5; }
    .bs2-card-img-iv img { width: 100%; height: 100%; object-fit: cover; object-position: top; transition: transform 0.4s ease; display: block; }
    .bs2-card-iv:hover .bs2-card-img-iv img { transform: scale(1.04); }
    .bs2-card-sizes-iv { position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%); display: flex; gap: 8px; background: transparent; padding: 4px 8px; border-radius: 4px; white-space: nowrap; }
    .bs2-card-sizes-iv span { font-size: 10px; font-weight: 600; color: #fff; letter-spacing: 0.03em; }
    .bs2-card-info-iv { padding: 10px 4px 0; }
    .bs2-card-name-iv { font-size: 13px; font-weight: 500; color: #222; margin: 0 0 6px; line-height: 1.4; }
    .bs2-card-price-iv { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .bs2-price-new-iv { font-size: 13px; font-weight: 700; color: #222; }
    .bs2-price-old-iv { font-size: 12px; color: #999; text-decoration: line-through; }
    .bs2-price-off-iv { font-size: 11px; font-weight: 700; color: #e96894; }
    @media (max-width: 900px) { .bs2-grid-row-iv { grid-template-columns: repeat(2, 1fr); gap: 14px; } }
    @media (max-width: 480px) { .bs2-grid-wrap-iv { padding: 0 12px; } .bs2-grid-row-iv { grid-template-columns: repeat(2, 1fr); gap: 10px; } .bs2-card-name-iv { font-size: 12px; } }

    .bs3-banner-iv { width: 100%; line-height: 0; }
    .bs3-banner-img-iv { width: 100%; height: auto; display: block; }
    .bs3-grid-iv { width: 100%; background: #fff; padding: 32px 0 40px; }
    .bs3-grid-wrap-iv { max-width: 1450px; margin: 0 auto; padding: 0 20px; box-sizing: border-box; }
    .bs3-grid-row-iv { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .bs3-card-iv { background: #fff; }
    .bs3-card-link-iv { text-decoration: none; color: inherit; display: block; }
    .bs3-card-img-iv { position: relative; width: 100%; aspect-ratio: 3/4; overflow: hidden; background: #f5f5f5; }
    .bs3-card-img-iv img { width: 100%; height: 100%; object-fit: cover; object-position: top; transition: transform 0.4s ease; display: block; }
    .bs3-card-iv:hover .bs3-card-img-iv img { transform: scale(1.04); }
    .bs3-card-sizes-iv { position: absolute; bottom: 10px; left: 50%; transform: translateX(-50%); display: flex; gap: 4px; background: rgba(255,255,255,0.92); padding: 4px 8px; border-radius: 4px; white-space: nowrap; }
    .bs3-card-sizes-iv span { font-size: 10px; font-weight: 600; color: #333; letter-spacing: 0.03em; }
    .bs3-card-info-iv { padding: 10px 4px 0; }
    .bs3-card-name-iv { font-size: 13px; font-weight: 500; color: #222; margin: 0 0 6px; line-height: 1.4; }
    .bs3-card-price-iv { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
    .bs3-price-new-iv { font-size: 13px; font-weight: 700; color: #222; }
    .bs3-price-old-iv { font-size: 12px; color: #999; text-decoration: line-through; }
    .bs3-price-off-iv { font-size: 11px; font-weight: 700; color: #e96894; }
    @media (max-width: 900px) { .bs3-grid-row-iv { grid-template-columns: repeat(2, 1fr); gap: 14px; } }
    @media (max-width: 480px) { .bs3-grid-wrap-iv { padding: 0 12px; } .bs3-grid-row-iv { grid-template-columns: repeat(2, 1fr); gap: 10px; } .bs3-card-name-iv { font-size: 12px; } }

    /* Instagram Section */
    .insta-section-iv {
        width: 100%;
        background: #fff;
        padding: 36px 20px 40px;
        box-sizing: border-box;
    }
    .insta-wrap-iv {
        max-width: 1450px;
        margin: 0 auto;
    }
    .insta-heading-iv {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.1em;
        color: #222;
        margin: 0 0 16px;
        text-transform: uppercase;
    }
    .insta-grid-iv {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 6px;
    }
    .insta-item-iv {
        position: relative;
        aspect-ratio: 1/1;
        overflow: hidden;
        cursor: pointer;
        background: #f5f5f5;
    }
    .insta-item-iv img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }
    .insta-overlay-iv {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        color: white;
        font-size: 28px;
    }
    .insta-item-iv:hover img { transform: scale(1.05); }
    .insta-item-iv:hover .insta-overlay-iv { opacity: 1; }

    /* Insta Modal */
    .insta-modal-iv {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.75);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .insta-modal-iv.open { display: flex; }
    .insta-modal-box-iv {
        background: #fff;
        max-width: 900px;
        width: 100%;
        border-radius: 8px;
        overflow: hidden;
        position: relative;
    }
    .insta-modal-close-iv {
        position: absolute;
        top: 12px;
        right: 14px;
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        z-index: 10;
        color: #555;
    }
    .insta-modal-content-iv {
        display: flex;
    }
    .insta-modal-img-iv {
        width: 55%;
        flex-shrink: 0;
        background: #000;
    }
    .insta-modal-img-iv img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .insta-modal-info-iv {
        flex: 1;
        padding: 24px 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .insta-modal-header-iv {
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #eee;
        padding-bottom: 14px;
    }
    .insta-modal-logo-iv {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: contain;
        border: 1px solid #eee;
    }
    .insta-modal-username-iv {
        font-weight: 700;
        font-size: 14px;
        margin: 0;
    }
    .insta-modal-location-iv {
        font-size: 12px;
        color: #888;
        margin: 0;
    }
    .insta-modal-caption-iv {
        font-size: 13px;
        color: #333;
        line-height: 1.6;
        flex: 1;
    }
    .insta-modal-follow-iv {
        display: inline-block;
        background: #e96894;
        color: white;
        padding: 10px 20px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
    }
    @media (max-width: 767px) {
        .insta-grid-iv { grid-template-columns: repeat(3, 1fr); }
        .insta-modal-content-iv { flex-direction: column; }
        .insta-modal-img-iv { width: 100%; max-height: 300px; }
    }
    @media (max-width: 480px) {
        .insta-grid-iv { grid-template-columns: repeat(2, 1fr); }
    }

    /* Trust Badges */
    .trust-section-iv {
        width: 100%;
        background: #fff;
        padding: 36px 20px;
        box-sizing: border-box;
        border-top: 1px solid #f0f0f0;
    }
    .trust-wrap-iv {
        max-width: 1450px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        align-items: center;
        gap: 20px;
    }
    .trust-item-iv {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }
    .trust-icon-iv {
        width: 64px;
        height: 64px;
        object-fit: contain;
    }
    .trust-label-iv {
        font-size: 13px;
        font-weight: 500;
        color: #333;
        text-align: center;
        margin: 0;
        letter-spacing: 0.02em;
    }
    @media (max-width: 767px) {
        .trust-wrap-iv {
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }
    }
</style>
@endpush

@section('content')
<main>
    <!-- Category Circles Section -->
    <section class="cat-circles-iv">
        <div class="cat-circles-track-iv">
            @foreach($home_nav_items as $item)
                @if($item->final_image_url && $item->title)
                    <a href="{{ $item->url }}" class="cat-circle-item-iv" @if($item->open_in_new_tab) target="_blank" @endif>
                        <div class="cat-circle-img-iv">
                            <img src="{{ $item->final_image_url }}" alt="{{ $item->title }}">
                            @if($item->badge_text)
                                <span class="absolute top-0 right-0 bg-black text-white text-[10px] px-2 py-0.5 rounded-full z-10">{{ $item->badge_text }}</span>
                            @endif
                        </div>
                        <p class="cat-circle-name-iv">{{ strtoupper($item->title) }}</p>
                    </a>
                @endif
            @endforeach
        </div>
    </section>

    <!-- Slideshow Carousel Section -->
    <div id="iv-section-slideshow" class="iv-section">
        <div class="slideshow-container-bro">
            <div class="slideshow-carousel-bro">
                @foreach($hero_banners as $banner)
                    <div class="slideshow-slide-bro">
                        <a href="{{ $banner->link_url ? url($banner->link_url) : '#' }}" class="banner-link-bro" @if($banner->open_in_new_tab) target="_blank" @endif>
                            <img src="{{ $banner->image_url }}" class="desktop-banner-bro" alt="{{ $banner->title ?? 'Banner' }}">
                            <img src="{{ $banner->mobile_image_url ?: $banner->image_url }}" class="mobile-banner-bro" alt="{{ $banner->title ?? 'Banner' }}">
                        </a>
                    </div>
                @endforeach
            </div>
            @if($hero_banners->count() > 1)
                <!-- Arrows -->
                <button class="slideshow-arrow-bro prev-bro" aria-label="Previous slide">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                </button>
                <button class="slideshow-arrow-bro next-bro" aria-label="Next slide">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            @endif
            </div>
            </div>

    <!-- Reel Section -->
    <section class="reel-section-iv">
        <div class="reel-wrapper-iv">
            <div class="reel-track-iv">
                @foreach($home_reels as $reel)
                <!-- Reel Card -->
                <div class="reel-card-iv" onclick="window.location.href='{{ $reel->final_url }}'">
                    <div class="reel-video-box-iv">
                        <video class="reel-video-iv" src="{{ $reel->video_url }}" loop muted autoplay playsinline></video>
                        <button class="reel-play-btn-iv" aria-label="Play" style="opacity:1;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="white">
                                <polygon points="5 3 19 12 5 21 5 3"></polygon>
                            </svg>
                        </button>
                    </div>
                    <div class="reel-info-iv">
                        <div class="reel-thumb-iv">
                            <img src="{{ $reel->final_image_url }}" alt="Product">
                        </div>
                        <div class="reel-meta-iv">
                            <p class="reel-name-iv">{{ $reel->final_title }}</p>
                            <div class="reel-price-row-iv">
                                <span class="reel-price-iv">{{ $reel->final_price }}</span>
                                @if($reel->final_compare_price)
                                    <span class="reel-price-old-iv">{{ $reel->final_compare_price }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Dynamic Sections -->
    @foreach($home_sections as $section)
        @includeIf('frontend.sections.' . $section->type, ['section' => $section])
    @endforeach

    <!-- Instagram Modal -->
    <div id="instaModal" class="insta-modal-iv" onclick="closeInstaModal(event)">
        <div class="insta-modal-box-iv">
            <button class="insta-modal-close-iv" onclick="closeInstaModal()">✕</button>
            <div class="insta-modal-content-iv">
                <div class="insta-modal-img-iv">
                    <img id="instaModalImg" src="" alt="Post">
                </div>
                <div class="insta-modal-info-iv">
                    <div class="insta-modal-header-iv">
                        <img src="{{ !empty($settings->general['logo']) ? asset('storage/' . $settings->general['logo']) : 'https://indianvirasat.com/cdn/shop/files/logo_393_da886e95-4594-4a48-9e39-bb36fb6fa1be.png?height=136&v=1762570639' }}" alt="{{ $settings->general['site_name'] ?? 'Indian Virasat' }}" class="insta-modal-logo-iv">
                        <div>
                            <p class="insta-modal-username-iv">indianvirasat</p>
                            <p class="insta-modal-location-iv">India</p>
                        </div>
                    </div>
                    <p id="instaModalCaption" class="insta-modal-caption-iv"></p>
                    <a href="{{ $settings->social['instagram'] ?? 'https://www.instagram.com/indianvirasat/' }}" target="_blank" class="insta-modal-follow-iv">Follow on Instagram</a>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Carousel Logic
        var carousel = document.querySelector('.slideshow-carousel-bro');
        var slides = document.querySelectorAll('.slideshow-slide-bro');
        if (carousel && slides.length > 0) {
            var totalSlides = slides.length;
            var currentIndex = 0;
            var prevBtn = document.querySelector('.prev-bro');
            var nextBtn = document.querySelector('.next-bro');

            function updateCarousel() {
                carousel.style.transform = 'translateX(' + (-currentIndex * 100) + '%)';
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
                    updateCarousel();
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    currentIndex = (currentIndex + 1) % totalSlides;
                    updateCarousel();
                });
            }

            setInterval(function () {
                currentIndex = (currentIndex + 1) % totalSlides;
                updateCarousel();
            }, 5000);
        }

        // Videos Playback Logic
        document.querySelectorAll('.reel-video-iv').forEach(function(video) {
            video.muted = true;
            video.loop = true;
            video.play().catch(function() {});
        });

        // Smooth Scroll Logic
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                    if (typeof closeMobileMenuFunc === 'function') closeMobileMenuFunc();
                }
            });
        });
    });

    // Instagram Modal state array
    var instaPosts = [
        { img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png", caption: "Rani Noor — Poise & Graceful ✨ Stunning floral thread and mirror embellishment paired with intricate block print dupatta. #IndianVirasat #EthnicWear" },
        { img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png", caption: "WOMAN 🌿 Celebrate the beauty of every woman in our latest collection. #IndianVirasat #FashionForWomen" },
        { img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png", caption: "Marshall 💙 Timeless elegance meets modern silhouette. Shop now! #IndianVirasat #AnarkaliSuit" },
        { img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png", caption: "Desi Gorki 🌸 Rich heritage, endless glory. #IndianVirasat #EthnicFashion" },
        { img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png", caption: "The prettiest look for every occasion 💛 #IndianVirasat #OOTD" },
        { img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png", caption: "The Prettiest Haldi Fit 💛 Shine bright on your special day! #IndianVirasat #HaldiFit" },
        { img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png", caption: "You have THE PRETTIEST SUMMER FIT 🌸 Fresh florals for the season. #IndianVirasat #SummerFashion" },
        { img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png", caption: "GULNAAR 🌹 Soft on the body, striking in its presence. A summer festive wardrobe, reimagined. #IndianVirasat" },
        { img: "https://indianvirasat.com/cdn/shop/files/2_05a7c57e-c66f-46db-a3eb-4753df303884.png", caption: "Baccha hai Tu Mera 💕 Petaline Pink Cosmos Sharara Set — TRY KR! #IndianVirasat #SharararSet" },
        { img: "https://indianvirasat.com/cdn/shop/files/3_d2869b22-9007-4ec1-bdc9-8b79ad718f85.png", caption: "New collection just dropped! 🎉 Shop your favourite ethnic styles now. #IndianVirasat #NewArrival" }
    ];

    // Instagram Modal functions
    function openInstaModal(index) {
        if (typeof instaPosts === 'undefined') return;
        var post = instaPosts[index];
        document.getElementById('instaModalImg').src = post.img;
        document.getElementById('instaModalCaption').textContent = post.caption;
        document.getElementById('instaModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeInstaModal(e) {
        if (!e || e.target === document.getElementById('instaModal') || e.target.classList.contains('insta-modal-close-iv')) {
            document.getElementById('instaModal').classList.remove('open');
            document.body.style.overflow = '';
        }
    }
</script>
@endpush
