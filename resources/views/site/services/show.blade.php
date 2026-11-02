@extends('layouts.site')

@section('meta_title', $service['meta_title'])
@section('meta_description', $service['meta_description'])

@section('content')
@php $biz = config('ace.business'); @endphp

<x-page-banner
    :image="$service['image']"
    :image-alt="$service['image_alt']"
    :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Services', 'url' => route('services.index')], ['label' => $service['title']]]"
    :subtitle="$service['short']"
    :cta-label="$biz['booking_label']"
    :cta-url="$biz['booking_url']"
>{{ $service['h1'] }}</x-page-banner>

<section class="section">
    <div class="shell">
        {{-- Heading sits in its own centered container above the columns, so it
             gets the full section width instead of being squeezed into the
             text column. Body copy below stays left-aligned for readability. --}}
        <div class="sec-head">
            <span class="eyebrow">About this service</span>
            <h2 class="h-1" data-split>{{ $service['title'] }} in {{ $biz['city'] }}, {{ $biz['state'] }}</h2>
        </div>

        <div class="grid grid--2" style="gap:48px;align-items:start">
            <div class="flow">
                @foreach($service['intro'] as $para)
                    <p class="muted">{{ $para }}</p>
                @endforeach
            </div>

            <aside class="query-card flow">
                <h2 class="h-sm">Other services</h2>
                @foreach($services as $s => $meta)
                    @continue($s === $slug)
                    <a href="{{ route('services.show', $s) }}" style="display:flex;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid var(--line-soft)">
                        <span class="feature-card__icon" style="width:40px;height:40px"><x-icon :name="$meta['icon']" :size="18" /></span>
                        <span><b style="font-family:var(--font-display)">{{ $meta['title'] }}</b></span>
                    </a>
                @endforeach
                <a href="{{ $biz['booking_url'] }}" class="btn btn--block magnetic" target="_blank" rel="noopener" style="margin-top:8px">{{ $biz['booking_label'] }}</a>
            </aside>
        </div>
    </div>
</section>

{{-- WHAT'S INCLUDED ────────────────────────────────────────────── --}}
<section class="section section--panel-2">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">What's included</span>
            <h2 class="h-1" data-split>{{ $service['title'] }} at our Fort Myers shop</h2>
        </div>
        <div class="grid grid--2" style="margin-top:34px;gap:18px">
            @foreach($service['includes'] as [$title, $desc])
                <div class="step reveal"><h3><x-icon name="check" :size="18" /> {{ $title }}</h3><p>{{ $desc }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- WHY ACE + IMAGE ────────────────────────────────────────────── --}}
<section class="section section--dark">
    <div class="shell benefits">
        <div class="benefits__img reveal">
            {{-- [PLACEHOLDER IMAGE - replace] stock photo, not an Ace Collision shop photo --}}
            <img src="{{ public_asset($service['image']) }}" alt="{{ $service['image_alt'] }}" loading="lazy">
        </div>
        <div>
            <span class="eyebrow eyebrow--plain">Why Ace Collision Experts</span>
            <h2 class="h-1" data-split>{{ $biz['years'] }} years of {{ strtolower($service['title']) }} in Fort Myers</h2>
            <ul class="klist">
                <li class="reveal"><span class="ic"><x-icon name="shield" :size="18" /></span><div><h4>Certified technicians</h4><p>Trained and certified on everything from everyday fender benders to exotic and collector vehicles.</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="check" :size="18" /></span><div><h4>Lifetime guarantee</h4><p>{{ $service['guarantee'] }}</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="handshake" :size="18" /></span><div><h4>Insurance handled</h4><p>We work directly with your carrier and document the repair so the claim moves.</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="clock" :size="18" /></span><div><h4>Open 7 days a week</h4><p>{{ $biz['hours'] }}, plus 24-hour emergency service and towing.</p></div></li>
            </ul>
        </div>
    </div>
</section>

{{-- PROCESS ────────────────────────────────────────────────────── --}}
<section class="section">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">Our process</span>
            <h2 class="h-1" data-split>How we approach {{ strtolower($service['title']) }}</h2>
        </div>
        <div class="grid grid--4" style="margin-top:34px">
            @foreach($service['process'] as $i => [$title, $desc])
                <div class="step reveal"><h3><span class="n">0{{ $i + 1 }}</span> {{ $title }}</h3><p>{{ $desc }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- Stats, testimonials, FAQ, map + contact form - shared with every inner page. --}}
@include('partials.site-closing-sections')

{{-- ALL SERVICE AREAS SLIDER ──────────────────────────────────── --}}
<section class="section">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">Where we work</span>
            <h2 class="h-1" data-split>{{ $service['title'] }} across Southwest Florida</h2>
        </div>
        <div class="svc-viewport" style="margin-top:32px">
            <div class="svc-track" data-marquee data-marquee-speed="0.4">
                @foreach($areas as $areaSlug => $area)
                    @php $areaFocus = $services[$area['focus']]; @endphp
                    <a href="{{ route('area', $areaSlug) }}" class="svc-card">
                        <div class="svc-card__img">
                            <img src="{{ public_asset($areaFocus['image']) }}" alt="{{ $areaFocus['image_alt'] }}" loading="lazy">
                        </div>
                        <div class="svc-card__body">
                            <span class="svc-card__ic"><x-icon name="pin" :size="20" /></span>
                            <h3>{{ $area['city'] }}, {{ $biz['state'] }}</h3>
                            <p>{{ $areaFocus['title'] }}</p>
                            <span class="svc-card__more">View area <x-icon name="arrow" :size="13" /></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        <div style="margin-top:30px;text-align:center">
            <a href="{{ route('service-areas') }}" class="btn btn--ghost magnetic">All service areas</a>
        </div>
    </div>
</section>
@endsection
