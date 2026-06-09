@if($settings->general['announcement_enabled'] ?? true)
    <!-- Top Announcement Bar with Marquee -->
    <div class="text-white py-3 text-sm font-medium overflow-hidden" style="background-color: rgb(183, 110, 121);">
        <div class="marquee-container">
            <div class="marquee-content">
                @php
                    $items = explode('||', $settings->general['announcement_text'] ?? '');
                    // Repeat items to ensure smooth marquee
                    $items = array_merge($items, $items, $items);
                @endphp
                @foreach($items as $item)
                    @if(trim($item))
                        <span class="marquee-item">|| {{ trim($item) }} ||</span>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endif