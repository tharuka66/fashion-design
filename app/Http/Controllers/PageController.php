<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Setting;

class PageController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::where('is_featured', true)->take(4)->get();
        $bestSellingProducts = Product::where('is_best_selling', true)->take(4)->get();
        $settings = Setting::pluck('value', 'key')->all();
        
        return view('home', compact('featuredProducts', 'bestSellingProducts', 'settings'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }
}
