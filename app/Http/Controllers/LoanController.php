<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $loans = Loan::where('user_id', $user->id)->latest()->get();
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        return view('loans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'purpose' => 'required|string|max:255',
        ]);

        Loan::create([
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'purpose' => $request->purpose,
            'status' => 'pending',
        ]);

        return redirect()->route('loans.index')->with('success', 'Loan request submitted successfully.');
    }

    public function confirm(Request $request, Loan $loan)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $loan->update([
            'status' => $request->status,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Loan request ' . $request->status . '.');
    }

    public function pending()
    {
        $loans = Loan::where('status', 'pending')->with('user')->get();
        return view('loans.pending', compact('loans'));
    }
}
