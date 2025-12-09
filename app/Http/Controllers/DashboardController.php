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

        // Additional data for top-leader
        if ($role === 'top-leader') {
            // Active members count
            $viewVars['activeMembers'] = Member::where('status', 'active')->count();
            
            // Member growth (new members this month)
            $viewVars['newMembersThisMonth'] = Member::whereMonth('created_at', date('m'))
                ->whereYear('created_at', date('Y'))
                ->count();
            
            // Previous month for comparison
            $viewVars['newMembersPreviousMonth'] = Member::whereMonth('created_at', date('m') - 1)
                ->whereYear('created_at', date('Y'))
                ->count();
            
            // Total transactions count
            $viewVars['totalTransactions'] = Transaction::count();
            
            // Average contribution
            $viewVars['averageContribution'] = Transaction::avg('amount') ?? 0;
            
            // Payment method breakdown
            $viewVars['paymentMethods'] = Transaction::selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
                ->groupBy('payment_method')
                ->get();
            
            // Top 5 contributors
            $viewVars['topContributors'] = Transaction::with('member')
                ->selectRaw('member_id, SUM(amount) as total_contributed, COUNT(*) as contribution_count')
                ->groupBy('member_id')
                ->orderByDesc('total_contributed')
                ->take(5)
                ->get();
            
            // Recent 10 transactions for top leader
            $viewVars['recentTransactions'] = Transaction::with('member')->latest()->take(10)->get();
            
            // Monthly member growth
            $viewVars['monthlyMemberGrowth'] = Member::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                ->whereYear('created_at', date('Y'))
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('count', 'month')
                ->toArray();
            
            // Ensure all months are present
            $monthlyGrowthFull = [];
            foreach ($allMonths as $month) {
                $monthlyGrowthFull[$month] = $viewVars['monthlyMemberGrowth'][$month] ?? 0;
            }
            $viewVars['monthlyMemberGrowth'] = $monthlyGrowthFull;
            
            // Contribution statistics by month (last 6 months)
            $viewVars['last6MonthsStats'] = Transaction::selectRaw('MONTH(created_at) as month, COUNT(*) as transaction_count, SUM(amount) as total_amount')
                ->where('created_at', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();
            
            // Pending loans count and data
            $viewVars['pendingLoansCount'] = Loan::where('status', 'pending')->count();
            $viewVars['pendingLoans'] = Loan::where('status', 'pending')
                ->with('user')
                ->oldest()
                ->take(5)
                ->get();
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
