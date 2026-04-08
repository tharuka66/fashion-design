<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>VIVANT | Premium Batik Couture</title>
        <meta name="description" content="Discover the art of batik through our exclusive collection of premium dresses. Unique, uncommon, and deeply rooted in tradition.">
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        
        <!-- Styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <style>
            /* Quick fix for base styles if asset not loading correctly in dev */
            @import url('/resources/css/app.css');
        </style>
    </head>
    <body>
        <nav>
            <div class="logo">VIVANT</div>
            <ul class="nav-links">
                <li><a href="#collections">Collections</a></li>
                <li><a href="#heritage">Heritage</a></li>
                <li><a href="#boutique">Boutique</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="nav-right">
                <a href="#" class="btn" style="padding: 0.6rem 1.5rem; font-size: 0.7rem;">Enquire</a>
            </div>
        </nav>

        <section class="hero">
            <div class="hero-content">
                <span>The Art of Hand-Dyed Silk</span>
                <h1>Elegance <br> Redefined by <br> Tradition</h1>
                <p>Explore our exclusive collection of handcrafted batik dresses. Each piece is a unique masterpiece, blending ancient wax-resist techniques with contemporary high-fashion silhouettes.</p>
                <a href="#collections" class="btn">View Collection</a>
            </div>
            <div class="hero-image">
                <img src="{{ asset('images/brand/hero.png') }}" alt="Premium Batik Dress">
            </div>
        </section>

        <section id="heritage" class="feature-section">
            <div class="feature-img">
                <img src="{{ asset('images/brand/texture.png') }}" alt="Batik Texture Detail">
            </div>
            <div class="feature-content">
                <div class="section-title" style="text-align: left;">
                    <span>Our Heritage</span>
                    <h2>A Canvas of <br> Thousand Dots</h2>
                </div>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">Batik is more than just a pattern; it is a story told in wax and dye. Our artisans spend weeks hand-drawing intricate motifs, ensuring that no two dresses are ever identical. This is the beauty of the uncommon.</p>
                <a href="#" class="btn">Learn the Process</a>
            </div>
        </section>

        <section id="collections">
            <div class="section-title">
                <span>Summer 2026</span>
                <h2>The Uncommon Collection</h2>
            </div>
            <div class="grid-container">
                <div class="card">
                    <div class="card-img">
                        <img src="{{ asset('images/brand/lifestyle.png') }}" alt="Batik Midi Dress">
                    </div>
                    <span>Limited Edition</span>
                    <h3>The Azure Flora</h3>
                    <p class="price">$420.00</p>
                </div>
                <div class="card">
                    <div class="card-img">
                        <img src="{{ asset('images/brand/hero.png') }}" alt="Batik Evening Gown">
                    </div>
                    <span>Couture</span>
                    <h3>Midnight Gold Gown</h3>
                    <p class="price">$890.00</p>
                </div>
                <div class="card">
                    <div class="card-img">
                        <img src="{{ asset('images/brand/texture.png') }}" alt="Batik Scarf">
                    </div>
                    <span>Accessories</span>
                    <h3>Imperial Silk Scarf</h3>
                    <p class="price">$150.00</p>
                </div>
            </div>
        </section>

        <section id="boutique" style="text-align: center; background: #0e0e10;">
            <div class="section-title">
                <span>Experience VIVANT</span>
                <h2>Visit Our Studio</h2>
            </div>
            <p style="max-width: 700px; margin: 0 auto 3rem; color: var(--text-muted);">Step into a world of color and craftsmanship. Our boutique offers personalized tailoring and private viewings of our latest high-fashion batik creations.</p>
            <a href="#" class="btn">Book a Fitting</a>
        </section>

        <footer style="padding: 4rem 10%; border-top: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center;">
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
    </body>
</html>
