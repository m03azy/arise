<?php

namespace App\Http\Controllers;

use App\Models\member as Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        // For leaders, only show their own region's members
        if (auth()->user()->role === 'leader') {
            $query->where('leader_id', auth()->id());
        }

        // Search by member name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $members = $query->latest()->paginate(15);
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // 'member_number' => 'required|unique:members',
            'name' => 'required|max:255',
            'phone' => 'required|unique:members|max:15',
            'email' => 'nullable|email',
            'join_date' => 'required|date',
        ]);

        // Auto-assign leader for leaders creating members
        if (auth()->user()->role === 'leader') {
            $validated['leader_id'] = auth()->id();
        } elseif ($request->filled('leader_id')) {
            // Top-leaders can manually assign leaders
            $validated['leader_id'] = $request->leader_id;
        }

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member registered successfully!');
    }

    public function show($id)
    {
        $member = Member::findOrFail($id); // Retrieve the member by ID or throw a 404 error
        return view('members.show', compact('member')); // Pass the member to the view
    }

    public function edit($id)
    {
        $member = Member::findOrFail($id); // Retrieve the member by ID or throw a 404 error
        return view('members.edit', compact('member')); // Pass the member to the view
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'phone' => 'required|max:15',
            'email' => 'nullable|email',
            'join_date' => 'required|date',
        ]);

        $member = Member::findOrFail($id); // Retrieve the member by ID or throw a 404 error
        $member->update($validated); // Update the member with validated data

        return redirect()->route('members.index')
            ->with('success', 'Member updated successfully!');
    }
    public function destroy($id)
{
    $member = Member::findOrFail($id); // Retrieve the member by ID or throw a 404 error
    $member->delete(); // Delete the member

    return redirect()->route('members.index')
        ->with('success', 'Member deleted successfully!');
}

    // Add show(), edit(), update(), destroy() methods as needed
}