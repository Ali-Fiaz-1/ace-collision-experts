<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield("title", "Dashboard") | {{ config('ace.business.name') }}</title>
    @vite(['resources/css/site.css'])
    @stack('head')
</head>
<body class="tab-dash">
<div class="dash">
    <aside class="dash-side">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand__mark" style="width:32px;height:32px;border-radius:9px"><x-icon name="shield" :size="16" /></span>
            <span>Admin</span>
        </a>

        <a href="{{ route('admin.contact.index') }}" @class(['is-active' => request()->routeIs('admin.contact.*')])><x-icon name="mail" :size="17" /> Messages</a>

        <div class="dash-side__foot">
            <a href="{{ route('home') }}"><x-icon name="arrow" :size="17" style="transform:rotate(180deg)" /> Back to site</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="all:unset;display:flex;align-items:center;gap:10px;padding:.65em .85em;border-radius:10px;color:var(--text-dim);font-size:.92rem;cursor:pointer;width:100%">
                    <x-icon name="x" :size="17" /> Sign out
                </button>
            </form>
        </div>
    </aside>

    <main class="dash-main">
        <div class="dash-topbar">
            <div style="display:flex;align-items:center;gap:12px">
                <button class="btn btn--ghost btn--sm dash-side__toggle" onclick="document.body.classList.toggle('dash-open')" aria-label="Menu"><x-icon name="menu" :size="16" /></button>
                <h1>@yield('title', 'Dashboard')</h1>
            </div>
            @hasSection('topbar_actions')
                <div class="dash-actions">@yield('topbar_actions')</div>
            @endif
        </div>

        @if(session('status'))
            <div class="dash-flash">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="dash-flash" style="background:color-mix(in srgb, var(--bad) 12%, var(--ink-2));border-color:color-mix(in srgb, var(--bad) 45%, transparent)">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
