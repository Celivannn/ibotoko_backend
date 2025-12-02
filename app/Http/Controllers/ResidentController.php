<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $query = Resident::with(['barangay', 'city']);

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        if ($request->filled('barangay_id')) {
            $query->where('barangay_id', $request->barangay_id);
        }

        return $query->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:residents,email',
            'password' => 'required|string|min:6',
            'birthdate' => 'required|date',
            'barangay_id' => 'required|uuid|exists:barangays,id',
            'city_id' => 'required|uuid|exists:cities,id'
        ]);

        return Resident::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'birthdate' => $request->birthdate,
            'barangay_id' => $request->barangay_id,
            'city_id' => $request->city_id,
            'is_verified' => false
        ]);
    }

    public function show(Resident $resident)
    {
        return $resident->load(['barangay', 'city']);
    }

    public function update(Request $request, Resident $resident)
    {
        $request->validate([
            'name' => 'string',
            'email' => 'email',
            'barangay_id' => 'uuid|exists:barangays,id',
            'city_id' => 'uuid|exists:cities,id'
        ]);

        $resident->update($request->only('name', 'email', 'barangay_id', 'city_id'));

        return $resident;
    }

    public function destroy(Resident $resident)
    {
        $resident->delete();
        return response()->json(['message' => 'Resident deleted']);
    }

    public function me(Request $request)
    {
        // FIXED: user is already a resident
        return $request->user()->load(['barangay', 'city']);
    }
}
