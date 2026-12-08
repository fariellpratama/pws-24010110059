<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            '63.71' => [
                ['code' => '63.71.01', 'name' => 'Banjarmasin Selatan'],
                ['code' => '63.71.02', 'name' => 'Banjarmasin Timur'],
            ],
            '63.72' => [
                ['code' => '63.72.01', 'name' => 'Landasan Ulin'],
                ['code' => '63.72.02', 'name' => 'Cempaka'],
            ],
            '63.03' => [
                ['code' => '63.03.05', 'name' => 'Martapura'],
                ['code' => '63.03.07', 'name' => 'Astambul'],
            ],
            '63.04' => [
                ['code' => '63.04.03', 'name' => 'Anjir Pasar'],
                ['code' => '63.04.05', 'name' => 'Alalak'],
            ],
        ];

        foreach ($districts as $cityCode => $items) {
            $city = City::where('code', $cityCode)->firstOrFail();
            foreach ($items as $item) {
                District::updateOrCreate(
                    ['code' => $item['code']],
                    ['city_id' => $city->id, 'name' => $item['name']]
                );
            }
        }
    }
}
