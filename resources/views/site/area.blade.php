@extends('layouts.site')

{{--
    One reusable view for all 10 service-area landing pages. Content is driven
    by config('ace.areas'); the page leads with the city + focus service it is
    built to rank for, then covers the whole business underneath.
--}}

@section('meta_title', $area['meta_title'])
@section('meta_description', $area['meta_description'])

@section('content')
@php
    $biz = config('ace.business');
    $city = $area['city'];
@endphp

<x-page-banner
    image="images/collision-damage-repair-fort-myers.jpg"
    :image-alt="'Collision damage repaired for '.$city.', FL drivers at Ace Collision Experts'"
    :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Service Areas', 'url' => route('service-areas')], ['label' => $city.', '.$biz['state']]]"
    :subtitle="$focus['short']"
    :cta-label="$biz['booking_label']"
    :cta-url="$biz['booking_url']"
>{{ $area['h1'] }}</x-page-banner>

<section class="section">
    <div class="shell">
        {{-- Heading sits in its own centered container above the columns, so it
             gets the full section width instead of being squeezed into the
             text column. Body copy below stays left-aligned for readability. --}}
        <div class="sec-head">
            <span class="eyebrow">About our work in {{ $city }}</span>
            <h2 class="h-1" data-split>{{ $focus['title'] }} for {{ $city }} drivers</h2>
        </div>

        <div class="grid grid--2" style="gap:48px;align-items:start">
            {{-- Slightly larger body copy than the site default so this column
                 does not read as thin next to the locations card. --}}
            <div class="flow" style="font-size:1.1rem;line-height:1.75">
                <p class="muted">{{ $area['local'] }}</p>
                <p class="muted">
                    Ace Collision Experts is based at {{ $biz['street'] }}, {{ $biz['city'] }}, a short drive from
                    {{ $city }}, and we have been repairing vehicles for {{ $area['county'] }} drivers
                    for {{ $biz['years'] }} years. We handle the insurance claim, offer 24/7 towing if your vehicle isn't
                    drivable, and back every repair with a written lifetime guarantee.
                </p>
                @if(!empty($area['detail']))
                    <p class="muted">{{ $area['detail'] }}</p>
                @endif
                @foreach($area['extra'] ?? [] as $para)
                    <p class="muted">{{ $para }}</p>
                @endforeach
            </div>

            <aside class="query-card flow">
                <h2 class="h-sm">Other locations</h2>
                @foreach($areas as $otherSlug => $other)
                    @continue($otherSlug === $slug)
                    <a href="{{ route('area', $otherSlug) }}" style="display:flex;gap:12px;align-items:center;padding:12px 0;border-bottom:1px solid var(--line-soft)">
                        <span class="feature-card__icon" style="width:40px;height:40px"><x-icon name="pin" :size="18" /></span>
                        <span><b style="font-family:var(--font-display)">{{ $other['city'] }}, {{ $biz['state'] }}</b></span>
                    </a>
                @endforeach
                <a href="{{ $biz['booking_url'] }}" class="btn btn--block magnetic" target="_blank" rel="noopener" style="margin-top:8px">{{ $biz['booking_label'] }}</a>
            </aside>
        </div>
    </div>
</section>

{{-- FOCUS SERVICE DETAIL ──────────────────────────────────────── --}}
<section class="section section--panel-2">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">{{ $city }}, {{ $biz['state'] }}</span>
            <h2 class="h-1" data-split>What {{ strtolower($focus['title']) }} involves</h2>
        </div>
        <div class="grid grid--2" style="margin-top:34px;gap:18px">
            @foreach($focus['includes'] as [$title, $desc])
                <div class="step reveal"><h3><x-icon name="check" :size="18" /> {{ $title }}</h3><p>{{ $desc }}</p></div>
            @endforeach
        </div>
        <div style="margin-top:30px">
            <a href="{{ route('services.show', $focusSlug) }}" class="btn btn--ghost magnetic">More on {{ $focus['title'] }}</a>
        </div>
    </div>
</section>

{{-- WHY ACE COLLISION EXPERTS ─────────────────────────────────── --}}
<section class="section section--dark">
    <div class="shell benefits">
        <div class="benefits__img reveal">
            {{-- [PLACEHOLDER IMAGE - replace] stock photo, not an Ace Collision shop photo --}}
            <img src="{{ public_asset('images/collision-damage-repair-fort-myers.jpg') }}" alt="Collision damage repaired for {{ $city }}, FL drivers at Ace Collision Experts in Fort Myers" loading="lazy">
        </div>
        <div>
            <span class="eyebrow eyebrow--plain">Why {{ $city }} chooses Ace</span>
            <h2 class="h-1" data-split>Repairs done right the first time</h2>
            <ul class="klist">
                <li class="reveal"><span class="ic"><x-icon name="shield" :size="18" /></span><div><h4>Certified excellence</h4><p>Trained and certified on everyday vehicles, high-end exotics and collector cars alike.</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="check" :size="18" /></span><div><h4>Written lifetime guarantee</h4><p>Backed for as long as you own the vehicle.</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="handshake" :size="18" /></span><div><h4>Insurance claims handled</h4><p>We work with all major carriers and document the repair properly.</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="clock" :size="18" /></span><div><h4>Open 7 days, 24/7 emergency</h4><p>{{ $biz['hours'] }}, with round-the-clock emergency service and towing.</p></div></li>
            </ul>
        </div>
    </div>
</section>

{{-- OUR PROCESS ────────────────────────────────────────────────── --}}
<section class="section">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">Our process</span>
            <h2 class="h-1" data-split>How we approach {{ strtolower($focus['title']) }} for {{ $city }} drivers</h2>
        </div>
        <div class="grid grid--4" style="margin-top:34px">
            @foreach($focus['process'] as $i => [$title, $desc])
                <div class="step reveal"><h3><span class="n">0{{ $i + 1 }}</span> {{ $title }}</h3><p>{{ $desc }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- Stats, testimonials, FAQ, map + contact form - shared with every inner page. --}}
@include('partials.site-closing-sections')

{{-- ALL SERVICES SLIDER ────────────────────────────────────────── --}}
<section class="section">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">Full service list</span>
            <h2 class="h-1" data-split>Every service we offer {{ $city }} drivers</h2>
        </div>
        <div class="svc-viewport" style="margin-top:32px">
            <div class="svc-track" data-marquee data-marquee-speed="0.4">
                @foreach($services as $svcSlug => $service)
                    <a href="{{ route('services.show', $svcSlug) }}" class="svc-card">
                        <div class="svc-card__img">
                            <img src="{{ public_asset($service['image']) }}" alt="{{ $service['image_alt'] }}" loading="lazy">
                        </div>
                        <div class="svc-card__body">
                            <span class="svc-card__ic"><x-icon :name="$service['icon']" :size="20" /></span>
                            <h3>{{ $service['title'] }}</h3>
                            <p>{{ $service['short'] }}</p>
                            <span class="svc-card__more">Learn more <x-icon name="arrow" :size="13" /></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        <div style="margin-top:30px;text-align:center">
            <a href="{{ route('services.index') }}" class="btn btn--ghost magnetic">All services</a>
        </div>
    </div>
</section>
@endsection
