<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Transaction;
use App\Models\Loan;
use App\Models\member as Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TreasurerDashboardController extends Controller
{
    public function index()
    {
        // Financial Statistics
        $totalContributions = Contribution::sum('amount');
        $monthlyContributions = Contribution::whereMonth('contribution_date', now()->month)
            ->whereYear('contribution_date', now()->year)
            ->sum('amount');
        
        $outstandingLoans = Loan::whereIn('status', ['approved', 'pending_top_leader_review', 'pending_leader_review'])
            ->sum('amount');
        
        $disbursedLoans = Loan::whereNotNull('disbursed_at')->sum('payment_amount');
        
        $totalMembers = Member::count();
        $activeMembers = Member::where('status', 'active')->count();
        
        // Recent Activity
        $recentContributions = Contribution::with('member')
            ->latest()
            ->take(5)
            ->get();
        
        $recentLoans = Loan::with('user')
            ->latest()
            ->take(5)
            ->get();
        
        $pendingLoans = Loan::whereIn('status', ['pending_leader_review', 'pending_top_leader_review'])
            ->count();
        
        // Payment method breakdown
        $paymentMethods = Contribution::select('payment_method', DB::raw('SUM(amount) as total'))
            ->groupBy('payment_method')
            ->get();
        
        // Monthly contributions for chart (last 12 months)
        $monthlyData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyData[] = [
                'month' => $month->format('M Y'),
                'total' => Contribution::whereYear('contribution_date', $month->year)
                    ->whereMonth('contribution_date', $month->month)
                    ->sum('amount')
            ];
        }
        
        // Loan status breakdown for chart
        $loanStats = [
            'pending_leader' => Loan::where('status', 'pending_leader_review')->count(),
            'pending_top_leader' => Loan::where('status', 'pending_top_leader_review')->count(),
            'approved' => Loan::where('status', 'approved')->count(),
            'disbursed' => Loan::whereNotNull('disbursed_at')->count(),
            'rejected' => Loan::whereIn('status', ['leader_rejected', 'top_leader_rejected'])->count(),
        ];
        
        return view('treasurer.dashboard', compact(
            'totalContributions',
            'monthlyContributions',
            'outstandingLoans',
            'disbursedLoans',
            'totalMembers',
            'activeMembers',
            'recentContributions',
            'recentLoans',
            'pendingLoans',
            'paymentMethods',
            'monthlyData',
            'loanStats'
        ));
    }
}
