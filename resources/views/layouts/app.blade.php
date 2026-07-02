<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $settings['site_name'] ?? 'ket2' }} | Premium Fashion</title>
        <meta name="description" content="Discover the art of fashion at ket2. Unique, uncommon, and deeply rooted in tradition.">
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        
        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    </head>
    <body>
        <nav>
            <a href="{{ route('home') }}" class="logo">{{ $settings['site_name'] ?? 'ket' }}<span>2</span></a>
            <ul class="nav-links">
                <li><a href="{{ route('products.index') }}">Collections</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
            <div class="nav-right">
                <a href="{{ route('products.index') }}" class="btn" style="padding: 0.8rem 2rem; font-size: 0.7rem; border-radius: 4px;">Shop Now</a>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>

        <footer style="padding: 6rem 10% 4rem; border-top: 1px solid var(--glass-border); background: var(--bg-secondary);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4rem; flex-wrap: wrap; gap: 4rem;">
                <div>
                    <div class="logo" style="margin-bottom: 1.5rem;">{{ $settings['site_name'] ?? 'ket' }}<span>2</span></div>
                    <p style="color: var(--text-muted); max-width: 300px;">{{ $settings['hero_description'] ?? 'Elevating traditional batik and modern fashion through handcrafted elegance.' }}</p>
                </div>
                <div style="display: flex; gap: 5rem; flex-wrap: wrap;">
                    <div>
                        <h4 style="margin-bottom: 1.5rem; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Navigation</h4>
                        <ul style="display: flex; flex-direction: column; gap: 0.8rem; font-size: 0.9rem; color: var(--text-muted);">
                            <li><a href="{{ route('products.index') }}">Collections</a></li>
                            <li><a href="{{ route('about') }}">About Our Legacy</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 1.5rem; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">Follow Us</h4>
                        <ul style="display: flex; flex-direction: column; gap: 0.8rem; font-size: 0.9rem; color: var(--text-muted);">
                            @if($settings['instagram_url'] ?? false) <li><a href="{{ $settings['instagram_url'] }}" target="_blank">Instagram</a>@endif
                            @if($settings['facebook_url'] ?? false) <li><a href="{{ $settings['facebook_url'] }}" target="_blank">Facebook</a>@endif
                            @if($settings['tiktok_url'] ?? false) <li><a href="{{ $settings['tiktok_url'] }}" target="_blank">TikTok</a>@endif
                        </ul>
                    </div>
                </div>
            </div>
            <div style="padding-top: 2rem; border-top: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;">
                <div style="color: var(--text-muted); font-size: 0.8rem;">
                    &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'ket2' }} FASHION HOUSE. ALL RIGHTS RESERVED.
                </div>
            </div>
        </footer>

        <script>
            window.addEventListener('scroll', () => {
                const nav = document.querySelector('nav');
                if (window.scrollY > 50) {
                    nav.style.padding = '1rem 10%';
                    nav.style.boxShadow = '0 10px 30px rgba(0,0,0,0.03)';
                } else {
                    nav.style.padding = '1.5rem 10%';
                    nav.style.boxShadow = 'none';
                }
            });
        </script>
        @stack('scripts')
    </body>
</html>
