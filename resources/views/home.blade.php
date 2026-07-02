@extends('layouts.app')

@section('title', $settings['hero_title_1'] ?? 'Elegance')

@section('content')
<!-- Hero Section -->
<section class="hero" style="background: #000;">
    <div class="hero-content">
        <span>{{ $settings['hero_subtitle'] ?? 'The Art of Hand-Dyed Silk' }}</span>
        <h1 style="color: #fff;">
            {{ $settings['hero_title_1'] ?? 'Elegance' }} <br> 
            <span style="color: var(--primary);">{{ $settings['hero_title_2'] ?? 'Redefined' }}</span>
        </h1>
        <p>{{ $settings['hero_description'] ?? 'Explore our exclusive collection of handcrafted batik dresses. Each piece is a unique masterpiece.' }}</p>
        <a href="{{ route('products.index') }}" class="btn" style="background: var(--primary); color: #fff; border: none;">Shop New Arrivals</a>
    </div>
    <div class="hero-image">
        <img src="{{ asset('images/' . ($settings['hero_image'] ?? 'brand/hero.png')) }}" alt="ket2 Hero">
    </div>
</section>

<!-- Featured Section -->
<section id="featured-collections">
    <div class="section-title">
        <span>Curated for You</span>
        <h2>Featured Collections</h2>
    </div>
    <div class="grid-container">
        @foreach($featuredProducts as $product)
            <div class="card" onclick="window.location='{{ route('products.show', $product->id) }}'" style="border: 1px solid rgba(230, 57, 70, 0.1);">
                <div class="card-img" style="height: 450px;">
                    <img src="{{ asset('images/' . ($product->image ?? 'brand/hero.png')) }}" alt="{{ $product->name }}">
                </div>
                <span style="font-size: 0.7rem; color: var(--primary); text-transform: uppercase; letter-spacing: 2px;">{{ $product->subCategory->name }}</span>
                <h3>{{ $product->name }}</h3>
                <p class="price" style="color: var(--primary); font-size: 1.2rem;">${{ number_format($product->price, 2) }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- Heritage Section with Red/Black Accent -->
<section id="heritage" class="feature-section" style="background: linear-gradient(to right, #000 0%, #0a0a0b 100%);">
    <div class="feature-img" style="border: 1px solid var(--primary);">
        <img src="{{ asset('images/brand/texture.png') }}" alt="Craftsmanship" style="opacity: 0.8;">
    </div>
    <div class="feature-content">
        <title>ket2 | Elegance Redefined</title>
        <div class="section-title" style="text-align: left;">
            <span style="color: var(--primary);">Limited Edition</span>
            <h2>Pure Artistry in <br> <span style="color: var(--primary);">Batik Silk</span></h2>
        </div>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Every stroke of wax, every dip in the dye is a testament to our dedication to traditional luxury. We don't just make clothes; we create wearable art that defines your unique identity.</p>
        <a href="{{ route('about') }}" class="btn">View Our Legacy</a>
    </div>
</section>

<!-- Best Selling Section -->
<section id="best-selling" style="background: #000;">
    <div class="section-title">
        <span>Trending Now</span>
        <h2 style="color: #fff;">Best <span style="color: var(--primary);">Sellers</span></h2>
    </div>
    <div class="grid-container">
        @foreach($bestSellingProducts as $product)
            <div class="card" onclick="window.location='{{ route('products.show', $product->id) }}'" style="background: rgba(255,255,255,0.02);">
                <div class="card-img" style="height: 450px;">
                    <img src="{{ asset('images/' . ($product->image ?? 'brand/hero.png')) }}" alt="{{ $product->name }}">
                </div>
                <h3 style="color: #fff;">{{ $product->name }}</h3>
                <p class="price" style="color: var(--primary);">${{ number_format($product->price, 2) }}</p>
                <div style="margin-top: 1rem; font-size: 0.7rem; color: #666; text-transform: uppercase;">Top Choice</div>
            </div>
        @endforeach
    </div>
</section>

<!-- Call to Action -->
<section style="text-align: center; padding: 10rem 10%; background: var(--bg-dark); border-top: 1px solid var(--glass-border);">
    <h2 style="font-size: 3.5rem; margin-bottom: 2rem;">Ready to stand out?</h2>
    <p style="margin-bottom: 3rem; color: var(--text-muted); max-width: 600px; margin-left: auto; margin-right: auto;">Join the thousands who have embraced the uncommon. Discover your perfect batik masterpiece today.</p>
    <a href="{{ route('products.index') }}" class="btn" style="padding: 1.5rem 4rem; background: var(--primary); border: none;">Explore Full Boutique</a>
</section>

@endsection
