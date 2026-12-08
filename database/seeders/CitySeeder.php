<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'KALSEL')->firstOrFail();

        $cities = [
            ['code' => '63.71', 'name' => 'Kota Banjarmasin'],
            ['code' => '63.72', 'name' => 'Kota Banjarbaru'],
            ['code' => '63.03', 'name' => 'Kabupaten Banjar'],
            ['code' => '63.04', 'name' => 'Kabupaten Barito Kuala'],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['code' => $city['code']],
                ['province_id' => $province->id, 'name' => $city['name']]
            );
        }
    }
}
