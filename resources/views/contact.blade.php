@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<section style="padding-top: 10rem;">
    <div class="section-title">
        <span>Get in Touch</span>
        <h2>Contact {{ $settings['site_name'] ?? 'ket2' }}</h2>
    </div>

    <div style="display: flex; gap: 5rem; max-width: 1100px; margin: 0 auto; flex-wrap: wrap;">
        <!-- Contact Info -->
        <div style="flex: 1; min-width: 300px;">
            <div style="margin-bottom: 3rem;">
                <h4 style="color: var(--primary); margin-bottom: 1rem; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Visit Our Boutique</h4>
                <p style="color: var(--text-muted);">123 Artisan Lane, Colombo 07, Sri Lanka</p>
            </div>
            <div style="margin-bottom: 3rem;">
                <h4 style="color: var(--primary); margin-bottom: 1rem; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Direct Contact</h4>
                <p style="color: var(--text-muted);">Email: hello@ket2.com</p>
                <p style="color: var(--text-muted);">Phone: +94 11 234 5678</p>
            </div>
            
            <!-- Social Connectivity -->
            <div style="margin-top: 4rem;">
                <h4 style="color: var(--text-main); margin-bottom: 2rem; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 2px;">Connect with Us</h4>
                <div style="display: flex; gap: 1.5rem;">
                    @if($settings['whatsapp_number'] ?? false)
                        <a href="https://wa.me/{{ $settings['whatsapp_number'] }}" target="_blank" class="social-icon" title="WhatsApp">
                            <svg style="width: 24px;" fill="#25D366" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12c0 1.891.524 3.662 1.435 5.185l-1.42 5.174 5.293-1.389C8.755 21.657 10.323 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.487 0-2.887-.375-4.102-1.03l-.294-.158-3.051.8 1.405-2.859-.174-.294C5.233 15.352 5 13.722 5 12c0-3.86 3.14-7 7-7s7 3.14 7 7-3.14 7-7 7z"/></svg>
                        </a>
                    @endif
                    @if($settings['instagram_url'] ?? false)
                        <a href="{{ $settings['instagram_url'] }}" target="_blank" class="social-icon" title="Instagram">
                            <svg style="width: 24px;" fill="#E1306C" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    @endif
                    @if($settings['tiktok_url'] ?? false)
                        <a href="{{ $settings['tiktok_url'] }}" target="_blank" class="social-icon" title="TikTok">
                            <svg style="width: 24px;" fill="#000000" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.01 8.75-.02 1.9-.44 3.86-1.56 5.39-1.11 1.54-2.87 2.53-4.71 2.7-1.41.13-2.86-.02-4.18-.55-1.32-.53-2.5-1.45-3.34-2.6-1.11-1.54-1.53-3.52-1.41-5.42.12-1.9.44-3.86 1.55-5.38.16-.21.14-.54-.03-.73.13-.19.33-.35.56-.47.16-.1.35-.16.54-.18 1.11-1.54 2.87-2.53 4.71-2.7 1.41-.13 2.86.02 4.18.55 1.32.53 2.5 1.45 3.34 2.6 1.11 1.54 1.53 3.52 1.41 5.42-.12 1.9-.44 3.86-1.55 5.38-.16.21-.14.54.03.73-.13.19-.33.35-.56.47-.16.1-.35.16-.54.18 2.01-.13 3.99-1.07 5.25-2.65.63-.79.99-1.74 1.11-2.7.13-1.04.05-2.1-.21-3.11-.26-1.01-.71-1.96-1.35-2.78-2.15-2.76-6.19-3.27-8.98-1.2-2.79 2.07-3.3 6.13-1.2 8.92 1.05 1.39 2.54 2.37 4.2 2.77 1.66.4 3.41.27 4.99-.37 1.58-.64 2.92-1.77 3.79-3.23.44-.73.74-1.54.89-2.38.15-.84.18-1.7.09-2.55V0h-4c0 3.33-2.69 6-6 6v4c5.52 0 10-4.48 10-10z"/></svg>
                        </a>
                    @endif
                    @if($settings['facebook_url'] ?? false)
                        <a href="{{ $settings['facebook_url'] }}" target="_blank" class="social-icon" title="Facebook">
                            <svg style="width: 24px;" fill="#1877F2" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div style="flex: 2; min-width: 350px;" class="card">
            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 1.2rem; border-radius: 8px; margin-bottom: 2rem;">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background: #f8d7da; color: #721c24; padding: 1.2rem; border-radius: 8px; margin-bottom: 2rem; font-size: 0.9rem;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.8rem; margin-bottom: 0.5rem; color: #64748b; font-weight: 600;">Full Name</label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; font-size: 0.8rem; margin-bottom: 0.5rem; color: #64748b; font-weight: 600;">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="example@mail.com">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.8rem; margin-bottom: 0.5rem; color: #64748b; font-weight: 600;">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+94 77 ...">
                    </div>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.8rem; margin-bottom: 0.5rem; color: #64748b; font-weight: 600;">Subject</label>
                    <input type="text" name="subject" class="form-control" value="{{ old('subject') }}">
                </div>
                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-size: 0.8rem; margin-bottom: 0.5rem; color: #64748b; font-weight: 600;">Your Message</label>
                    <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="btn" style="width: 100%; border-radius: 8px;">Submit Inquiry</button>
            </form>
        </div>
    </div>
</section>

<style>
    .social-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        background: #f1f5f9;
        border-radius: 50%;
        transition: 0.3s;
    }
    .social-icon:hover {
        background: #e2e8f0;
        transform: translateY(-5px);
    }
</style>
@endsection
