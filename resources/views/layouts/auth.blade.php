<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", "Staff portal") | {{ config('ace.business.name') }}</title>
    @vite(['resources/css/site.css'])
</head>
<body class="tab-site">
<div style="min-height:100vh;display:grid;grid-template-columns:1fr 1fr">
    <div style="background:var(--ink-2);border-right:1px solid var(--line);padding:clamp(28px,5vw,64px);display:flex;flex-direction:column;justify-content:space-between">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand__mark" aria-hidden="true"><x-icon name="shield" :size="20" /></span>
            <span>{{ config('ace.business.name') }}<small>Staff portal</small></span>
        </a>
        <div class="flow">
            <span class="eyebrow">Staff sign-in</span>
            <h1 class="h-md">Read messages submitted through the site's contact form.</h1>
            <p class="muted">Internal access for Ace Collision Experts staff. Contact the shop owner if you need an account.</p>
        </div>
        <p class="muted mono" style="font-size:.78rem">© {{ date('Y') }} {{ config('ace.business.name') }}</p>
    </div>

    <div style="padding:clamp(28px,5vw,64px);display:flex;align-items:center;justify-content:center">
        <div style="width:100%;max-width:440px">
            @yield('content')
        </div>
    </div>
</div>
@push('head') @endpush
</body>
</html>
