<section class="arch-section-iv">
    <div class="arch-wrap-iv">
        @if($section->content)
            @foreach($section->content as $item)
                <a href="{{ $item['link'] ?? '#' }}" class="arch-card-iv">
                    <img src="{{ $item['image'] ?? '' }}" alt="Arch Item">
                </a>
            @endforeach
        @endif
    </div>
</section>
