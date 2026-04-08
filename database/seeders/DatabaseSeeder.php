<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Product;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Settings
        Setting::create(['key' => 'whatsapp_number', 'value' => '+94771234567']);
        Setting::create(['key' => 'site_name', 'value' => 'VIVANT']);

        // Main Categories
        $batik = Category::create(['name' => 'Batik Collection']);
        $cotton = Category::create(['name' => 'Cotton Collection']);
        $silk = Category::create(['name' => 'Silk Collection']);

        // Sub Categories
        $subCategories = [
            ['category_id' => $batik->id, 'name' => 'Batik Couple Kits'],
            ['category_id' => $batik->id, 'name' => 'Batik Sarongs'],
            ['category_id' => $batik->id, 'name' => 'Batik Shirt'],
            ['category_id' => $batik->id, 'name' => 'Batik Tops'],
            ['category_id' => $batik->id, 'name' => 'Batik Lungi'],
            ['category_id' => $batik->id, 'name' => 'Batik Skirts'],
            ['category_id' => $cotton->id, 'name' => 'Cotton Frocks'],
            ['category_id' => $cotton->id, 'name' => 'Cotton Sarees'],
            ['category_id' => $silk->id, 'name' => 'Silk Saree'],
        ];

        foreach ($subCategories as $sub) {
            SubCategory::create($sub);
        }

        // Add 1 sample product per subcategory
        $subs = SubCategory::all();
        foreach ($subs as $sub) {
            Product::create([
                'sub_category_id' => $sub->id,
                'name' => 'Premium ' . $sub->name,
                'description' => 'A high-end ' . strtolower($sub->name) . ' handcrafted with traditional batik techniques and modern style.',
                'price' => rand(2500, 15000) / 100,
                'image' => 'brand/hero.png', // Default image for now
                'is_featured' => true
            ]);
        }
    }
}
