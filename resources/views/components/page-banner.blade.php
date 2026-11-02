@props([
    'image' => 'images/collision-damage-repair-fort-myers.jpg',
    'imageAlt' => 'Ace Collision Experts auto body shop, Fort Myers FL',
    'crumbs' => [],           // [['label' => 'Services', 'url' => route(...)], ...] - last item has no url
    'subtitle' => null,
    'ctaLabel' => null,
    'ctaUrl' => null,
])
<section class="page-banner">
    <div class="page-banner__bg">
        <img src="{{ public_asset($image) }}" alt="{{ $imageAlt }}">
    </div>
    <div class="shell page-banner__inner">
        @if(count($crumbs))
            <p class="page-banner__crumb">
                @foreach($crumbs as $i => $crumb)
                    @if($i > 0) &nbsp;/&nbsp; @endif
                    @if(($crumb['url'] ?? null) && $i < count($crumbs) - 1)
                        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                    @else
                        <span>{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </p>
        @endif

        <h1 class="h-lg" data-split>{{ $slot }}</h1>

        @if($subtitle)
            <p>{{ $subtitle }}</p>
        @endif

        @if($ctaLabel && $ctaUrl)
            <a href="{{ $ctaUrl }}" class="btn btn--lg magnetic" target="_blank" rel="noopener">{{ $ctaLabel }}</a>
        @endif
    </div>
</section>
