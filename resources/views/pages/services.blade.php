@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cratewell handles primary packaging, secondary case packing, cold-chain distribution, cross-dock, retail-ready kits, and wholesale fulfillment for Central Indiana food brands and retailers.</p>
        <div class="grid-3">
            @foreach([
                ['primary-packaging','Primary Packaging','https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80'],
                ['case-packing','Case Packing','https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?auto=format&fit=crop&w=1600&q=80'],
                ['cold-chain-distribution','Cold-Chain Distribution','https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=1600&q=80'],
                ['cross-dock','Cross-Dock','https://images.unsplash.com/photo-1605745343702-59b3f5ba7d00?auto=format&fit=crop&w=1600&q=80'],
                ['retail-ready-kits','Retail-Ready Kits','https://images.unsplash.com/photo-1578574577317-ba3b5a4f4d8c?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-fulfillment','Wholesale Fulfillment','https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
