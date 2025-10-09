<?php

namespace App\Http\Controllers;

use App\Models\member as Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->paginate(10);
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