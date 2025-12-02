<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // -------------------
    // Resident Register
    // -------------------
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:residents,email',
            'password' => 'required|string|min:6',
            'barangay_id' => 'required|exists:barangays,id',
            'city_id' => 'required|exists:cities,id',
            'birthdate' => 'required|date',
        ]);

        $resident = Resident::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'barangay_id' => $request->barangay_id,
            'city_id' => $request->city_id,
            'birthdate' => $request->birthdate,
            'is_verified' => false,
        ]);

        $token = $resident->createToken('resident-token')->plainTextToken;

        return response()->json([
            'resident' => $resident,
            'token' => $token
        ]);
    }

    // -------------------
    // Resident Login
    // -------------------
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $resident = Resident::where('email', $request->email)->first();

        if (!$resident || !Hash::check($request->password, $resident->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $resident->createToken('resident-token')->plainTextToken;

        return response()->json([
            'resident' => $resident,
            'token' => $token
        ]);
    }

    // -------------------
    // Admin Login
    // -------------------
    public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $admin = AdminUser::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $admin->createToken('admin-token')->plainTextToken;

        return response()->json([
            'admin' => $admin,
            'token' => $token
        ]);
    }
}
