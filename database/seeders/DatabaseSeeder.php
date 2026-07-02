<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // Settings
        $settings = [
            'whatsapp_number' => '+94771234567',
            'site_name' => 'ket2',
            'hero_title_1' => 'Modern',
            'hero_title_2' => 'Elegance',
            'hero_subtitle' => 'The ket2 Fashion House',
            'hero_description' => 'Discover our latest collection of premium dresses and handcrafted batik wear.',
            'instagram_url' => 'https://instagram.com/ket2',
            'facebook_url' => 'https://facebook.com/ket2',
            'tiktok_url' => 'https://tiktok.com/@ket2',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Categories & Products logic remains...
        $this->seedBoutique();
    }

    private function seedBoutique()
    {
        $batik = Category::updateOrCreate(['name' => 'Batik Collection'], ['slug' => 'batik-collection']);
        $cotton = Category::updateOrCreate(['name' => 'Cotton Collection'], ['slug' => 'cotton-collection']);
        $silk = Category::updateOrCreate(['name' => 'Silk Collection'], ['slug' => 'silk-collection']);

        $subCategories = [
            ['category_id' => $batik->id, 'name' => 'Batik Couple Kits'],
            ['category_id' => $batik->id, 'name' => 'Batik Sarongs'],
            ['category_id' => $cotton->id, 'name' => 'Cotton Frocks'],
            ['category_id' => $silk->id, 'name' => 'Silk Saree'],
        ];

        foreach ($subCategories as $sub) {
            SubCategory::updateOrCreate(['name' => $sub['name']], $sub);
        }
    }
}
