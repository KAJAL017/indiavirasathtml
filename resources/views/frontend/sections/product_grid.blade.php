@php
    $products = $section->getProducts(8);
@endphp

@if($section->banner_url)
    <section class="bestseller-banner-iv">
        <a href="{{ $section->link_url ?: '#' }}">
            <img src="{{ $section->banner_url }}" alt="{{ $section->title }}" class="bestseller-banner-img-iv">
        </a>
    </section>
@endif

@if($products->count() > 0)
    <section class="bs-grid-iv">
        <div class="bs-grid-wrap-iv">
            <div class="bs-grid-row-iv">
                @foreach($products as $product)
                    <div class="bs-card-iv" onclick="window.location.href='{{ route('frontend.product.details', $product->slug) }}'">
                        <a href="{{ route('frontend.product.details', $product->slug) }}" class="bs-card-link-iv">
                            <div class="bs-card-img-iv">
                                @php $featuredImage = $product->images->first(); @endphp
                                <img src="{{ $featuredImage ? $featuredImage->image_url : 'https://ui-avatars.com/api/?name=Product' }}" alt="{{ $product->name }}">
                                
                                {{-- Sizes (Optional/Static for now as per design) --}}
                                <div class="bs-card-sizes-iv">
                                    <span>XS</span><span>S</span><span>M</span><span>L</span><span>XL</span><span>2XL</span>
                                </div>
                            </div>
                            <div class="bs-card-info-iv">
                                <p class="bs-card-name-iv">{{ $product->name }}</p>
                                <div class="bs-card-price-iv">
                                    @php
                                        $minVariant = $product->variants->sortBy('price')->first();
                                    @endphp
                                    @if($minVariant)
                                        <span class="bs-price-new-iv">₹ {{ number_format($minVariant->price, 0) }}</span>
                                        @if($minVariant->compare_price > $minVariant->price)
                                            <span class="bs-price-old-iv">₹ {{ number_format($minVariant->compare_price, 0) }}</span>
                                            <span class="bs-price-off-iv">{{ round((($minVariant->compare_price - $minVariant->price) / $minVariant->compare_price) * 100) }}% OFF</span>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
