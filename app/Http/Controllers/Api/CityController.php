<?php

namespace App\Http\Controllers\Api;
use App\Models\Province;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    public function byProvince(Province $province)
{
    $cities = $province->cities()->get();

    return response()->json([
        'success' => true,
        'data' => $cities
    ]);
}
    // GET: Menampilkan semua kota/kabupaten
    public function index()
    {
        $cities = City::all();

        return response()->json([
            'success' => true,
            'data' => $cities
        ], 200);
    }

    // POST: Menambahkan kota/kabupaten
    public function store(Request $request)
    {
        $validated = $request->validate([
            'province_id' => 'required|exists:provinces,id',
            'code' => 'required|unique:cities,code',
            'name' => 'required|string|max:255'
        ]);

        $city = City::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'City berhasil ditambahkan',
            'data' => $city
        ], 201);
    }

    // GET: Menampilkan satu kota/kabupaten
    public function show($id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json([
                'message' => 'Data not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $city
        ], 200);
    }

    // PUT: Mengubah kota/kabupaten
    public function update(Request $request, $id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json([
                'message' => 'Data not found'
            ], 404);
        }

        $validated = $request->validate([
            'province_id' => 'required|exists:provinces,id',
            'code' => [
                'required',
                Rule::unique('cities', 'code')->ignore($city->id)
            ],
            'name' => 'required|string|max:255'
        ]);

        $city->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'City berhasil diubah',
            'data' => $city
        ], 200);
    }

    // DELETE: Menghapus kota/kabupaten
    public function destroy($id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json([
                'message' => 'Data not found'
            ], 404);
        }

        $city->delete();

        return response()->json([
            'success' => true,
            'message' => 'City berhasil dihapus'
        ], 200);
    }
}
