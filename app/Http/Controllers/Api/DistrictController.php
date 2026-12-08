<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\City;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => District::with('city')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'city_id' => 'required|exists:cities,id',
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
        ]);

        $district = District::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'District berhasil ditambahkan',
            'data' => $district
        ], 201);
    }

    public function show(District $district)
    {
        return response()->json([
            'success' => true,
            'data' => $district->load('city')
        ]);
    }

    public function update(Request $request, District $district)
    {
        $validated = $request->validate([
            'city_id' => 'sometimes|required|exists:cities,id',
            'code' => 'sometimes|required|string|max:50',
            'name' => 'sometimes|required|string|max:255',
        ]);

        $district->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'District berhasil diubah',
            'data' => $district
        ]);
    }

    public function destroy(District $district)
    {
        $district->delete();

        return response()->json([
            'success' => true,
            'message' => 'District berhasil dihapus'
        ]);
    }

    public function byCity(City $city)
    {
        $districts = $city->districts()->get();

        return response()->json([
            'success' => true,
            'data' => $districts
        ]);
    }
}
