@extends('frontend.layouts.app')

@section('title', 'Blog - Indian Virasat')

@push('styles')
<style>
    .blog-main-iv {
        padding: 60px 0 80px;
        background: #fff;
    }
    .blog-wrap-iv {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .blog-head-iv {
        font-size: 32px;
        font-weight: 400;
        letter-spacing: 0.08em;
        color: #222;
        margin: 0 0 40px;
        text-align: center;
    }
    .blog-featured-iv {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 48px;
    }
    .blog-featured-imgs-iv {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .blog-featured-imgs-iv img {
        width: 100%;
        border-radius: 8px;
        object-fit: cover;
        height: 280px;
    }
    .blog-featured-info-iv {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .blog-featured-info-iv h2 {
        font-size: 24px;
        font-weight: 600;
        color: #222;
        margin: 0 0 12px;
        letter-spacing: 0.03em;
        line-height: 1.4;
    }
    .blog-featured-info-iv p {
        font-size: 14px;
        color: #666;
        line-height: 1.7;
        margin: 0 0 16px;
    }
    .blog-featured-date {
        font-size: 12px;
        color: #999;
        letter-spacing: 0.05em;
    }
    .blog-grid2-iv, .blog-grid3-iv {
        display: grid;
        gap: 24px;
        margin-bottom: 48px;
    }
    .blog-grid2-iv { grid-template-columns: 1fr 1fr; }
    .blog-grid3-iv { grid-template-columns: 1fr 1fr 1fr; }
    .blog-card-iv {
        text-decoration: none;
        color: inherit;
        display: block;
        transition: transform 0.3s ease;
    }
    .blog-card-iv:hover { transform: translateY(-4px); }
    .blog-card-iv img {
        width: 100%;
        border-radius: 8px;
        object-fit: cover;
        height: 220px;
        margin-bottom: 14px;
    }
    .blog-card-iv h3 {
        font-size: 16px;
        font-weight: 600;
        color: #222;
        margin: 0 0 8px;
        line-height: 1.5;
        letter-spacing: 0.02em;
    }
    .blog-card-iv p {
        font-size: 13px;
        color: #888;
        margin: 0;
    }
    @media (max-width: 768px) {
        .blog-featured-iv { grid-template-columns: 1fr; }
        .blog-grid2-iv { grid-template-columns: 1fr; }
        .blog-grid3-iv { grid-template-columns: 1fr 1fr; }
        .blog-head-iv { font-size: 24px; }
        .blog-card-iv img { height: 180px; }
    }
</style>
@endpush

@section('content')
<main class="blog-main-iv">
    <div class="blog-wrap-iv">
        <h1 class="blog-head-iv">OUR BLOG</h1>

        <!-- Featured Article -->
        <div class="blog-featured-iv">
            <div class="blog-featured-imgs-iv">
                <img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=600&h=400&fit=crop" alt="Ethnic Fashion Trends" loading="lazy">
                <img src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=600&h=400&fit=crop" alt="Traditional Wear" loading="lazy">
            </div>
            <div class="blog-featured-info-iv">
                <span class="blog-featured-date">June 15, 2025</span>
                <h2>Top 10 Ethnic Wear Trends for Wedding Season 2025</h2>
                <p>From pastel lehengas to fusion sarees, discover the hottest ethnic fashion trends this wedding season.</p>
                <span style="color:#e96894;font-weight:600;font-size:13px;">Read More →</span>
            </div>
        </div>

        <!-- 2-Column Grid -->
        <div class="blog-grid2-iv">
            <a href="#" class="blog-card-iv">
                <img src="https://images.unsplash.com/photo-1620288627223-53302f4e8c74?w=600&h=400&fit=crop" alt="Blog 1" loading="lazy">
                <span class="blog-featured-date">May 28, 2025</span>
                <h3>How to Style Your Saree for a Modern Look</h3>
                <p>Tips and tricks to drape your saree differently for a contemporary vibe.</p>
            </a>
            <a href="#" class="blog-card-iv">
                <img src="https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=600&h=400&fit=crop" alt="Blog 2" loading="lazy">
                <span class="blog-featured-date">May 10, 2025</span>
                <h3>Festive Fashion Guide: What to Wear This Diwali</h3>
                <p>Complete guide to looking your best during the festival of lights.</p>
            </a>
        </div>

        <!-- 3-Column Grid 1 -->
        <div class="blog-grid3-iv">
            <a href="#" class="blog-card-iv">
                <img src="https://images.unsplash.com/photo-1618939304347-e91b1f3d3903?w=400&h=300&fit=crop" alt="Blog 3" loading="lazy">
                <span class="blog-featured-date">Apr 22, 2025</span>
                <h3>The Art of Handloom: Why It Matters</h3>
                <p>Explore the rich heritage behind handwoven fabrics.</p>
            </a>
            <a href="#" class="blog-card-iv">
                <img src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?w=400&h=300&fit=crop" alt="Blog 4" loading="lazy">
                <span class="blog-featured-date">Apr 8, 2025</span>
                <h3>Sustainable Ethnic Fashion: A Growing Movement</h3>
                <p>Why eco-friendly ethnic wear is the future of fashion.</p>
            </a>
            <a href="#" class="blog-card-iv">
                <img src="https://images.unsplash.com/photo-1608744882201-52a7f7f3dd60?w=400&h=300&fit=crop" alt="Blog 5" loading="lazy">
                <span class="blog-featured-date">Mar 15, 2025</span>
                <h3>Accessorizing Your Ethnic Outfit Like a Pro</h3>
                <p>The right jewellery and accessories can transform your look.</p>
            </a>
        </div>

        <!-- 3-Column Grid 2 -->
        <div class="blog-grid3-iv">
            <a href="#" class="blog-card-iv">
                <img src="https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=400&h=300&fit=crop" alt="Blog 6" loading="lazy">
                <span class="blog-featured-date">Mar 1, 2025</span>
                <h3>Color Trends in Ethnic Wear 2025</h3>
                <p>From muted pastels to bold jewel tones — what's in vogue.</p>
            </a>
            <a href="#" class="blog-card-iv">
                <img src="https://images.unsplash.com/photo-1620288627223-53302f4e8c74?w=400&h=300&fit=crop" alt="Blog 7" loading="lazy">
                <span class="blog-featured-date">Feb 14, 2025</span>
                <h3>Valentine's Day Special: Romantic Ethnic Looks</h3>
                <p>Dress to impress with these stunning ethnic outfits.</p>
            </a>
            <a href="#" class="blog-card-iv">
                <img src="https://images.unsplash.com/photo-1617627143750-d86bc21e42bb?w=400&h=300&fit=crop" alt="Blog 8" loading="lazy">
                <span class="blog-featured-date">Jan 20, 2025</span>
                <h3>Winter Wedding Wardrobe Essentials</h3>
                <p>Stay warm and stylish with these ethnic winter picks.</p>
            </a>
        </div>
    </div>
</main>
@endsection