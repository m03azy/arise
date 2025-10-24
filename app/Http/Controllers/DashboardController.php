<?php

namespace App\Http\Controllers;

use App\Models\member;
use App\Models\Transaction;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Retrieve recent members (e.g., last 5 members)
        $recentMembers = Member::latest()->take(5)->get();

        // Retrieve recent transactions (e.g., last 5 transactions)
        $recentTransactions = Transaction::latest()->take(5)->get();

        // Retrieve total members count
        $totalMembers = Member::count();

        // Retrieve total contributions sum
        $totalContributions = Transaction::sum('amount');

        // Retrieve monthly contributions for current year
        $monthlyContributions = Transaction::selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Ensure all months are present with 0 if no data
        $allMonths = range(1, 12);
        $monthlyContributionsFull = [];
        foreach ($allMonths as $month) {
            $monthlyContributionsFull[$month] = $monthlyContributions[$month] ?? 0;
        }

        // Pass the variables to the view
        $role = Auth::user()->role ?? 'user';

        $viewVars = compact(
            'recentMembers',
            'recentTransactions',
            'totalMembers',
            'totalContributions',
            'monthlyContributionsFull'
        );

        if ($role === 'user') {
            $viewVars['recentLoans'] = Loan::where('user_id', auth()->id())->latest()->take(5)->get();
        }

        // Return different dashboard views based on role
        $roleViews = [
            'user' => 'dashboard.user',
            'leader' => 'dashboard.leader',
            'top-leader' => 'dashboard.top-leader',
        ];

        $view = $roleViews[$role] ?? 'dashboard';

        return view($view, $viewVars);
    }
}
