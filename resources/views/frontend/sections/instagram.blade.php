<section class="insta-section-iv">
    <div class="insta-wrap-iv">
        @if($section->title)
            <p class="insta-heading-iv">{{ $section->title }}</p>
        @endif
        <div class="insta-grid-iv">
            @if($section->content)
                @foreach($section->content as $index => $item)
                    <div class="insta-item-iv" onclick="openInstaModal({{ $index }})">
                        <img src="{{ $item['image'] ?? '' }}" alt="Insta Post {{ $index + 1 }}">
                        <div class="insta-overlay-iv"><i class="fab fa-instagram"></i></div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

@push('scripts')
<script>
    @if($section->content)
        var dynamicInstaPosts = {!! json_encode($section->content) !!};
        // If multiple instagram sections exist, this might overwrite, 
        // but typically there's only one.
        if (typeof instaPosts === 'undefined') {
            var instaPosts = dynamicInstaPosts.map(item => ({
                img: item.image,
                caption: item.caption
            }));
        }
    @endif
</script>
@endpush
