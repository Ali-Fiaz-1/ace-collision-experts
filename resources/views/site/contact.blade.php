@extends('layouts.site')

@section('meta_title', 'Contact Ace Collision Experts | Auto Body Shop in Fort Myers, FL')
@section('meta_description', 'Contact Ace Collision Experts at 2238 Hemingway Dr D, Fort Myers, FL 33912. Call (239) 219-5064, email us, or book a free estimate online. Open 7 days a week with 24-hour emergency service.')

@section('content')
@php $biz = config('ace.business'); @endphp

<x-page-banner
    image="images/hero-image.jpg"
    image-alt="Ace Collision Experts auto body shop team, Fort Myers FL"
    :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Contact Us']]"
    subtitle="Book a free estimate online, call us, or send a message below. We are open {{ $biz['hours'] }}, and we run 24-hour emergency service and towing outside those hours."
>Contact Ace Collision Experts in Fort Myers, FL</x-page-banner>

<section class="section">
    <div class="shell">
        <div class="grid grid--2" style="gap:44px;align-items:start">
            <div class="flow">
                <div class="grid grid--2" style="gap:14px">
                    <div class="step"><h3><x-icon name="phone" :size="18" /> Phone</h3><p><a href="{{ $biz['phone_href'] }}">{{ $biz['phone'] }}</a></p></div>
                    <div class="step"><h3><x-icon name="mail" :size="18" /> Email</h3><p><a href="mailto:{{ $biz['email'] }}">{{ $biz['email'] }}</a></p></div>
                    <div class="step"><h3><x-icon name="pin" :size="18" /> Address</h3><p>{{ $biz['street'] }}<br>{{ $biz['city'] }}, {{ $biz['state'] }} {{ $biz['postal_code'] }}</p></div>
                    <div class="step"><h3><x-icon name="clock" :size="18" /> Hours</h3><p>{{ $biz['hours'] }}<br>{{ $biz['hours_note'] }}</p></div>
                </div>

                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:6px">
                    <a href="{{ $biz['booking_url'] }}" class="btn btn--lg magnetic" target="_blank" rel="noopener">{{ $biz['booking_label'] }}</a>
                    <a href="{{ $biz['phone_href'] }}" class="btn btn--ghost btn--lg magnetic">Call now</a>
                </div>

                <div class="footer-social" style="margin-top:8px">
                    <a href="{{ $biz['instagram'] }}" target="_blank" rel="noopener" aria-label="Ace Collision Experts on Instagram"><x-icon name="spark" :size="15" /></a>
                    <a href="{{ $biz['facebook'] }}" target="_blank" rel="noopener" aria-label="Ace Collision Experts on Facebook"><x-icon name="chat" :size="15" /></a>
                    <a href="{{ $biz['google_business'] }}" target="_blank" rel="noopener" aria-label="Ace Collision Experts on Google"><x-icon name="star" :size="15" /></a>
                </div>

                {{-- Official Google Business Profile map embed --}}
                <div style="margin-top:14px;border:1px solid var(--line);border-radius:var(--r-lg);overflow:hidden">
                    <iframe
                        title="Map showing Ace Collision Experts at 2238 Hemingway Dr D, Fort Myers, FL 33912"
                        src="{{ $biz['map_embed_src'] }}"
                        width="100%" height="320" style="border:0;display:block" loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <a href="{{ $biz['map_place_url'] }}" target="_blank" rel="noopener" class="arrow-link" style="margin-top:10px">Open in Google Maps <x-icon name="arrow" :size="13" /></a>
            </div>

            <form method="POST" action="{{ route('contact.store') }}" class="query-card flow">
                @csrf
                <h2 class="h-sm">Send us a message</h2>
                @if(session('status'))
                    <div class="alert alert--ok">{{ session('status') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert" style="border-color:var(--bad)">Please check the form and try again.</div>
                @endif
                <div class="hp" aria-hidden="true"><label>Company website<input type="text" name="company_website" tabindex="-1"></label></div>
                <div class="field"><label for="c-name">Name *</label><input id="c-name" type="text" name="name" required value="{{ old('name') }}"></div>
                <div class="field-grid">
                    <div class="field"><label for="c-email">Email *</label><input id="c-email" type="email" name="email" required value="{{ old('email') }}"></div>
                    <div class="field"><label for="c-phone">Phone</label><input id="c-phone" type="tel" name="phone" value="{{ old('phone') }}"></div>
                </div>
                <div class="field"><label for="c-subject">Vehicle &amp; service needed</label><input id="c-subject" type="text" name="subject" placeholder="e.g. 2021 Ford F-150, bumper repair" value="{{ old('subject') }}"></div>
                <div class="field"><label for="c-msg">Tell us what happened *</label><textarea id="c-msg" name="message" required placeholder="Describe the damage, and whether you are filing an insurance claim.">{{ old('message') }}</textarea></div>
                <button type="submit" class="btn btn--block magnetic">Send message</button>
                <p class="hero-quick__note" style="color:var(--text-dim)">For the fastest response, book an estimate directly or call {{ $biz['phone'] }}.</p>
            </form>
        </div>
    </div>
</section>
@endsection
