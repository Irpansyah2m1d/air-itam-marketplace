<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default User
        $user = User::factory()->create([
            'name' => 'Admin Desa',
            'email' => 'admin@airitam.desa.id',
        ]);

        // 2. Create Categories
        $cats = [
            ['name' => 'Wisata Alam', 'slug' => 'wisata-alam', 'type' => 'wisata', 'icon' => 'map-pin'],
            ['name' => 'Kuliner Desa', 'slug' => 'kuliner', 'type' => 'produk', 'icon' => 'heart'],
            ['name' => 'Jasa Tukang', 'slug' => 'jasa', 'type' => 'jasa', 'icon' => 'wrench'],
            ['name' => 'Info Desa', 'slug' => 'info', 'type' => 'info_desa', 'icon' => 'newspaper'],
            ['name' => 'UMKM Produk', 'slug' => 'umkm', 'type' => 'produk', 'icon' => 'shopping-bag'],
        ];

        foreach ($cats as $cat) {
            Category::create($cat);
        }

        // 3. Create Sample Listings
        $sampleListings = [
            [
                'title' => 'Madu Hutan Asli Sialang',
                'category_id' => Category::where('slug', 'umkm')->first()->id,
                'price' => 85000,
                'phone_whatsapp' => '628123456789',
                'description' => 'Madu asli dari pedalaman hutan Air Itam, dipanen tradisional.',
                'is_verified' => true,
            ],
            [
                'title' => 'Steak Ikan Gabus Panggang',
                'category_id' => Category::where('slug', 'kuliner')->first()->id,
                'price' => 45000,
                'phone_whatsapp' => '628123456789',
                'description' => 'Olahan ikan gabus segar khas sungai Air Itam.',
                'is_verified' => true,
            ],
            [
                'title' => 'Hutan Pinus Merindu',
                'category_id' => Category::where('slug', 'wisata-alam')->first()->id,
                'price' => 15000,
                'phone_whatsapp' => '628123456789',
                'description' => 'Wisata alam sejuk dengan pemandangan pinus yang eksotis.',
                'is_verified' => true,
            ],
            [
                'title' => 'Jasa Pijat Urut Tradisional',
                'category_id' => Category::where('slug', 'jasa')->first()->id,
                'price' => 100000,
                'phone_whatsapp' => '628123456789',
                'description' => 'Pijat urut kebugaran untuk pria dan wanita.',
                'is_verified' => false,
            ],
        ];

        foreach ($sampleListings as $listing) {
            $listing['user_id'] = $user->id;
            $listing['slug'] = Str::slug($listing['title']);
            Listing::create($listing);
        }
    }
}
