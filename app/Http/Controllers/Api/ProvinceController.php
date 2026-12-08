<?php

namespace App\Http\Controllers\Api;

use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Models\Province;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Province::with('cities')->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:provinces,code',
            'name' => 'required|string|max:255',
        ]);

        $province = Province::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Province berhasil ditambahkan',
            'data' => $province
        ], 201);
    }

    public function show(Province $province)
    {
        return response()->json([
            'success' => true,
            'data' => $province->load('cities')
        ]);
    }

   public function update(Request $request, Province $province)
{
    $validated = $request->validate([
        'code' => [
            'sometimes',
            'required',
            'string',
            'max:50',
            Rule::unique('provinces', 'code')->ignore($province->id),
        ],
        'name' => 'sometimes|required|string|max:255',
    ]);

    $province->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Province berhasil diubah',
        'data' => $province
    ]);
}

    public function destroy(Province $province)
    {
        $province->delete();

        return response()->json([
            'success' => true,
            'message' => 'Province berhasil dihapus'
        ]);
    }
}
