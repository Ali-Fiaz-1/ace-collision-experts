@extends('layouts.site')

@section('meta_title', $post['title'].' | Ace Collision Experts')
@section('meta_description', $post['excerpt'])

@section('content')
@php $biz = config('ace.business'); @endphp

<x-page-banner
    :image="$post['image']"
    :image-alt="$post['image_alt']"
    :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Blog', 'url' => route('blog.index')], ['label' => $post['title']]]"
>{{ $post['title'] }}</x-page-banner>

<section class="section">
    <div class="shell">
        <div style="max-width:72ch">
            @if($post['placeholder'] ?? false)
                <div class="alert" style="border-color:var(--orange);margin-bottom:20px">
                    [PLACEHOLDER] This is a sample post so the blog layout can be reviewed. Replace the copy before launch.
                </div>
            @endif

            <p class="mute-2" style="font-size:.86rem;margin-bottom:20px">
                {{ \Illuminate\Support\Carbon::parse($post['date'])->format('M j, Y') }} &middot;
                {{ $post['author'] }} &middot; {{ $post['read_time'] }}
            </p>

            <div class="flow">
                @foreach($post['body'] as $para)
                    <p class="muted">{{ $para }}</p>
                @endforeach
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:32px">
                <a href="{{ $biz['booking_url'] }}" class="btn btn--lg magnetic" target="_blank" rel="noopener">{{ $biz['booking_label'] }}</a>
                <a href="{{ $biz['phone_href'] }}" class="btn btn--ghost btn--lg magnetic">Call {{ $biz['phone'] }}</a>
            </div>
        </div>

        @php $others = collect($posts)->except($slug); @endphp
        @if($others->isNotEmpty())
            <div class="sec-head" style="margin-top:72px">
                <span class="eyebrow">More reading</span>
                <h2 class="h-1" data-split>Other articles</h2>
            </div>
            <div class="cards" style="margin-top:28px">
                @foreach($others as $otherSlug => $other)
                    <a href="{{ route('blog.show', $otherSlug) }}" class="card reveal">
                        <h3>{{ $other['title'] }}</h3>
                        <p>{{ $other['excerpt'] }}</p>
                        <span class="card__more">Read article <x-icon name="arrow" :size="13" /></span>
                    </a>
                @endforeach
            </div>
        @else
            <div style="margin-top:56px">
                <a href="{{ route('blog.index') }}" class="btn btn--ghost magnetic">Back to blog</a>
            </div>
        @endif
    </div>
</section>
@endsection
