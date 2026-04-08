@extends('layouts.app')

@section('title', $product->name)

@section('content')
<section style="padding-top: 10rem;">
    <div class="product-detail-flex" style="display: flex; gap: 5rem; align-items: flex-start;">
        <!-- Product Images -->
        <div class="product-visuals" style="flex: 1.2;">
            <div class="main-visual" style="height: 700px; background: #111; border: 1px solid var(--glass-border); overflow: hidden; border-radius: 4px;">
                <img src="{{ asset('images/' . ($product->image ?? 'brand/hero.png')) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div class="thumb-strip" style="display: flex; gap: 1rem; margin-top: 1rem;">
                <div style="flex: 1; height: 150px; background: #111; border: 1px solid var(--glass-border);"><img src="{{ asset('images/brand/texture.png') }}" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6;"></div>
                <div style="flex: 1; height: 150px; background: #111; border: 1px solid var(--glass-border);"><img src="{{ asset('images/brand/lifestyle.png') }}" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6;"></div>
                <div style="flex: 1; height: 150px; background: #111; border: 1px solid var(--glass-border);"><img src="{{ asset('images/brand/hero.png') }}" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.6;"></div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="product-info" style="flex: 1;">
            <div class="breadcrumb" style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 2rem;">
                <a href="{{ route('home') }}">Home</a> / <a href="{{ route('products.index') }}">Collections</a> / {{ $product->subCategory->name }}
            </div>
            
            <span style="color: var(--primary); text-transform: uppercase; letter-spacing: 2px; font-size: 0.9rem;">{{ $product->subCategory->name }}</span>
            <h1 style="font-size: 3.5rem; margin-top: 0.5rem; margin-bottom: 1.5rem;">{{ $product->name }}</h1>
            <p class="price" style="font-size: 2rem; margin-bottom: 2.5rem;">${{ number_format($product->price, 2) }}</p>
            
            <div style="border-top: 1px solid var(--glass-border); border-bottom: 1px solid var(--glass-border); padding: 2rem 0; margin-bottom: 3rem;">
                <h4 style="margin-bottom: 1rem; color: var(--primary);">Artisan Description</h4>
                <p style="color: var(--text-muted); line-height: 1.8;">{{ $product->description }}</p>
                @if($product->description == '')
                    <p style="color: var(--text-muted); line-height: 1.8;">This piece is a unique creation from our master artisans. Crafted with precision using traditional wax-resist techniques, it represents the pinnacle of batik couture.</p>
                @endif
            </div>

            <div class="action-buttons" style="display: flex; flex-direction: column; gap: 1rem;">
                <!-- WhatsApp Inquiry Button -->
                @php
                    $message = urlencode("Hello VIVANT, I'm interested in the " . $product->name . " from the " . $product->subCategory->name . " collection. Could you please provide more details regarding availability and sizing?");
                    $whatsapp_url = "https://wa.me/{$whatsappNumber}?text={$message}";
                @endphp
                
                <a href="{{ $whatsapp_url }}" target="_blank" class="btn" style="background: #25D366; border-color: #25D366; color: white; display: flex; align-items: center; justify-content: center; gap: 1rem; font-weight: 600;">
                    <svg style="width: 20px;" fill="white" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12c0 1.891.524 3.662 1.435 5.185l-1.42 5.174 5.293-1.389C8.755 21.657 10.323 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.487 0-2.887-.375-4.102-1.03l-.294-.158-3.051.8 1.405-2.859-.174-.294C5.233 15.352 5 13.722 5 12c0-3.86 3.14-7 7-7s7 3.14 7 7-3.14 7-7 7zm3.179-4.832c-.174-.087-1.028-.507-1.187-.565-.159-.058-.275-.087-.391.087-.116.174-.449.565-.55.681-.101.116-.203.131-.377.044-.174-.088-.734-.271-1.397-.863-.515-.46-1.196-1.115-1.196-1.115s-.088-.203-.044-.319c.044-.116.088-.174.131-.261.044-.087.058-.145.101-.232.044-.087.029-.159-.014-.247-.044-.087-.391-.943-.536-1.291-.141-.34-.284-.294-.391-.299l-.333-.006c-.116 0-.304.044-.464.217-.159.174-.609.595-.609 1.45s.623 1.682.709 1.801c.087.116 1.226 1.872 2.969 2.625.415.179.739.286.992.366.417.132.796.114 1.096.069.334-.05 1.028-.42 1.173-.826.145-.406.145-.754.101-.826-.043-.073-.159-.116-.333-.203z"/></svg>
                    Inquire via WhatsApp
                </a>
                
                <a href="#" class="btn" style="text-align: center;">Add to Wishlist</a>
            </div>

            <div style="margin-top: 3rem; display: flex; gap: 2rem;">
                <div style="flex: 1;">
                    <h5 style="color: var(--primary); margin-bottom: 0.5rem; text-transform: uppercase; font-size: 0.7rem;">Express Shipping</h5>
                    <p style="font-size: 0.8rem; color: var(--text-muted);">Secure international delivery in custom protective packaging.</p>
                </div>
                <div style="flex: 1;">
                    <h5 style="color: var(--primary); margin-bottom: 0.5rem; text-transform: uppercase; font-size: 0.7rem;">Authenticity</h5>
                    <p style="font-size: 0.8rem; color: var(--text-muted);">Each purchase includes a certificate of artistic authenticity.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
