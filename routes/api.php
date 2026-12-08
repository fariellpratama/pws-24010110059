<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProvinceController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;

Route::apiResource('provinces', ProvinceController::class);

Route::apiResource('cities', CityController::class);

Route::apiResource('districts', DistrictController::class);

// Mengambil kota berdasarkan provinsi
Route::get(
    '/provinces/{province}/cities',
    [CityController::class, 'byProvince']
);

// Mengambil kecamatan berdasarkan kota
Route::get(
    '/cities/{city}/districts',
    [DistrictController::class, 'byCity']
);
