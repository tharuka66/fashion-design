@extends('layouts.app')

@section('title', 'Collections')

@section('content')
<section style="padding-top: 10rem;">
    <div class="section-title">
        <span>Handcrafted Masterpieces</span>
        <h2>The Collection</h2>
    </div>

    <div class="shop-container" style="display: flex; gap: 4rem;">
        <!-- Filters -->
        <aside class="filters" style="flex: 0 0 250px;">
            <div style="margin-bottom: 3rem;">
                <h3 style="font-size: 1.2rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 0.5rem; color: var(--primary);">Explore</h3>
                
                <ul class="filter-list">
                    <li><a href="{{ route('products.index') }}" class="{{ !request('category') && !request('main_category') ? 'active-filter' : '' }}">All Masterpieces</a></li>
                </ul>

                @foreach($categories as $category)
                    <div style="margin-top: 2rem;">
                        <h4 style="font-size: 0.8rem; text-transform: uppercase; color: #888; margin-bottom: 1rem; letter-spacing: 1px;">{{ $category->name }}</h4>
                        <ul class="filter-list">
                            @foreach($category->subCategories as $sub)
                                <li><a href="{{ route('products.index', ['category' => $sub->name]) }}" class="{{ request('category') == $sub->name ? 'active-filter' : '' }}">{{ $sub->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            
            <div style="padding: 2rem; background: var(--bg-card); border: 1px solid var(--glass-border); border-radius: 4px;">
                <h4 style="margin-bottom: 1rem; color: var(--primary);">Bespoke Orders</h4>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem;">We offer custom designs tailored to your unique vision.</p>
                <a href="{{ route('contact') }}" class="btn" style="width: 100%; text-align: center; font-size: 0.7rem;">Contact Studio</a>
            </div>
        </aside>

        <!-- Product Grid -->
        <div class="product-grid-wrap" style="flex: 1;">
            @if(count($products) > 0)
                <div class="grid-container" style="grid-template-columns: repeat(2, 1fr); gap: 2rem;">
                    @foreach($products as $product)
                        <div class="card" onclick="window.location='{{ route('products.show', $product->id) }}'">
                            <div class="card-img" style="height: 450px;">
                                <img src="{{ asset('images/' . ($product->image ?? 'brand/hero.png')) }}" alt="{{ $product->name }}">
                            </div>
                            <span style="font-size: 0.7rem; color: var(--primary); text-transform: uppercase; letter-spacing: 1px;">{{ $product->subCategory->name }}</span>
                            <h3 style="margin-top: 0.5rem;">{{ $product->name }}</h3>
                            <p class="price" style="margin-top: 0.5rem;">${{ number_format($product->price, 2) }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="text-align: center; padding: 5rem 0; background: var(--bg-card); border: 1px solid var(--glass-border);">
                    <h3 style="color: var(--text-muted);">No items found.</h3>
                    <p style="font-size: 0.9rem; color: #666; margin-top: 1rem;">Try selecting a different category or view all collections.</p>
                </div>
            @endif
        </div>
    </div>
</section>

<style>
    .filter-list li { margin-bottom: 0.6rem; }
    .filter-list a {
        font-size: 0.9rem;
        color: var(--text-muted);
        transition: var(--transition);
        display: block;
    }
    .filter-list a:hover, .filter-list a.active-filter {
        color: var(--primary);
        transform: translateX(5px);
    }
    .filter-list a.active-filter::before {
        content: '• ';
        color: var(--primary);
    }
</style>
@endsection
