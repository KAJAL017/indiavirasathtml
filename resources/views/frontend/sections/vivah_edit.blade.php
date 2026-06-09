<section class="vivah-section-iv">
    <div class="vivah-wrap-iv">
        @if($section->title)
            <p class="vivah-heading-iv">{{ $section->title }}</p>
        @endif
        <div class="vivah-grid-iv">
            @if($section->content)
                @foreach($section->content as $item)
                    <div class="vivah-card-iv">
                        <a href="{{ $item['link'] ?? '#' }}">
                            <img src="{{ $item['image'] ?? '' }}" alt="{{ $item['label'] ?? '' }}">
                            @if(!empty($item['label']))
                                <span class="vivah-label-iv">{{ $item['label'] }}</span>
                            @endif
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>
