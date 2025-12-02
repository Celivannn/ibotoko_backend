<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index() { return Position::all(); }
    public function store(Request $request)
    {
        $request->validate(['name'=>'required|string','level'=>'required|in:barangay,city,national']);
        return Position::create($request->only('name','level'));
    }
    public function show(Position $position) { return $position; }
    public function update(Request $request, Position $position)
    {
        $position->update($request->only('name','level'));
        return $position;
    }
    public function destroy(Position $position) { $position->delete(); return response()->json(['message'=>'Position deleted']); }
}
