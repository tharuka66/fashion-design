@extends('layouts.admin')

@section('content')
<div class="header">
    <h1>Store Configuration</h1>
</div>

<div class="card" style="max-width: 900px;">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <h3 style="margin-bottom: 2rem; color: var(--primary); border-bottom: 2px solid #f1f5f9; padding-bottom: 0.8rem;">Hero Section (Landing Page)</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label>Main Title Line 1</label>
                <input type="text" name="hero_title_1" value="{{ $settings['hero_title_1'] ?? '' }}" class="form-control">
            </div>
            <div class="form-group">
                <label>Main Title Line 2</label>
                <input type="text" name="hero_title_2" value="{{ $settings['hero_title_2'] ?? '' }}" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label>Section Subtitle</label>
            <input type="text" name="hero_subtitle" value="{{ $settings['hero_subtitle'] ?? '' }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Short Description</label>
            <textarea name="hero_description" rows="3" class="form-control">{{ $settings['hero_description'] ?? '' }}</textarea>
        </div>

        <div class="form-group">
            <label>Hero Banner Image</label>
            <input type="file" name="hero_image" class="form-control">
        </div>

        <h3 style="margin: 4rem 0 2rem; color: var(--primary); border-bottom: 2px solid #f1f5f9; padding-bottom: 0.8rem;">Social Connectivity</h3>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label>WhatsApp Number (w/ country code)</label>
                <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="form-control" placeholder="+9477...">
            </div>
            <div class="form-group">
                <label>Instagram URL</label>
                <input type="text" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" class="form-control" placeholder="https://instagram.com/...">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div class="form-group">
                <label>TikTok URL</label>
                <input type="text" name="tiktok_url" value="{{ $settings['tiktok_url'] ?? '' }}" class="form-control" placeholder="https://tiktok.com/@...">
            </div>
            <div class="form-group">
                <label>Facebook Page URL</label>
                <input type="text" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" class="form-control" placeholder="https://facebook.com/...">
            </div>
        </div>

        <div class="form-group">
            <label>Project Title / Site Name</label>
            <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="form-control">
        </div>

        <button type="submit" class="btn" style="margin-top: 3rem; width: 100%; padding: 1.2rem;">Save All Changes</button>
    </form>
</div>

@if(session('success'))
    <div style="background: #dcfce7; color: #15803d; padding: 1.2rem; border-radius: 8px; margin-top: 2rem; font-weight: 500;">
        {{ session('success') }}
    </div>
@endif
@endsection
