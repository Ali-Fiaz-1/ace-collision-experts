@extends('layouts.site')

@section('meta_title', 'Collision Repair FAQs | Ace Collision Experts, Fort Myers FL')
@section('meta_description', 'Answers to common questions about collision repair in Fort Myers, FL: insurance claims, free estimates, turnaround time, our lifetime warranty, 24-hour emergency service and diagnostic scans.')

@section('content')
@php
    // [CONFIRM WITH JASON] markers are left visible on the page so they are
    // obvious in review, but stripped from the structured data so the JSON-LD
    // stays clean if this ships before the answers are confirmed.
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($faqs)->map(fn ($f) => [
            '@type' => 'Question',
            'name' => $f[0],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => trim(preg_replace('/\s*\[CONFIRM WITH JASON[^\]]*\]/', '', $f[1])),
            ],
        ])->all(),
    ];
@endphp

<x-page-banner
    image="images/collision-damage-repair-fort-myers.jpg"
    image-alt="Vehicle repaired at Ace Collision Experts, Fort Myers FL"
    :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'FAQ']]"
    subtitle="The questions we get asked most often in the shop."
>Collision Repair FAQs</x-page-banner>

<section class="section">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">FAQ</span>
            <h2 class="h-1" data-split>Frequently Asked Questions</h2>
        </div>

        <div class="acc" data-acc>
            @foreach($faqs as $i => [$q, $a])
                <div class="acc__item {{ $i === 0 ? 'open' : '' }}">
                    <button type="button" class="acc__q">{{ $q }}</button>
                    <div class="acc__a"><p>{{ $a }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection
