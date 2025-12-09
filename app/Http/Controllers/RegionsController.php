<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\member as Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegionsController extends Controller
{
    /**
     * Display a listing of regions and their leaders.
     */
    public function index()
    {
        // Get all leaders with their regions and member counts
        $leaders = User::where('role', 'leader')
            ->withCount('members')
            ->orderBy('region')
            ->get();

        // Group leaders by region
        $regions = $leaders->groupBy('region');

        // Get unassigned leaders (those without a region)
        $unassignedLeaders = $leaders->where('region', null);

        // Get all users with 'leader' role for assignment
        $availableLeaders = User::where('role', 'leader')->get();

        return view('regions.index', compact('regions', 'unassignedLeaders', 'availableLeaders'));
    }

    /**
     * Assign or update a leader's region.
     */
    public function assignLeader(Request $request)
    {
        $request->validate([
            'leader_id' => 'required|exists:users,id',
            'region' => 'required|string|max:255',
        ]);

        $leader = User::findOrFail($request->leader_id);
        
        // Check if user is actually a leader
        if ($leader->role !== 'leader') {
            return redirect()->back()->with('error', 'Selected user is not a leader.');
        }

        $leader->update(['region' => $request->region]);

        return redirect()->route('regions.index')
            ->with('success', 'Leader assigned to region successfully.');
    }

    /**
     * Remove a leader's region assignment.
     */
    public function removeLeader($leaderId)
    {
        $leader = User::findOrFail($leaderId);
        $leader->update(['region' => null]);

        return redirect()->route('regions.index')
            ->with('success', 'Leader removed from region.');
    }
}
