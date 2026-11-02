@extends('layouts.site')

@section('meta_title', 'Auto Body Shop in Fort Myers, FL | Ace Collision Experts')
@section('meta_description', 'Ace Collision Experts is a Fort Myers auto body shop with 13 years of collision repair experience. Paint, dent, aluminum, bumper and auto glass repair, diagnostics and A/C, backed by a written lifetime guarantee.')

@section('content')
@php
    $biz = config('ace.business');
    $totalReviews = collect($biz['ratings'])->sum('count');
    $googleRating = collect($biz['ratings'])->firstWhere('platform', 'Google');
@endphp

{{-- HERO ────────────────────────────────────────────────────────── --}}
<section class="hero">
    <div class="hero__bg">
        {{-- [PLACEHOLDER IMAGE - replace] stock workshop photo, not an Ace Collision shop photo --}}
        <img src="{{ public_asset('images/hero-image.jpg') }}" alt="Technician refinishing a vehicle panel in the body shop at Ace Collision Experts, Fort Myers FL" data-parallax>
    </div>
    <div class="shell hero__inner">
        <div class="hero__lead">
            <h1 class="h-hero" data-split>Auto Body &amp;<br>Collision Repair<br>in Fort Myers</h1>
            <p class="hero__sub">
                "{{ $biz['tagline'] }}." Complete collision repair and auto body services,
                from dent removal and paint refinishing to aluminum and structural work.
                We handle insurance claims, offer 24/7 towing, and work on everyday vehicles and high-end exotics alike.
            </p>
            <div class="hero__cta">
                <a href="{{ $biz['booking_url'] }}" class="btn btn--lg magnetic" target="_blank" rel="noopener">{{ $biz['booking_label'] }}</a>
                <a href="{{ $biz['phone_href'] }}" class="btn btn--ghost btn--lg magnetic">Call {{ $biz['phone'] }}</a>
            </div>
            <div class="statbar">
                <div><b><span data-count="{{ $biz['years'] }}">{{ $biz['years'] }}</span></b><span>Years in business</span></div>
                <div><b><span data-count="{{ $totalReviews }}">{{ $totalReviews }}</span>+</b><span>Reviews on Google, Yelp &amp; Facebook</span></div>
                <div><b>24/7</b><span>Emergency service &amp; towing</span></div>
                <div><b>Lifetime</b><span>Written workmanship guarantee</span></div>
            </div>
        </div>

        {{-- Estimate card, reusing the template's glass hero card --}}
        <div class="hero-quick">
            <span class="hero-quick__eyebrow">Free estimate</span>
            <h2 class="hero-quick__title">Book your estimate online</h2>
            <ul style="list-style:none;padding:0;margin:0;display:grid;gap:12px">
                <li style="display:flex;gap:10px;align-items:flex-start;color:rgba(255,255,255,.85)">
                    <x-icon name="clock" :size="18" /> <span>Open {{ $biz['hours'] }}<br><span style="color:rgba(255,255,255,.55);font-size:.86rem">{{ $biz['hours_note'] }}</span></span>
                </li>
                <li style="display:flex;gap:10px;align-items:flex-start;color:rgba(255,255,255,.85)">
                    <x-icon name="pin" :size="18" /> <span>{{ $biz['street'] }}<br><span style="color:rgba(255,255,255,.55);font-size:.86rem">{{ $biz['city'] }}, {{ $biz['state'] }} {{ $biz['postal_code'] }}</span></span>
                </li>
                <li style="display:flex;gap:10px;align-items:flex-start;color:rgba(255,255,255,.85)">
                    <x-icon name="shield" :size="18" /> <span>We handle the insurance claim<br><span style="color:rgba(255,255,255,.55);font-size:.86rem">All major carriers</span></span>
                </li>
            </ul>
            <a href="{{ $biz['booking_url'] }}" class="btn btn--block magnetic" target="_blank" rel="noopener">{{ $biz['booking_label'] }}</a>
            <a href="{{ $biz['phone_href'] }}" class="btn btn--ghost btn--block magnetic">Call {{ $biz['phone'] }}</a>
            <p class="hero-quick__note">Estimates are free. No obligation.</p>
        </div>
    </div>
</section>

{{-- TRUST STRIP ────────────────────────────────────────────────── --}}
<section class="section section--tight section--panel">
    <div class="shell trust">
        <div>
            <span class="eyebrow eyebrow--plain">Trusted in Fort Myers</span>
            <h2 class="h-1" data-split>{{ $biz['years'] }} years restoring safety, appearance and value</h2>
        </div>
        <a href="{{ $biz['google_business'] }}" target="_blank" rel="noopener" class="trust__rating" style="text-decoration:none">
            <span class="num">{{ $googleRating['score'] }}</span>
            <div>
                <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <span class="mute-2" style="font-size:.82rem">Google rating, {{ $googleRating['count'] }} reviews</span>
            </div>
        </a>
        <div class="trust__card">
            <p>"I brought my Bentley and Porsche to Ace Collision Experts in Fort Myers, and I'm beyond impressed. The team treated both high-end vehicles with exceptional care."</p>
            <b>Rick</b> <span class="mute-2" style="font-size:.82rem">, Fort Myers</span>
        </div>
    </div>
</section>

{{-- WHY CHOOSE US ─────────────────────────────────────────────── --}}
<section class="section">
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

{{-- SERVICES GRID ──────────────────────────────────────────────── --}}
<section class="section section--panel-2">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">What we do</span>
            <h2 class="h-1" data-split>Complete collision repair and auto body services</h2>
        </div>
        <div class="svc-viewport">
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
        <div style="margin-top:34px;text-align:center">
            <a href="{{ route('services.index') }}" class="btn btn--ghost magnetic">All services</a>
        </div>
    </div>
</section>

{{-- ABOUT STATEMENT ────────────────────────────────────────────── --}}
<section class="section section--deep">
    <div class="shell">
        <div class="split-head">
            <div>
                <span class="eyebrow eyebrow--plain">Who we are</span>
                <p class="about__statement" data-split>Our mission is simple: restore your car's safety, appearance and value with <span class="accent">quality you can trust.</span></p>
            </div>
            <a href="{{ route('about') }}" class="btn btn--ghost magnetic">About Us</a>
        </div>
        <div class="about__img reveal">
            <video src="{{ public_asset('images/ace-collision-experts-shop-video.mp4') }}"
                   poster="{{ public_asset('images/hero-image.jpg') }}"
                   controls preload="none" playsinline
                   aria-label="Video tour of the Ace Collision Experts auto body shop in Fort Myers, FL"></video>
        </div>
        <div class="iconbox-row">
            <div class="iconbox reveal">
                <span class="iconbox__ic"><x-icon name="shield" :size="22" /></span>
                <div><h3>Certified excellence</h3><p>Our team is trained and certified to handle everything from everyday fender benders to high-end, exotic and collector vehicles.</p></div>
            </div>
            <div class="iconbox reveal">
                <span class="iconbox__ic"><x-icon name="handshake" :size="22" /></span>
                <div><h3>Premium customer care</h3><p>From clear communication to personalized updates, we treat your vehicle as if it were our own.</p></div>
            </div>
            <div class="iconbox reveal">
                <span class="iconbox__ic"><x-icon name="check" :size="22" /></span>
                <div><h3>Guaranteed service</h3><p>Every repair we perform is backed by our written lifetime guarantee for as long as you own your vehicle.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- PROCESS ───────────────────────────────────────────────────── --}}
