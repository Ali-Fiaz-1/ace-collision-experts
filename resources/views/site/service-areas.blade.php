@extends('layouts.site')

@section('meta_title', 'Service Areas | Collision Repair Across Southwest Florida | Ace Collision Experts')
@section('meta_description', 'Ace Collision Experts serves Fort Myers and Southwest Florida, including Cape Coral, Lehigh Acres, Bonita Springs, North Fort Myers, Estero, San Carlos Park, Villas, Cypress Lake, Gateway and Punta Gorda.')

@section('content')
@php $biz = config('ace.business'); @endphp

<x-page-banner
    image="images/collision-damage-repair-fort-myers.jpg"
    image-alt="Vehicle damage repaired for drivers across Southwest Florida at Ace Collision Experts"
    :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Service Areas']]"
    subtitle="Our shop is at {{ $biz['street'] }} in {{ $biz['city'] }}, and we take vehicles from across Lee County and into Charlotte County. If your vehicle isn't safe to drive, call {{ $biz['phone'] }} and we'll arrange towing."
>Collision Repair Service Areas in Southwest Florida</x-page-banner>

<section class="section">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">Where we work</span>
            <h2 class="h-1" data-split>Our Service Areas</h2>
        </div>
        <div class="svc-grid">
            @foreach($areas as $slug => $area)
                @php $focusService = $services[$area['focus']]; @endphp
                <a href="{{ route('area', $slug) }}" class="svc-card">
                    <div class="svc-card__img">
                        <img src="{{ public_asset($focusService['image']) }}" alt="{{ $focusService['image_alt'] }}" loading="lazy">
                    </div>
                    <div class="svc-card__body">
                        <span class="svc-card__ic"><x-icon name="pin" :size="20" /></span>
                        <h3>{{ $area['city'] }}, {{ $biz['state'] }}</h3>
                        <p>{{ $focusService['title'] }} &mdash; plus every other service we offer, {{ $area['county'] }}.</p>
                        <span class="svc-card__more">View {{ $area['city'] }} <x-icon name="arrow" :size="13" /></span>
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
