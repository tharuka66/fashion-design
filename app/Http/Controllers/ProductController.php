<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Product;
use App\Models\Setting;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::with('subCategories')->get();
        $subCategories = SubCategory::all();
        
        $query = Product::query();

        if ($request->has('category')) {
            $query->whereHas('subCategory', function($q) use ($request) {
                $q->where('name', $request->category);
            });
        }

        if ($request->has('main_category')) {
            $query->whereHas('subCategory.category', function($q) use ($request) {
                $q->where('name', $request->main_category);
            });
        }

        $products = $query->latest()->get();

        return view('products.index', compact('products', 'categories', 'subCategories'));
    }

    public function show($id)
    {
        $product = Product::with('subCategory')->findOrFail($id);
        $whatsappNumber = Setting::where('key', 'whatsapp_number')->first()->value ?? '+94771234567';

        return view('products.show', compact('product', 'whatsappNumber'));
    }
}
