<?php

namespace App\Http\Controllers;

use App\Models\member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = member::latest()->paginate(10);
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_number' => 'required|unique:members',
            'full_name' => 'required|max:255',
            'phone' => 'required|unique:members|max:15',
            'email' => 'nullable|email',
            'join_date' => 'required|date',
        ]);

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member registered successfully!');
    }

    // Add show(), edit(), update(), destroy() methods as needed
}