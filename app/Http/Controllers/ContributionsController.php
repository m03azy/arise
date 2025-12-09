<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contribution;

class ContributionsController extends Controller
{
    public function index(Request $request)
    {
        $query = Contribution::with('member');

        // Search by member name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('member', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $contributions = $query->latest()->paginate(15);
        
        return view('contributions.index', compact('contributions'));
    }
}
