<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contribution;

class ContributionsController extends Controller
{
    public function index()
    {
        $contributions = Contribution::latest()->paginate(20);
        return view('contributions.index', compact('contributions'));
    }
}
