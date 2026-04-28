<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        Banner::create([
            'title' => 'Promo Hemat 20%',
            'subtitle' => 'Booking lapangan setiap Senin-Kamis',
            'type' => 'promo',
            'image' => '/images/banners/promo.png',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Banner::create([
            'title' => 'Champion Cup 2026',
            'subtitle' => 'Turnamen Mini Soccer - Hadiah Jutaan Rupiah',
            'type' => 'event',
            'image' => '/images/banners/event.png',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Banner::create([
            'title' => 'Daftar Harga Lapangan',
            'subtitle' => 'Weekday & Weekend Rates',
            'type' => 'pricelist',
            'image' => '/images/banners/pricelist.png',
            'is_active' => true,
            'sort_order' => 3,
        ]);
    }
}
