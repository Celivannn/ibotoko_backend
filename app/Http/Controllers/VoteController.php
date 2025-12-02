<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Candidate;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    /**
     * Cast votes for multiple candidates by the authenticated resident
     */
    public function castVote(Request $request)
    {
        $request->validate([
            'votes' => 'required|array|min:1',
            'votes.*.candidate_id' => 'required|uuid|exists:candidates,id',
        ]);

        $resident = auth()->user();
        $createdVotes = [];

        foreach ($request->votes as $voteData) {
            $candidate = Candidate::with(['position', 'barangay', 'city', 'election']) // Added election here
                ->findOrFail($voteData['candidate_id']);

            // Geographic restriction
            if ($candidate->position->level === 'barangay' &&
                $resident->barangay_id !== $candidate->barangay_id) {
                return response()->json(['error' => 'You cannot vote for a different barangay'], 403);
            }

            if ($candidate->position->level === 'city' &&
                $resident->city_id !== $candidate->city_id) {
                return response()->json(['error' => 'You cannot vote for a different city'], 403);
            }

            // Max votes per position
            $maxVotes = [
                'Barangay Captain' => 1,
                'Barangay Kagawad' => 5,
                'Mayor' => 1,
                'Vice Mayor' => 1,
                'City Councilor' => 5,
                'President' => 1,
                'Vice President' => 1,
                'Senator' => 5,
            ];

            $positionName = $candidate->position->name;

            $existingVotes = Vote::where('resident_id', $resident->id)
                ->where('position_id', $candidate->position_id)
                ->count();

            if (isset($maxVotes[$positionName]) && $existingVotes >= $maxVotes[$positionName]) {
                return response()->json([
                    'error' => "You already used your maximum votes for {$positionName}"
                ], 403);
            }

            $vote = Vote::create([
                'resident_id' => $resident->id,
                'candidate_id' => $candidate->id,
                'position_id' => $candidate->position_id,
                'election_id' => $candidate->election_id,
            ]);

            $createdVotes[] = $vote->load('candidate.position', 'candidate.election'); // Added election here
        }

        return response()->json([
            'message' => 'Votes submitted successfully',
            'data' => $createdVotes,
        ]);
    }

    /**
     * Get all votes of the authenticated resident
     */
    public function myVotes()
    {
        $resident = auth()->user();

        return Vote::with([
            'candidate.resident', 
            'candidate.position',
            'candidate.election', // Added election relationship
            'election' // Also load election directly from vote
        ])
            ->where('resident_id', $resident->id)
            ->get();
    }

    /**
     * =====================
     * NEW ADMIN TALLY APIs
     * =====================
     */

    // ⭐ National tally (no filtering)
    public function tallyNational()
    {
        return Vote::with(['candidate.position', 'candidate.election']) // Added election
            ->whereHas('candidate.position', fn($q) => $q->where('level', 'national'))
            ->selectRaw('candidate_id, COUNT(*) as votes')
            ->groupBy('candidate_id')
            ->get()
            ->map(fn($v) => [
                'name' => $v->candidate->name,
                'position' => $v->candidate->position->name,
                'votes' => $v->votes,
                'election' => [ // Include election data
                    'id' => $v->candidate->election->id,
                    'name' => $v->candidate->election->name,
                    'date' => $v->candidate->election->start_date,
                ]
            ]);
    }

    // 🏙 City tally (filter by city)
    public function tallyCity(Request $request)
    {
        $request->validate([
            'city_id' => 'required|uuid|exists:cities,id',
        ]);

        $cityId = $request->city_id;

        return Vote::with(['candidate.position', 'candidate.election']) // Added election
            ->whereHas('candidate', function ($q) use ($cityId) {
                $q->where('city_id', $cityId)
                  ->whereHas('position', fn($p) => $p->where('level', 'city'));
            })
            ->selectRaw('candidate_id, COUNT(*) as votes')
            ->groupBy('candidate_id')
            ->get()
            ->map(fn($v) => [
                'name' => $v->candidate->name,
                'position' => $v->candidate->position->name,
                'votes' => $v->votes,
                'election' => [ // Include election data
                    'id' => $v->candidate->election->id,
                    'name' => $v->candidate->election->name,
                    'date' => $v->candidate->election->start_date,
                ]
            ]);
    }

    // 🏘 Barangay tally (filter by barangay)
    public function tallyBarangay(Request $request)
    {
        $request->validate([
            'barangay_id' => 'required|uuid|exists:barangays,id',
        ]);

        $barangayId = $request->barangay_id;

        return Vote::with(['candidate.position', 'candidate.election']) // Added election
            ->whereHas('candidate', function ($q) use ($barangayId) {
                $q->where('barangay_id', $barangayId)
                  ->whereHas('position', fn($p) => $p->where('level', 'barangay'));
            })
            ->selectRaw('candidate_id, COUNT(*) as votes')
            ->groupBy('candidate_id')
            ->get()
            ->map(fn($v) => [
                'name' => $v->candidate->name,
                'position' => $v->candidate->position->name,
                'votes' => $v->votes,
                'election' => [ // Include election data
                    'id' => $v->candidate->election->id,
                    'name' => $v->candidate->election->name,
                    'date' => $v->candidate->election->start_date,
                ]
            ]);
    }
}