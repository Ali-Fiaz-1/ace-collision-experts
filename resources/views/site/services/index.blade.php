@extends('layouts.site')

@section('meta_title', 'Collision Repair & Auto Body Services in Fort Myers, FL | Ace Collision Experts')
@section('meta_description', 'The seven services offered by Ace Collision Experts in Fort Myers, FL: auto paint repair, dent removal, aluminum repair, bumper repair, diagnostic scanning, A/C service and auto glass repair.')

@section('content')
@php $biz = config('ace.business'); @endphp

<x-page-banner
    image="images/hero-image.jpg"
    image-alt="Technician working on a vehicle at Ace Collision Experts, Fort Myers FL"
    :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Services']]"
    subtitle="Complete collision repair and auto body services, everything from dent removal and paint refinishing to aluminum and structural repair. Insurance claims handled, 24/7 towing, and a written lifetime guarantee on every repair."
>Auto Body &amp; Collision Repair Services in Fort Myers, FL</x-page-banner>

<section class="section">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">What we do</span>
            <h2 class="h-1" data-split>Our Services</h2>
        </div>
        <div class="svc-grid">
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

{{-- Stats, testimonials, FAQ, map + contact form - shared with every inner page. --}}
@include('partials.site-closing-sections')
@endsection
