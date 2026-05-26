<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Venue;

class VenueSeeder extends Seeder
{
    public function run(): void
    {
        $venues = [

            // 1
            [
                'owner_id' => 1,
                'name' => 'Garuda Futsal',
                'address' => 'Jl. Purbalingga - Bobotsari No.139, Kembaran Kulon',
                'city' => 'Purbalingga',
                'district' => 'Kembaran Kulon',
                'open_time' => '09:00:00',
                'close_time' => '23:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/z5y7Q3zH8Tt5cZ8t8',
            ],

            // 2
            [
                'owner_id' => 2,
                'name' => 'Utama Futsal',
                'address' => 'Jl. Banjaransari, Kembaran Kulon',
                'city' => 'Purbalingga',
                'district' => 'Kembaran Kulon',
                'open_time' => '08:00:00',
                'close_time' => '22:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/vqY6NmJvqN66J4Xc9',
            ],

            // 3
            [
                'owner_id' => 3,
                'name' => 'Inyong Futsal',
                'address' => 'Jl. Purbalingga - Bobotsari, Kalimanah',
                'city' => 'Purbalingga',
                'district' => 'Kalimanah',
                'open_time' => '08:00:00',
                'close_time' => '22:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/z2mtWUhSZQYFnb7b7',
            ],

            // 4
            [
                'owner_id' => 4,
                'name' => 'Prima Futsal',
                'address' => 'Jatisaba, Purbalingga',
                'city' => 'Purbalingga',
                'district' => 'Purbalingga',
                'open_time' => '08:00:00',
                'close_time' => '22:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/dEhuRNz48AGDY8EP6',
            ],

            // 5
            [
                'owner_id' => 5,
                'name' => 'De Futsal',
                'address' => 'Kedungmenjangan, Purbalingga',
                'city' => 'Purbalingga',
                'district' => 'Purbalingga',
                'open_time' => '08:00:00',
                'close_time' => '23:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/3BPkQ4xPR9ztdkrV7',
            ],

            // 6
            [
                'owner_id' => 6,
                'name' => 'Victory Futsal',
                'address' => 'Bojanegara, Padamara',
                'city' => 'Purbalingga',
                'district' => 'Padamara',
                'open_time' => '08:00:00',
                'close_time' => '22:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/cdC6yDULSTy8y4vEA',
            ],

            // 7
            [
                'owner_id' => 7,
                'name' => 'Ngunut Futsal',
                'address' => 'Ngunut, Rembang',
                'city' => 'Purbalingga',
                'district' => 'Rembang',
                'open_time' => '07:00:00',
                'close_time' => '21:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/xs6JgBPVLyLgJE6cA',
            ],

            // 8
            [
                'owner_id' => 8,
                'name' => 'JPS Badminton Hall',
                'address' => 'Kalimanah Wetan, Purbalingga',
                'city' => 'Purbalingga',
                'district' => 'Kalimanah',
                'open_time' => '07:00:00',
                'close_time' => '22:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/x5FR8HwZkB2fPbq99',
            ],

            // 9
            [
                'owner_id' => 9,
                'name' => 'Gor Satria Mini Badminton',
                'address' => 'Bojanegara, Padamara',
                'city' => 'Purbalingga',
                'district' => 'Padamara',
                'open_time' => '07:00:00',
                'close_time' => '23:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/34wjJj7yYeVnBRtA8',
            ],

            // 10
            [
                'owner_id' => 10,
                'name' => 'Tegalpingen Badminton Court',
                'address' => 'Tegalpingen, Purbalingga',
                'city' => 'Purbalingga',
                'district' => 'Purbalingga',
                'open_time' => '07:00:00',
                'close_time' => '22:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/BxT3VeYtNjh9QhXn8',
            ],

            // 11
            [
                'owner_id' => 11,
                'name' => 'Gor Serayu Badminton',
                'address' => 'Bojongsari, Purbalingga',
                'city' => 'Purbalingga',
                'district' => 'Bojongsari',
                'open_time' => '08:00:00',
                'close_time' => '22:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/7hYhL8W5e2q1v9cN9',
            ],

            // 12
            [
                'owner_id' => 12,
                'name' => 'Badminton Hall Penambongan',
                'address' => 'Penambongan, Purbalingga',
                'city' => 'Purbalingga',
                'district' => 'Purbalingga',
                'open_time' => '08:00:00',
                'close_time' => '22:00:00',
                'mapsLink' => 'https://maps.app.goo.gl/7ZB6mQShJswtZcLj8',
            ],
        ];

        foreach ($venues as $v) {
            Venue::create($v);
        }
    }
}