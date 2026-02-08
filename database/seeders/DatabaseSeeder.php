<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Gallery;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Communities
        Community::create([
            'name' => 'Baan Mae Kampong',
            'lat' => 18.8654,
            'long' => 99.3512,
            'district' => 'Mae On',
            'province' => 'Chiang Mai'
        ]);

        Community::create([
            'name' => 'Amphawa Floating Market',
            'lat' => 13.4258,
            'long' => 99.9554,
            'district' => 'Amphawa',
            'province' => 'Samut Songkhram'
        ]);

        Community::create([
            'name' => 'Ban Rak Thai',
            'lat' => 19.5857,
            'long' => 97.9427,
            'district' => 'Mueang',
            'province' => 'Mae Hong Son'
        ]);

        // Seed Galleries
        Gallery::create([
            'name' => 'Northern Thailand Trip',
            'description' => 'A collection of photos from our trip to Chiang Mai and Mae Hong Son during winter.',
            'cover_image' => 'north_trip.jpg'
        ]);

        Gallery::create([
            'name' => 'Floating Market Adventure',
            'description' => 'Exploring the local food and culture at Amphawa floating market.',
            'cover_image' => 'amphawa.jpg'
        ]);

        Gallery::create([
            'name' => 'Sea Side Stories',
            'description' => 'Beautiful beaches and sunset views from Phuket.',
            'cover_image' => 'sea_side.jpg'
        ]);
    }
}
