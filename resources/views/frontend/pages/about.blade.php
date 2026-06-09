@extends('frontend.layouts.app')

@section('title', 'About Us - Indian Virasat')

@push('styles')
<style>
    .about-main-iv {
        padding: 60px 0 80px;
        background: #fff;
    }
    .about-wrap-iv {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .about-head-iv {
        font-size: 32px;
        font-weight: 400;
        letter-spacing: 0.08em;
        color: #222;
        margin: 0 0 40px;
        text-align: center;
    }
    .about-block-iv {
        margin-bottom: 32px;
    }
    .about-block-iv h2 {
        font-size: 20px;
        font-weight: 600;
        color: #222;
        margin: 0 0 12px;
        letter-spacing: 0.05em;
    }
    .about-block-iv p {
        font-size: 15px;
        color: #555;
        line-height: 1.8;
        margin: 0;
    }
    @media (max-width: 768px) {
        .about-head-iv { font-size: 24px; }
        .about-wrap-iv { padding: 0 16px; }
    }
</style>
@endpush

@section('content')
<main class="about-main-iv">
    <div class="about-wrap-iv">
        <h1 class="about-head-iv">ABOUT US</h1>

        <div class="about-block-iv">
            <h2>Our Story</h2>
            <p>
                Indian Virasat was born from a deep love for India's rich textile heritage and a desire to make authentic ethnic fashion accessible to women everywhere. We believe that every woman deserves to feel elegant, confident, and connected to her roots — whether she's attending a wedding, celebrating a festival, or simply embracing her culture in everyday life.
            </p>
        </div>

        <div class="about-block-iv">
            <h2>Our Craft</h2>
            <p>
                Each piece in our collection is thoughtfully designed and meticulously crafted by skilled artisans who have inherited their craft through generations. From intricate embroidery to hand-block printing, from delicate zari work to vibrant tie-dye — every garment tells a story of tradition, skill, and passion.
            </p>
        </div>

        <div class="about-block-iv">
            <h2>Our Promise</h2>
            <p>
                We are committed to delivering quality, authenticity, and style. Every fabric is handpicked, every design is curated with care, and every product undergoes rigorous quality checks before it reaches you. We work directly with weavers and artisans, ensuring fair wages and sustainable practices.
            </p>
        </div>

        <div class="about-block-iv">
            <h2>Join Our Journey</h2>
            <p>
                Indian Virasat is more than a brand — it's a community of women who celebrate tradition with a modern twist. Follow us on social media, share your #IndianVirasat moments, and be part of a movement that honors the past while embracing the future of ethnic fashion.
            </p>
        </div>
    </div>
</main>
@endsection