<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'categories' => Category::count(),
            'sub_categories' => SubCategory::count(),
            'products' => Product::count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }
}
