<section class="trust-section-iv">
    <div class="trust-wrap-iv">
        @if($section->content)
            @foreach($section->content as $item)
                <div class="trust-item-iv">
                    <img src="{{ $item['icon'] ?? '' }}" alt="{{ $item['label'] ?? '' }}" class="trust-icon-iv">
                    <p class="trust-label-iv">{{ $item['label'] ?? '' }}</p>
                </div>
            @endforeach
        @endif
    </div>
</section>
