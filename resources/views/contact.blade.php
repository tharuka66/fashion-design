@extends('layouts.app')

@section('title', 'Get in Touch')

@section('content')
<section style="padding-top: 10rem;">
    <div class="section-title">
        <span>Connect With Us</span>
        <h2>Consult Our Designers</h2>
    </div>

    <div class="contact-flex" style="display: flex; gap: 5rem;">
        <!-- Contact Information -->
        <div style="flex: 1;">
            <div style="margin-bottom: 3rem;">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Main Studio</h3>
                <p style="color: var(--text-muted);">123 Artisan Gallery Road,<br>Colombo 07, Sri Lanka</p>
            </div>
            
            <div style="margin-bottom: 3rem;">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Enquiries</h3>
                <p style="color: var(--text-muted);">Email: studio@vivantcouture.com<br>Phone: +94 11 234 5678</p>
            </div>

            <div style="margin-bottom: 3rem;">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Boutique Hours</h3>
                <p style="color: var(--text-muted);">Monday - Saturday: 10 AM - 7 PM<br>Sunday: Private Appointments Only</p>
            </div>
            
            <div style="display: flex; gap: 1.5rem;">
                <a href="#" style="color: var(--primary); font-weight: 600;">INSTAGRAM</a>
                <a href="#" style="color: var(--primary); font-weight: 600;">FACEBOOK</a>
                <a href="#" style="color: var(--primary); font-weight: 600;">PINTEREST</a>
            </div>
        </div>

        <!-- Contact Form -->
        <div style="flex: 1.5; background: var(--bg-card); border: 1px solid var(--glass-border); padding: 4rem; border-radius: 4px;">
            <form action="#">
                <div style="display: flex; gap: 2rem; margin-bottom: 2rem;">
                    <div style="flex: 1;">
                        <label style="display: block; font-size: 0.7rem; text-transform: uppercase; color: var(--primary); margin-bottom: 0.5rem;">Full Name</label>
                        <input type="text" placeholder="John Doe" style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); color: white; padding: 0.5rem 0; outline: none; transition: var(--transition);">
                    </div>
                    <div style="flex: 1;">
                        <label style="display: block; font-size: 0.7rem; text-transform: uppercase; color: var(--primary); margin-bottom: 0.5rem;">Email Address</label>
                        <input type="email" placeholder="john@example.com" style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); color: white; padding: 0.5rem 0; outline: none; transition: var(--transition);">
                    </div>
                </div>
                
                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-size: 0.7rem; text-transform: uppercase; color: var(--primary); margin-bottom: 0.5rem;">Subject</label>
                    <select style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); color: white; padding: 0.5rem 0; outline: none;">
                        <option style="background: var(--bg-dark);">General Inquiry</option>
                        <option style="background: var(--bg-dark);">Custom Couture Order</option>
                        <option style="background: var(--bg-dark);">Bridal Consultation</option>
                        <option style="background: var(--bg-dark);">Wholesale Partnership</option>
                    </select>
                </div>

                <div style="margin-bottom: 3rem;">
                    <label style="display: block; font-size: 0.7rem; text-transform: uppercase; color: var(--primary); margin-bottom: 0.5rem;">Message</label>
                    <textarea placeholder="Tell us about your requirements..." rows="5" style="width: 100%; background: transparent; border: none; border-bottom: 1px solid var(--glass-border); color: white; padding: 0.5rem 0; outline: none; transition: var(--transition); resize: none;"></textarea>
                </div>

                <button type="submit" class="btn" style="width: 100%; cursor: pointer;">Send Message</button>
            </form>
        </div>
    </div>
</section>

<style>
    input:focus, textarea:focus {
        border-bottom-color: var(--primary) !important;
    }
</style>
@endsection
