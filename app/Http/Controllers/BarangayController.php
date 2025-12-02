<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use Illuminate\Http\Request;

class BarangayController extends Controller
{
    public function index()
    {
        return Barangay::with('city')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'city_id' => 'required|uuid|exists:cities,id'
        ]);

        return Barangay::create($request->only('name', 'city_id'));
    }

    public function show(Barangay $barangay)
    {
        return $barangay->load('city');
    }

    public function update(Request $request, Barangay $barangay)
    {
        $request->validate([
            'name' => 'string',
            'city_id' => 'uuid|exists:cities,id'
        ]);

        $barangay->update($request->only('name', 'city_id'));

        return $barangay;
    }

    public function destroy(Barangay $barangay)
    {
        $barangay->delete();
        return response()->json(['message' => 'Barangay deleted']);
    }
}
