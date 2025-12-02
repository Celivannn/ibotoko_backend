<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    /**
     * Display a list of candidates.
     * Supports optional filtering by city or barangay.
     */
    public function index(Request $request)
    {
        $query = Candidate::with([
            'resident',
            'position',
            'city',
            'barangay',
            'election'
        ]);

        // Filter by barangay
        if ($request->filled('barangay_id')) {
            $query->where('barangay_id', $request->barangay_id);
        }
        // Filter by city (only if barangay not provided)
        elseif ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        $candidates = $query->get();

        // Append 'name' accessor for each candidate
        $candidates->each(function ($candidate) {
            $candidate->name = $candidate->name;
        });

        return $candidates;
    }

    /**
     * Store a new candidate.
     */
    public function store(Request $request)
    {
        $request->validate([
            'resident_id' => 'required|uuid|exists:residents,id',
            'position_id' => 'required|uuid|exists:positions,id',
            'city_id'     => 'nullable|uuid|exists:cities,id',
            'barangay_id' => 'nullable|uuid|exists:barangays,id',
            'election_id' => 'nullable|uuid|exists:elections,id',
        ]);

        $candidate = Candidate::create($request->only(
            'resident_id', 'position_id', 'city_id', 'barangay_id', 'election_id'
        ));

        return $candidate->load([
            'resident',
            'position',
            'city',
            'barangay',
            'election'
        ])->append('name');
    }

    /**
     * Display a specific candidate.
     */
    public function show($id)
    {
        return Candidate::with([
            'resident',
            'position',
            'city',
            'barangay',
            'election'
        ])->findOrFail($id)->append('name');
    }

    /**
     * Update an existing candidate.
     */
    public function update(Request $request, $id)
    {
        $candidate = Candidate::findOrFail($id);

        $request->validate([
            'resident_id' => 'required|uuid|exists:residents,id',
            'position_id' => 'required|uuid|exists:positions,id',
            'city_id'     => 'nullable|uuid|exists:cities,id',
            'barangay_id' => 'nullable|uuid|exists:barangays,id',
            'election_id' => 'nullable|uuid|exists:elections,id',
        ]);

        $candidate->update($request->only(
            'resident_id', 'position_id', 'city_id', 'barangay_id', 'election_id'
        ));

        return $candidate->load([
            'resident',
            'position',
            'city',
            'barangay',
            'election'
        ])->append('name');
    }

    /**
     * Delete a candidate.
     */
    public function destroy($id)
    {
        $candidate = Candidate::findOrFail($id);
        $candidate->delete();

        return response()->json(['message' => 'Candidate deleted successfully']);
    }
}
