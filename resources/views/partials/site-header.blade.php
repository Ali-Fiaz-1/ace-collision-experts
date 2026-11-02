@php $biz = config('ace.business'); $services = config('ace.services'); $areas = config('ace.areas'); @endphp
<header class="site-header">
    <div class="shell site-header__inner">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ $biz['name'] }} home">
            <img src="{{ public_asset($biz['logo']) }}" alt="{{ $biz['logo_alt'] }}" class="brand__logo">
        </a>

        <nav class="main-nav" id="primary-nav" aria-label="Primary">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
            <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About Us</a>

            <div class="nav-item has-dropdown">
                <a href="{{ route('services.index') }}" @if(request()->routeIs('services.*')) aria-current="page" @endif>
                    Services <x-icon name="chevron" :size="9" class="nav-item__caret" />
                </a>
                <div class="nav-drop">
                    @foreach($services as $slug => $service)
                        <a href="{{ route('services.show', $slug) }}">{{ $service['title'] }}</a>
                    @endforeach
                </div>
            </div>

            <div class="nav-item has-dropdown">
                <a href="{{ route('service-areas') }}" @if(request()->routeIs('service-areas') || request()->routeIs('area')) aria-current="page" @endif>
                    Service Areas <x-icon name="chevron" :size="9" class="nav-item__caret" />
                </a>
                <div class="nav-drop">
                    @foreach($areas as $areaSlug => $area)
                        <a href="{{ route('area', $areaSlug) }}">{{ $area['city'] }}, {{ $biz['state'] }}</a>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('blog.index') }}" @if(request()->routeIs('blog.*')) aria-current="page" @endif>Blog</a>
            <a href="{{ route('faqs') }}" @if(request()->routeIs('faqs')) aria-current="page" @endif>FAQ</a>
            <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
            <a href="{{ $biz['phone_href'] }}" class="nav-dealer-link">Call {{ $biz['phone'] }}</a>
        </nav>

        <div class="header-cta">
            <a href="{{ $biz['phone_href'] }}" class="btn btn--ghost btn--sm hdr-dealer-btn">{{ $biz['phone'] }}</a>
            <a href="{{ $biz['booking_url'] }}" class="btn" target="_blank" rel="noopener">{{ $biz['booking_label'] }}</a>
            <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="primary-nav"><span></span></button>
        </div>
    </div>
</header>
