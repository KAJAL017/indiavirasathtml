<!-- Footer -->
<footer class="footer-iv">
    <div class="footer-bg-iv"></div>
    <div class="footer-content-iv">
        <!-- Column 1: Logo + Social + Description -->
        <div class="footer-col-iv footer-col1-iv">
            <div class="footer-logo-iv">
                @if(!empty($settings->general['logo']))
                    <img src="{{ asset('storage/' . $settings->general['logo']) }}" alt="{{ $settings->general['site_name'] ?? 'Indian Virasat' }}">
                @else
                    <img src="https://indianvirasat.com/cdn/shop/files/logo_393_da886e95-4594-4a48-9e39-bb36fb6fa1be.png?height=136&v=1762570639" alt="Indian Virasat">
                @endif
                <div>
                    <p class="footer-brand-iv">{{ strtoupper($settings->general['site_name'] ?? 'Indian Virasat') }}</p>
                    <p class="footer-tagline-iv">Timeless Elegance</p>
                </div>
            </div>
            <p class="footer-desc-iv">
                {{ $settings->footer['footer_text'] ?? "Blending tradition with modern trends, Indian Virasat celebrates the essence of today's woman through timeless ethnic, fusion and western styles crafted with elegance and detail." }}
            </p>
            <div class="footer-social-iv">
                @if(!empty($settings->social['facebook']))
                    <a href="{{ $settings->social['facebook'] }}" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                @endif
                @if(!empty($settings->social['instagram']))
                    <a href="{{ $settings->social['instagram'] }}" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                @endif
                @if(!empty($settings->social['x']))
                    <a href="{{ $settings->social['x'] }}" target="_blank" aria-label="X"><i class="fab fa-x-twitter"></i></a>
                @endif
                @if(!empty($settings->social['pinterest']))
                    <a href="{{ $settings->social['pinterest'] }}" target="_blank" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                @endif
                @if(!empty($settings->social['youtube']))
                    <a href="{{ $settings->social['youtube'] }}" target="_blank" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                @endif
            </div>
            <div class="footer-apps-iv">
                <a href="#" class="footer-app-badge-iv" style="background: #000;">
                    <span style="font-size:8px; display:block; opacity:0.7;">GET IT ON</span>
                    Google Play
                </a>
                <a href="#" class="footer-app-badge-iv" style="background: #000;">
                    <span style="font-size:8px; display:block; opacity:0.7;">Download on the</span>
                    App Store
                </a>
            </div>
        </div>

        <!-- Column 2: Info & Support -->
        <div class="footer-col-iv">
            <h4 class="footer-col-title-iv">{{ $menus['footer_info']->name ?? 'INFO & SUPPORT' }}</h4>
            <ul class="footer-links-iv">
                @if(isset($menus['footer_info']) && $menus['footer_info']->items->count() > 0)
                    @foreach($menus['footer_info']->items as $item)
                        <li><a href="{{ url($item->url) }}" target="{{ $item->target }}">{{ $item->title }}</a></li>
                    @endforeach
                @else
                    <li><a href="{{ route('frontend.about') }}">About Us</a></li>
                    <li><a href="{{ route('frontend.contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('frontend.shipping-policy') }}">Shipping Policy</a></li>
                    <li><a href="{{ route('frontend.refund-policy') }}">Returns & Refunds</a></li>
                    <li><a href="{{ route('frontend.wholesale') }}">Wholesale</a></li>
                @endif
            </ul>
        </div>

        <!-- Column 3: Quick Links -->
        <div class="footer-col-iv">
            <h4 class="footer-col-title-iv">{{ $menus['footer_quick_links']->name ?? 'QUICK LINKS' }}</h4>
            <ul class="footer-links-iv">
                @if(isset($menus['footer_quick_links']) && $menus['footer_quick_links']->items->count() > 0)
                    @foreach($menus['footer_quick_links']->items as $item)
                        <li><a href="{{ url($item->url) }}" target="{{ $item->target }}">{{ $item->title }}</a></li>
                    @endforeach
                @else
                    <li><a href="{{ route('frontend.collection', 'new-arrivals') }}">New Arrivals</a></li>
                    <li><a href="{{ route('frontend.collection', 'suit-sets') }}">Suit Sets</a></li>
                    <li><a href="{{ route('frontend.collection', 'western-wear-1') }}">Western Wear</a></li>
                    <li><a href="{{ route('frontend.blog') }}">Blog</a></li>
                    <li><a href="{{ route('frontend.terms') }}">Terms & Conditions</a></li>
                    <li><a href="{{ route('frontend.privacy-policy') }}">Privacy Policy</a></li>
                @endif
            </ul>
        </div>

        <!-- Column 4: Newsletter -->
        <div class="footer-col-iv">
            <h4 class="footer-col-title-iv">NEWSLETTER</h4>
            <p class="footer-newsletter-desc-iv">Subscribe to receive updates, access to exclusive deals, and more.</p>
            <form class="footer-email-form-iv">
                <input type="email" placeholder="Enter your email" class="footer-email-input-iv" required>
                <button type="submit" class="footer-email-btn-iv">→</button>
            </form>
        </div>
    </div>
    <div class="footer-bottom-iv">
        © {{ date('Y') }} {{ $settings->general['site_name'] ?? 'Indian Virasat' }}. {{ $settings->footer['copyright_text'] ?? 'All Rights Reserved.' }}
    </div>
</footer>