<section class="section section--tight">
    <div class="shell">
        <div class="grid grid--4">
            <div class="step reveal"><h3><span class="n">01</span> Free estimate</h3><p>Book online or call. We inspect the vehicle, including the damage hiding behind the panel, and explain what the repair actually involves.</p></div>
            <div class="step reveal"><h3><span class="n">02</span> Insurance &amp; pre-repair scan</h3><p>We handle the claim with your carrier and run a pre-repair diagnostic scan so hidden faults are documented before work starts.</p></div>
            <div class="step reveal"><h3><span class="n">03</span> Repair &amp; refinish</h3><p>OEM-approved methods, premium materials and color-matched refinishing, carried out by certified technicians.</p></div>
            <div class="step reveal"><h3><span class="n">04</span> Post-repair scan &amp; handover</h3><p>A final scan confirms every safety system is calibrated, then your vehicle goes home with a written lifetime guarantee.</p></div>
        </div>
    </div>
</section>

{{-- SERVICE AREA TEASER ───────────────────────────────────────── --}}
<section class="section section--panel-2">
    <div class="shell">
        <div class="split-head">
            <div>
                <span class="eyebrow eyebrow--plain">Where we work</span>
                <h2 class="h-1" data-split>Serving Fort Myers and Southwest Florida</h2>
            </div>
            <a href="{{ route('service-areas') }}" class="btn btn--ghost magnetic">All service areas</a>
        </div>
        <p class="lede" style="max-width:62ch;margin-top:10px">
            We are based on Hemingway Drive in Fort Myers and take vehicles from across Lee County and into Charlotte County.
        </p>
        <div class="svc-viewport" style="margin-top:32px">
            <div class="svc-track" data-marquee data-marquee-speed="0.4">
                @foreach($areas as $areaSlug => $area)
                    @php $focusService = $services[$area['focus']]; @endphp
                    <a href="{{ route('area', $areaSlug) }}" class="svc-card">
                        <div class="svc-card__img">
                            <img src="{{ public_asset($focusService['image']) }}" alt="{{ $focusService['image_alt'] }}" loading="lazy">
                        </div>
                        <div class="svc-card__body">
                            <span class="svc-card__ic"><x-icon name="pin" :size="20" /></span>
                            <h3>{{ $area['city'] }}, {{ $biz['state'] }}</h3>
                            <p>{{ $focusService['title'] }}</p>
                            <span class="svc-card__more">View area <x-icon name="arrow" :size="13" /></span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Stats, testimonials, FAQ, map + contact form - shared with every inner page.
     Stats section is white here (not gray) since the section right above it
     on the home page is already gray. --}}
@include('partials.site-closing-sections', ['closingStatsBg' => ''])

{{-- CTA BAND ─────────────────────────────────────────────────── --}}
{{-- Kept as the last section on the page, immediately above the footer. --}}
<section class="section section--tight">
    <div class="shell">
        <div class="cta-band reveal">
            <h2 class="h-1">Damaged vehicle? Let's get it back to pre-accident condition.</h2>
            <div class="row">
                <a href="{{ $biz['booking_url'] }}" class="btn btn--light btn--lg magnetic" target="_blank" rel="noopener">{{ $biz['booking_label'] }}</a>
                <a href="{{ $biz['phone_href'] }}" class="btn btn--ghost btn--lg magnetic">Call {{ $biz['phone'] }}</a>
            </div>
        </div>
    </div>
</section>
@endsection
