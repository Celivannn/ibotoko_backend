<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Election;
use Illuminate\Http\Request;

class ElectionController extends Controller
{
    public function index() { return Election::all(); }
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string',
            'level'=>'required|in:barangay,city,national',
            'start_date'=>'required|date',
            'end_date'=>'required|date',
        ]);
        return Election::create($request->only('name','level','start_date','end_date'));
    }
    public function show(Election $election) { return $election; }
    public function update(Request $request, Election $election)
    {
        $election->update($request->only('name','level','start_date','end_date'));
        return $election;
    }
    public function destroy(Election $election) { $election->delete(); return response()->json(['message'=>'Election deleted']); }
}
