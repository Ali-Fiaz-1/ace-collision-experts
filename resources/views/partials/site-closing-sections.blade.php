{{--
    Shared closing block: Stats → Testimonials → FAQ → Map/Contact form.
    Included at the end of the home page and every inner page (services hub
    + 7 service details, service-areas hub + 10 areas, about-us) so the same
    trust-building content and a way to contact/book sits at the bottom of
    every page. Not included on contact-us, blogs, or faqs - those pages
    already are the map/form, listing, or FAQ content respectively.

    Self-contained: fetches its own config rather than relying on the
    including view's variable names, so it's safe to @include anywhere.
--}}
@php
    $__biz = config('ace.business');
    $__totalReviews = collect($__biz['ratings'])->sum('count');
    // Live Google reviews, supplied by the view composer in AppServiceProvider
    // (App\Services\GoogleReviewsService). Falls back to the verified reviews
    // in config/ace.php when the Places API is not configured or unreachable,
    // so this never renders empty.
    $__closingReviews = $googleReviews ?? config('ace.fallback_reviews', []);
    $__googleRating = $googleSummary['rating'] ?? null;
    $__googleCount = $googleSummary['count'] ?? null;
    $__closingFaqs = array_slice(config('ace.faqs'), 0, 5);
    // When a provider widget is configured it replaces the built-in slider.
    $__reviewsWidget = trim((string) config('ace.reviews_widget', ''));
@endphp

{{-- STATS ─────────────────────────────────────────────────────── --}}
{{-- $closingStatsBg lets a page override the panel color (home uses white
     since it already has a gray section right above this one). --}}
<section class="section section--tight {{ $closingStatsBg ?? 'section--panel-2' }}">
    <div class="shell">
        <div class="grid grid--4">
            <div class="step" style="text-align:center">
                <h3 style="font-size:2.2rem;color:var(--orange)"><span data-count="{{ $__biz['years'] }}">{{ $__biz['years'] }}</span></h3>
                <p>Years in business</p>
            </div>
            <div class="step" style="text-align:center">
                <h3 style="font-size:2.2rem;color:var(--orange)"><span data-count="{{ $__totalReviews }}">{{ $__totalReviews }}</span>+</h3>
                <p>Customer reviews</p>
            </div>
            <div class="step" style="text-align:center">
                <h3 style="font-size:2.2rem;color:var(--orange)">7</h3>
                <p>Days open per week</p>
            </div>
            <div class="step" style="text-align:center">
                <h3 style="font-size:2.2rem;color:var(--orange)">24/7</h3>
                <p>Emergency service &amp; towing</p>
            </div>
        </div>
    </div>
</section>

{{-- TESTIMONIALS ─────────────────────────────────────────────── --}}
<section class="section section--deep">
    <div class="shell">
        <div class="sec-head">
            <span class="eyebrow">Customer experience</span>
            <h2 class="h-1" data-split>What our customers say</h2>
        </div>
        @if($__reviewsWidget !== '')
            {{-- Provider widget: shows every Google review. Configured in
                 config/ace.php -> reviews_widget. --}}
            <div class="reviews-widget">{!! $__reviewsWidget !!}</div>
        @else
            <div class="tst-viewport">
                <div class="tst-track" data-marquee data-marquee-speed="0.5">
                    @foreach($__closingReviews as $t)
                        <figure class="tst-card">
                            <div class="stars">{{ str_repeat('★', $t[2]) }}</div>
                            <blockquote>"{{ $t[3] }}"</blockquote>
                            <figcaption class="who">
                                <span class="av">{{ initials($t[0]) }}</span>
                                <span><b>{{ $t[0] }}</b><span>{{ $t[1] }}</span></span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        @endif
        <div style="margin-top:28px;text-align:center">
            <a href="{{ $__biz['google_business'] }}" class="btn btn--ghost magnetic" target="_blank" rel="noopener">
                @if($__googleRating && $__googleCount)
                    Read all {{ $__googleCount }} reviews on Google ({{ $__googleRating }}&#9733;)
                @else
                    Read all reviews on Google
                @endif
            </a>
        </div>
    </div>
</section>

{{-- FAQ ───────────────────────────────────────────────────────── --}}
<section class="section">
    <div class="shell faq">
        <div>
            <span class="eyebrow eyebrow--plain">FAQ</span>
            <h2 class="h-1" data-split>Answers to common questions</h2>
            <a href="{{ route('faqs') }}" class="btn btn--ghost magnetic" style="margin-top:20px">All FAQs</a>
        </div>
        <div class="acc" data-acc>
            @foreach($__closingFaqs as $i => [$q, $a])
                <div class="acc__item {{ $i === 0 ? 'open' : '' }}">
                    <button type="button" class="acc__q">{{ $q }}</button>
                    <div class="acc__a"><p>{{ $a }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- MAP + CONTACT FORM ────────────────────────────────────────── --}}
<section class="section section--panel-2">
    <div class="shell">
        <div class="grid grid--2" style="gap:32px;align-items:stretch">
            <div>
                <div style="border-radius:var(--r-lg);overflow:hidden;border:1px solid var(--line);min-height:420px;height:100%">
                    <iframe
                        title="Map showing Ace Collision Experts at {{ $__biz['address'] }}"
                        src="{{ $__biz['map_embed_src'] }}"
                        width="100%" height="100%" style="border:0;display:block;min-height:420px" loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <a href="{{ $__biz['map_place_url'] }}" target="_blank" rel="noopener" class="arrow-link" style="margin-top:10px">Open in Google Maps <x-icon name="arrow" :size="13" /></a>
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
                <div class="field-grid">
                    <div class="field"><label for="cs-name">Full Name *</label><input id="cs-name" type="text" name="name" required value="{{ old('name') }}"></div>
                    <div class="field"><label for="cs-phone">Phone</label><input id="cs-phone" type="tel" name="phone" value="{{ old('phone') }}"></div>
                </div>
                <div class="field"><label for="cs-email">Email *</label><input id="cs-email" type="email" name="email" required value="{{ old('email') }}"></div>
                <div class="field"><label for="cs-msg">Message *</label><textarea id="cs-msg" name="message" required>{{ old('message') }}</textarea></div>
                <button type="submit" class="btn btn--block magnetic">Submit</button>
            </form>
        </div>
    </div>
</section>
