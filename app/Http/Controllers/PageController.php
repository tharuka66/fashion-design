<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Setting;
use App\Models\ContactMessage;

class PageController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::where('is_featured', true)->take(4)->get();
        $bestSellingProducts = Product::where('is_best_selling', true)->take(4)->get();
        $settings = Setting::pluck('value', 'key')->all();
        $whatsappNumber = $settings['whatsapp_number'] ?? '';
        
        return view('home', compact('featuredProducts', 'bestSellingProducts', 'settings', 'whatsappNumber'));
    }

    public function about()
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('about', compact('settings'));
    }

    public function contact()
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('contact', compact('settings'));
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|required_without:phone',
            'phone' => 'nullable|string|required_without:email',
            'message' => 'required|string',
        ], [
            'email.required_without' => 'Please provide either an email or a phone number so we can reach you.',
            'phone.required_without' => 'Please provide either an email or a phone number so we can reach you.',
        ]);

        ContactMessage::create($request->all());

        return redirect()->back()->with('success', 'Your message has been sent successfully. We will get back to you soon!');
    }
}
