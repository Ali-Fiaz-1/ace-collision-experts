@php $biz = config('ace.business'); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('meta_title', $biz['name'].' | Auto Body & Collision Repair in Fort Myers, FL')</title>
    <meta name="description" content="@yield('meta_description', 'Ace Collision Experts is a Fort Myers auto body shop with 13 years of collision repair experience. Paint, dent, aluminum, bumper, glass, A/C and diagnostics, backed by a lifetime guarantee.')">
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $biz['name'] }}">
    <meta property="og:title" content="@yield('meta_title', $biz['name'])">
    <meta property="og:description" content="@yield('meta_description', 'Auto body and collision repair in Fort Myers, FL.')">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:image" content="{{ public_asset($biz['logo']) }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @vite(['resources/css/site.css', 'resources/js/site.js'])
    @stack('head')
</head>
<body class="tab-site">
    @include('partials.site-header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.site-footer')

    @stack('scripts')
</body>
</html>
