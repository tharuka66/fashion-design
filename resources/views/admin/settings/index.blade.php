@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Site & Theme Settings</h1>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <h3 style="margin-bottom: 2rem; color: var(--primary); border-bottom: 1px solid #eee; padding-bottom: 0.5rem;">Hero Section (Home Page)</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label>Hero Title Line 1</label>
                <input type="text" name="hero_title_1" value="{{ $settings['hero_title_1'] ?? 'Elegance' }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Hero Title Line 2</label>
                <input type="text" name="hero_title_2" value="{{ $settings['hero_title_2'] ?? 'Redefined' }}" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label>Hero Subtitle (Small text above title)</label>
            <input type="text" name="hero_subtitle" value="{{ $settings['hero_subtitle'] ?? 'The Art of Hand-Dyed Silk' }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Hero Description</label>
            <textarea name="hero_description" rows="3" class="form-control">{{ $settings['hero_description'] ?? 'Explore our exclusive collection of handcrafted batik dresses. Each piece is a unique masterpiece.' }}</textarea>
        </div>

        <div class="form-group">
            <label>Hero Banner Image</label>
            <input type="file" name="hero_image" class="form-control">
            <small style="color: #888;">Current: {{ $settings['hero_image'] ?? 'Default' }}</small>
        </div>

        <h3 style="margin: 3rem 0 2rem; color: var(--primary); border-bottom: 1px solid #eee; padding-bottom: 0.5rem;">Contact & Social</h3>

        <div class="form-group">
            <label>WhatsApp Number (with country code)</label>
            <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Site Name</label>
            <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'VIVANT' }}" class="form-control">
        </div>

        <button type="submit" class="btn" style="margin-top: 2rem; width: 100%;">Save Global Settings</button>
    </form>
</div>

@if(session('success'))
    <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 4px; margin-top: 2rem;">
        {{ session('success') }}
    </div>
@endif
@endsection
