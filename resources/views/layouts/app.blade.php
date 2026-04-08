<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>VIVANT | @yield('title', 'Premium Batik Couture')</title>
        <meta name="description" content="Discover the art of batik through our exclusive collection of premium dresses. Unique, uncommon, and deeply rooted in tradition.">
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        
        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <style>
             /* Additional local styles if needed */
        </style>
    </head>
    <body style="background: #000;">
        <nav style="background: rgba(0, 0, 0, 0.9); border-bottom: 1px solid rgba(230, 57, 70, 0.2);">
            <a href="{{ route('home') }}" class="logo" style="color: var(--primary); font-weight: 700;">VIVANT</a>
            <ul class="nav-links">
                <li><a href="{{ route('products.index') }}">Collections</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
            <div class="nav-right">
                <a href="{{ route('products.index') }}" class="btn" style="padding: 0.6rem 1.5rem; font-size: 0.7rem;">Shop Now</a>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>

        <footer style="padding: 4rem 10%; border-top: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center; background: #0a0a0b;">
            <div class="logo">VIVANT</div>
            <div style="color: var(--text-muted); font-size: 0.8rem;">
                &copy; 2026 VIVANT COUTURE. ALL RIGHTS RESERVED.
            </div>
            <div class="nav-links" style="display: flex;">
                <a href="#" style="margin-left: 1rem;">Instagram</a>
                <a href="#" style="margin-left: 1rem;">Pinterest</a>
            </div>
        </footer>

        <script>
            // Simple reveal animation on scroll
            window.addEventListener('scroll', () => {
                const nav = document.querySelector('nav');
                if (window.scrollY > 50) {
                    nav.style.padding = '1rem 10%';
                    nav.style.background = 'rgba(10, 10, 11, 0.95)';
                } else {
                    nav.style.padding = '1.5rem 10%';
                    nav.style.background = 'rgba(10, 10, 11, 0.8)';
                }
            });
        </script>
        @stack('scripts')
    </body>
</html>
