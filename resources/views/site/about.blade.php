@extends('layouts.site')

@section('meta_title', 'About Ace Collision Experts | Fort Myers Auto Body Shop')
@section('meta_description', 'Ace Collision Experts has spent 13 years repairing vehicles in Fort Myers, FL. Certified technicians, OEM-approved methods, insurance claims handled, and a written lifetime guarantee on every repair.')

@section('content')
@php
    $biz = config('ace.business');
    $taglineQuoted = '"'.$biz['tagline'].'"';
@endphp

<x-page-banner
    image="images/hero-image.jpg"
    image-alt="Certified technician working on a vehicle in the Ace Collision Experts body shop, Fort Myers FL"
    :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'About Us']]"
    :subtitle="$taglineQuoted"
>{{ $biz['years'] }} Years Restoring Cars, and Confidence, in Fort Myers</x-page-banner>

<section class="section">
    <div class="shell">
        <div class="grid grid--2" style="gap:48px;align-items:center">
            <div class="flow">
                <span class="eyebrow eyebrow--plain">Our story</span>
                <h2 class="h-1" data-split>{{ $biz['years'] }} years of honest work in Fort Myers</h2>
                <p class="muted">
                    At Ace Collision Experts, we provide complete collision repair and auto body services, everything from
                    dent removal and paint refinishing to aluminum and frame repair. We handle insurance claims, offer 24/7
                    towing, and specialize in both everyday vehicles and high-end exotics. Our mission is simple: restore
                    your car's safety, appearance and value with quality you can trust.
                </p>
                <p class="muted">
                    We have been doing this in {{ $biz['city'] }} for {{ $biz['years'] }} years, from our shop at
                    {{ $biz['street'] }}. In that time the work has changed more than most people realize. A modern bumper
                    is full of sensors, a windshield is a structural component, and half the vehicles on the road now use
                    aluminum panels that cannot be repaired in the same bay as steel. We invested in the equipment and the
                    certification to do that work properly, rather than the way it used to be done.
                </p>
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:8px">
                    <a href="{{ $biz['booking_url'] }}" class="btn btn--lg magnetic" target="_blank" rel="noopener">{{ $biz['booking_label'] }}</a>
                    <a href="{{ route('contact') }}" class="btn btn--ghost btn--lg magnetic">Contact us</a>
                </div>
            </div>
            <div class="about__img" style="margin-top:0;max-width:340px;margin-inline:auto">
                <img src="{{ public_asset('images/hero-image.jpg') }}" style="aspect-ratio:4/5" alt="Certified technician working on a vehicle in the Ace Collision Experts body shop, Fort Myers FL">
            </div>
        </div>
    </div>
</section>


{{-- VALUES ────────────────────────────────────────────────────── --}}
<section class="section">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">What we stand on</span>
            <h2 class="h-1" data-split>Why customers trust us with their vehicles</h2>
        </div>
        <div class="iconbox-row" style="margin-top:32px">
            <div class="iconbox reveal">
                <span class="iconbox__ic"><x-icon name="shield" :size="22" /></span>
                <div><h3>Certified excellence</h3><p>Our team is trained and certified to handle everything from everyday fender benders to high-end, exotic and collector vehicles.</p></div>
            </div>
            <div class="iconbox reveal">
                <span class="iconbox__ic"><x-icon name="handshake" :size="22" /></span>
                <div><h3>Premium customer care</h3><p>Your satisfaction drives everything we do. From clear communication to personalized updates, we treat your vehicle as if it were our own.</p></div>
            </div>
            <div class="iconbox reveal">
                <span class="iconbox__ic"><x-icon name="check" :size="22" /></span>
                <div><h3>Guaranteed service</h3><p>Every repair we perform is backed by our written lifetime guarantee for as long as you own your vehicle.</p></div>
            </div>
            <div class="iconbox reveal">
                <span class="iconbox__ic"><x-icon name="star" :size="22" /></span>
                <div><h3>Trusted work</h3><p>Our reputation is built on results. Customers trust us because we deliver consistent quality, honest assessments, and repairs done right the first time.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- WHY CHOOSE US ─────────────────────────────────────────────── --}}
<section class="section section--dark">
    <div class="shell benefits">
        <div class="benefits__img reveal">
            {{-- [PLACEHOLDER IMAGE - replace] stock workshop photo, not an Ace Collision shop photo --}}
            <img src="{{ public_asset('images/hero-image.jpg') }}" alt="Certified technician working on a vehicle at Ace Collision Experts, Fort Myers FL" loading="lazy">
        </div>
        <div>
            <span class="eyebrow eyebrow--plain">Why Choose Us</span>
            <h2 class="h-1" data-split>The reasons Fort Myers trusts us with their vehicles</h2>
            <ul class="klist">
                <li class="reveal"><span class="ic"><x-icon name="shield" :size="18" /></span><div><h4>Certified excellence</h4><p>Our team is trained and certified to handle everything from everyday fender benders to high-end, exotic and collector vehicles.</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="handshake" :size="18" /></span><div><h4>Premium customer care</h4><p>From clear communication to personalized updates, we treat your vehicle as if it were our own.</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="check" :size="18" /></span><div><h4>Guaranteed service</h4><p>Every repair we perform is backed by our written lifetime guarantee for as long as you own your vehicle.</p></div></li>
                <li class="reveal"><span class="ic"><x-icon name="star" :size="18" /></span><div><h4>Trusted work</h4><p>Our reputation is built on results. Customers trust us because we deliver consistent quality and honest assessments.</p></div></li>
            </ul>
        </div>
    </div>
</section>

{{-- WHAT WE DO ────────────────────────────────────────────────── --}}
<section class="section section--panel-2">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">What we do</span>
            <h2 class="h-1" data-split>Seven services under one roof</h2>
        </div>
        <div class="svc-viewport" style="margin-top:32px">
            <div class="svc-track" data-marquee data-marquee-speed="0.4">
                @foreach($services as $slug => $service)
                    <a href="{{ route('services.show', $slug) }}" class="svc-card">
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
    </div>
</section>

{{-- SERVICE AREA ──────────────────────────────────────────────── --}}
<section class="section">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">Where we work</span>
            <h2 class="h-1" data-split>Serving {{ $biz['service_area'] }}</h2>
        </div>
        <p class="lede" style="max-width:64ch;margin-top:12px">
            From our {{ $biz['city'] }} shop we serve drivers across Lee County and into Charlotte County.
        </p>
        <div class="grid grid--3" style="margin-top:28px">
            @foreach($areas as $areaSlug => $area)
                <a href="{{ route('area', $areaSlug) }}" class="feature-card reveal">
                    <span class="feature-card__icon"><x-icon name="pin" :size="20" /></span>
                    <h3 style="font-size:1.05rem">{{ $area['city'] }}, {{ $biz['state'] }}</h3>
                    <span class="feature-card__more">View area <x-icon name="arrow" :size="13" /></span>
                </a>
            @endforeach
        </div>

    </div>
</section>

{{-- Stats, testimonials, FAQ, map + contact form - shared with every inner page. --}}
@include('partials.site-closing-sections')
@endsection
