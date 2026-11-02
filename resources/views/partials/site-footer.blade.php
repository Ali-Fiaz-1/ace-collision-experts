@php
    $biz = config('ace.business');
    $services = config('ace.services');
    $areas = config('ace.areas');

    // LocalBusiness / AutoRepair JSON-LD. Sitewide, rendered once in the footer.
    // geo comes from the confirmed Google Business Profile listing.
    // aggregateRating is intentionally omitted because self-serving review
    // markup on your own LocalBusiness page is against Google's structured
    // data guidelines - ratings/reviews should be pulled from GMB directly.
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'AutoRepair',
        '@id' => url('/').'#business',
        'name' => $biz['name'],
        'url' => url('/'),
        'logo' => public_asset($biz['logo']),
        'image' => public_asset($biz['logo']),
        'telephone' => '+1-239-219-5064',
        'email' => $biz['email'],
        'priceRange' => '$$',
        'hasMap' => $biz['map_place_url'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $biz['street'],
            'addressLocality' => $biz['city'],
            'addressRegion' => $biz['state'],
            'postalCode' => $biz['postal_code'],
            'addressCountry' => $biz['country'],
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => $biz['geo']['lat'],
            'longitude' => $biz['geo']['lng'],
        ],
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'opens' => '09:00',
            'closes' => '18:00',
        ]],
        'sameAs' => [$biz['facebook'], $biz['instagram'], $biz['google_business']],
        'areaServed' => collect($areas)->map(fn ($a) => [
            '@type' => 'City',
            'name' => $a['city'].', '.$biz['state'],
        ])->prepend(['@type' => 'City', 'name' => $biz['city'].', '.$biz['state']])->values()->all(),
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Collision repair and auto body services',
            'itemListElement' => collect($services)->map(fn ($s, $slug) => [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $s['title'],
                    'description' => $s['short'],
                    'url' => route('services.show', $slug),
                ],
            ])->values()->all(),
        ],
    ];
@endphp
<footer class="site-footer">
    <div class="shell">
        <div class="footer-top">
            <div>
                <a href="{{ route('home') }}" class="brand" style="margin-bottom:16px" aria-label="{{ $biz['name'] }} home">
                    <img src="{{ public_asset($biz['logo']) }}" alt="{{ $biz['logo_alt'] }}" class="brand__logo">
                </a>
                <p class="muted" style="max-width:38ch">
                    Complete collision repair and auto body services in {{ $biz['city'] }}, {{ $biz['state'] }}.
                    {{ $biz['years'] }} years restoring safety, appearance and value, backed by a written lifetime guarantee.
                </p>
                <div class="footer-social">
                    <a href="{{ $biz['instagram'] }}" target="_blank" rel="noopener" aria-label="Ace Collision Experts on Instagram"><x-icon name="spark" :size="15" /></a>
                    <a href="{{ $biz['facebook'] }}" target="_blank" rel="noopener" aria-label="Ace Collision Experts on Facebook"><x-icon name="chat" :size="15" /></a>
                    <a href="{{ $biz['google_business'] }}" target="_blank" rel="noopener" aria-label="Ace Collision Experts on Google"><x-icon name="star" :size="15" /></a>
                </div>
                <a href="{{ $biz['booking_url'] }}" class="btn btn--sm magnetic" target="_blank" rel="noopener" style="margin-top:18px">{{ $biz['booking_label'] }}</a>
            </div>

            <div>
                <h4>Services</h4>
                <ul>
                    @foreach($services as $slug => $service)
                        <li><a href="{{ route('services.show', $slug) }}">{{ $service['title'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4>Areas We Serve</h4>
                <ul>
                    @foreach($areas as $areaSlug => $area)
                        <li><a href="{{ route('area', $areaSlug) }}">{{ $area['city'] }}, {{ $biz['state'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4>Get In Touch</h4>
                <ul>
                    <li><a href="{{ $biz['phone_href'] }}">{{ $biz['phone'] }}</a></li>
                    <li><a href="mailto:{{ $biz['email'] }}">{{ $biz['email'] }}</a></li>
                    <li><a href="{{ $biz['google_business'] }}" target="_blank" rel="noopener">{{ $biz['street'] }}<br>{{ $biz['city'] }}, {{ $biz['state'] }} {{ $biz['postal_code'] }}</a></li>
                    <li>Open {{ $biz['hours'] }}</li>
                    <li><b style="color:var(--cream)">{{ $biz['hours_note'] }}</b></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>Copyright &copy; {{ date('Y') }} {{ $biz['name'] }}. Design &amp; Developed by <a href="https://systematicitsolutions.com/" target="_blank" rel="noopener">Systematic IT Solutions</a>.</span>
        </div>
    </div>
</footer>

<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
