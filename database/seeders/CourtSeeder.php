<?php

namespace Database\Seeders;

use App\Models\Court;
use Illuminate\Database\Seeder;

class CourtSeeder extends Seeder
{
    public function run(): void
    {
        $courts = [

            // Venue 1 - Garuda Futsal (2 lapangan)
            ['venue_id' => 1, 'name' => 'Lapangan A', 'sport_type' => 'futsal', 'price_per_hour' => 80000, 'price_night' => 100000, 'surface' => 'Rumput sintetis', 'is_indoor' => true],
            ['venue_id' => 1, 'name' => 'Lapangan B', 'sport_type' => 'futsal', 'price_per_hour' => 80000, 'price_night' => 100000, 'surface' => 'Rumput sintetis', 'is_indoor' => true],

            // Venue 2 - Utama Futsal (2 lapangan)
            ['venue_id' => 2, 'name' => 'Lapangan A', 'sport_type' => 'futsal', 'price_per_hour' => 75000, 'price_night' => 95000, 'surface' => 'Vinyl', 'is_indoor' => true],
            ['venue_id' => 2, 'name' => 'Lapangan B', 'sport_type' => 'futsal', 'price_per_hour' => 75000, 'price_night' => 95000, 'surface' => 'Vinyl', 'is_indoor' => true],

            // Venue 3 - Inyong Futsal (2 lapangan)
            ['venue_id' => 3, 'name' => 'Lapangan A', 'sport_type' => 'futsal', 'price_per_hour' => 70000, 'price_night' => 90000, 'surface' => 'Rumput sintetis', 'is_indoor' => false],
            ['venue_id' => 3, 'name' => 'Lapangan B', 'sport_type' => 'futsal', 'price_per_hour' => 70000, 'price_night' => 90000, 'surface' => 'Rumput sintetis', 'is_indoor' => false],

            // Venue 4 - Prima Futsal (2 lapangan)
            ['venue_id' => 4, 'name' => 'Lapangan A', 'sport_type' => 'futsal', 'price_per_hour' => 75000, 'price_night' => 95000, 'surface' => 'Vinyl', 'is_indoor' => true],
            ['venue_id' => 4, 'name' => 'Lapangan B', 'sport_type' => 'futsal', 'price_per_hour' => 65000, 'price_night' => 85000, 'surface' => 'Semen', 'is_indoor' => false],

            // Venue 5 - De Futsal (3 lapangan)
            ['venue_id' => 5, 'name' => 'Lapangan A', 'sport_type' => 'futsal', 'price_per_hour' => 80000, 'price_night' => 105000, 'surface' => 'Rumput sintetis', 'is_indoor' => true],
            ['venue_id' => 5, 'name' => 'Lapangan B', 'sport_type' => 'futsal', 'price_per_hour' => 80000, 'price_night' => 105000, 'surface' => 'Rumput sintetis', 'is_indoor' => true],
            ['venue_id' => 5, 'name' => 'Lapangan C', 'sport_type' => 'futsal', 'price_per_hour' => 70000, 'price_night' => 90000, 'surface' => 'Vinyl', 'is_indoor' => false],

            // Venue 6 - Victory Futsal (2 lapangan)
            ['venue_id' => 6, 'name' => 'Lapangan A', 'sport_type' => 'futsal', 'price_per_hour' => 75000, 'price_night' => 95000, 'surface' => 'Rumput sintetis', 'is_indoor' => true],
            ['venue_id' => 6, 'name' => 'Lapangan B', 'sport_type' => 'futsal', 'price_per_hour' => 65000, 'price_night' => 85000, 'surface' => 'Rumput sintetis', 'is_indoor' => false],

            // Venue 7 - Ngunut Futsal (1 lapangan)
            ['venue_id' => 7, 'name' => 'Lapangan A', 'sport_type' => 'futsal', 'price_per_hour' => 60000, 'price_night' => 80000, 'surface' => 'Semen', 'is_indoor' => false],

            // Venue 8 - JPS Badminton Hall (4 lapangan)
            ['venue_id' => 8, 'name' => 'Lapangan 1', 'sport_type' => 'badminton', 'price_per_hour' => 40000, 'price_night' => 55000, 'surface' => 'Kayu', 'is_indoor' => true],
            ['venue_id' => 8, 'name' => 'Lapangan 2', 'sport_type' => 'badminton', 'price_per_hour' => 40000, 'price_night' => 55000, 'surface' => 'Kayu', 'is_indoor' => true],
            ['venue_id' => 8, 'name' => 'Lapangan 3', 'sport_type' => 'badminton', 'price_per_hour' => 40000, 'price_night' => 55000, 'surface' => 'Kayu', 'is_indoor' => true],
            ['venue_id' => 8, 'name' => 'Lapangan 4', 'sport_type' => 'badminton', 'price_per_hour' => 35000, 'price_night' => 50000, 'surface' => 'Semen', 'is_indoor' => false],

            // Venue 9 - Gor Satria Mini Badminton (3 lapangan)
            ['venue_id' => 9, 'name' => 'Lapangan 1', 'sport_type' => 'badminton', 'price_per_hour' => 35000, 'price_night' => 50000, 'surface' => 'Kayu', 'is_indoor' => true],
            ['venue_id' => 9, 'name' => 'Lapangan 2', 'sport_type' => 'badminton', 'price_per_hour' => 35000, 'price_night' => 50000, 'surface' => 'Kayu', 'is_indoor' => true],
            ['venue_id' => 9, 'name' => 'Lapangan 3', 'sport_type' => 'badminton', 'price_per_hour' => 35000, 'price_night' => 50000, 'surface' => 'Kayu', 'is_indoor' => true],

            // Venue 10 - Tegalpingen Badminton Court (2 lapangan)
            ['venue_id' => 10, 'name' => 'Lapangan 1', 'sport_type' => 'badminton', 'price_per_hour' => 30000, 'price_night' => 45000, 'surface' => 'Semen', 'is_indoor' => false],
            ['venue_id' => 10, 'name' => 'Lapangan 2', 'sport_type' => 'badminton', 'price_per_hour' => 30000, 'price_night' => 45000, 'surface' => 'Semen', 'is_indoor' => false],

            // Venue 11 - Gor Serayu Badminton (4 lapangan)
            ['venue_id' => 11, 'name' => 'Lapangan 1', 'sport_type' => 'badminton', 'price_per_hour' => 40000, 'price_night' => 55000, 'surface' => 'Kayu', 'is_indoor' => true],
            ['venue_id' => 11, 'name' => 'Lapangan 2', 'sport_type' => 'badminton', 'price_per_hour' => 40000, 'price_night' => 55000, 'surface' => 'Kayu', 'is_indoor' => true],
            ['venue_id' => 11, 'name' => 'Lapangan 3', 'sport_type' => 'badminton', 'price_per_hour' => 40000, 'price_night' => 55000, 'surface' => 'Kayu', 'is_indoor' => true],
            ['venue_id' => 11, 'name' => 'Lapangan 4', 'sport_type' => 'badminton', 'price_per_hour' => 40000, 'price_night' => 55000, 'surface' => 'Kayu', 'is_indoor' => true],

            // Venue 12 - Badminton Hall Penambongan (3 lapangan)
            ['venue_id' => 12, 'name' => 'Lapangan 1', 'sport_type' => 'badminton', 'price_per_hour' => 35000, 'price_night' => 50000, 'surface' => 'Kayu', 'is_indoor' => true],
            ['venue_id' => 12, 'name' => 'Lapangan 2', 'sport_type' => 'badminton', 'price_per_hour' => 35000, 'price_night' => 50000, 'surface' => 'Kayu', 'is_indoor' => true],
            ['venue_id' => 12, 'name' => 'Lapangan 3', 'sport_type' => 'badminton', 'price_per_hour' => 30000, 'price_night' => 45000, 'surface' => 'Semen', 'is_indoor' => false],
        ];

        foreach ($courts as $court) {
            Court::create($court);
        }
    }
}