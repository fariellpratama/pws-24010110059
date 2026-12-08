<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        Province::updateOrCreate(['code' => 'NTB'], ['name' => 'Nusa Tenggara Barat']);
        Province::updateOrCreate(['code' => 'NTT'], ['name' => 'Nusa Tenggara Timur']);
        Province::updateOrCreate(['code' => 'STG'], ['name' => 'Sulawesi Tengah']);
        Province::updateOrCreate(['code' => 'KALSEL'], ['name' => 'Kalimantan Selatan']);
    }
}
