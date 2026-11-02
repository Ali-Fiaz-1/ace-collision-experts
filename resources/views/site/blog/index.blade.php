@extends('layouts.site')

@section('meta_title', 'Auto Body & Collision Repair Blog | Ace Collision Experts, Fort Myers FL')
@section('meta_description', 'Advice on collision repair, insurance claims, paint and bodywork care from the team at Ace Collision Experts in Fort Myers, FL.')

@section('content')
@php $biz = config('ace.business'); @endphp

<x-page-banner
    image="images/collision-damage-repair-fort-myers.jpg"
    image-alt="Ace Collision Experts blog, Fort Myers FL"
    :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Blog']]"
    subtitle="Practical guidance on accidents, insurance claims, and keeping a vehicle's bodywork and paint healthy in the Southwest Florida climate."
>Collision Repair Advice From the Shop Floor</x-page-banner>

<section class="section" style="text-align:center">
    <div class="shell">
        <h2 class="h-1">Coming soon</h2>
    </div>
</section>
@endsection
