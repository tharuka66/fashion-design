@extends('layouts.app')

@section('title', 'About Our Craft')

@section('content')
<section style="padding-top: 10rem;">
    <div class="section-title">
        <span>Since 1985</span>
        <h2>The VIVANT Story</h2>
    </div>
    
    <div class="about-flex" style="display: flex; gap: 5rem; align-items: center; margin-bottom: 8rem;">
        <div style="flex: 1;">
            <p style="font-size: 1.2rem; line-height: 1.8; margin-bottom: 2rem;">VIVANT was born from a passion for preserving the ancient art of batik while pushing the boundaries of modern fashion. What started as a small artisan workshop has grown into a premium couture label recognized for its uncompromising quality and unique artistic vision.</p>
            <p style="color: var(--text-muted); line-height: 1.8;">Every garment we create is a canvas. Our artists use hot wax and natural dyes to create patterns that tell stories of heritage, nature, and emotion. We believe that in a world of fast fashion, there is a profound luxury in the slow, deliberate process of hand-crafting.</p>
        </div>
        <div style="flex: 1; height: 500px; border: 1px solid var(--glass-border); border-radius: 4px; overflow: hidden;">
            <img src="{{ asset('images/brand/texture.png') }}" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    </div>

    <div class="values-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 3rem;">
        <div class="card">
            <h3 style="color: var(--primary); margin-bottom: 1rem;">Artisanship</h3>
            <p style="font-size: 0.9rem; color: var(--text-muted);">We work with third-generation batik masters who have dedicated their lives to perfecting the wax-resist technique. Each piece is signed by the artist.</p>
        </div>
        <div class="card">
            <h3 style="color: var(--primary); margin-bottom: 1rem;">Sustainability</h3>
            <p style="font-size: 0.9rem; color: var(--text-muted);">We use non-toxic, eco-friendly dyes and organic cotton and silk. Our production process minimizes waste and respects the environment.</p>
        </div>
        <div class="card">
            <h3 style="color: var(--primary); margin-bottom: 1rem;">Exclusivity</h3>
            <p style="font-size: 0.9rem; color: var(--text-muted);">Because no two hand-painted patterns can ever be identical, owning a VIVANT piece means owning a unique work of art that belongs only to you.</p>
        </div>
    </div>
</section>
@endsection
